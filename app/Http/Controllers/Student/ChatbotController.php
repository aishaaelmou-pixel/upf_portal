<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AdminRequest;
use App\Models\Grade;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            return response()->json([
                'answer' => 'La cle Groq n est pas configuree sur le serveur.',
            ], 500);
        }

        $context = $this->studentContext();

        try {
            $response = Http::withToken($apiKey)
                ->timeout(25)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => env('GROQ_CHAT_MODEL', 'llama-3.1-8b-instant'),
                    'temperature' => 0.2,
                    'max_tokens' => 450,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $this->systemPrompt($context),
                        ],
                        [
                            'role' => 'user',
                            'content' => $validated['message'],
                        ],
                    ],
                ]);

            if ($response->failed()) {
                return response()->json([
                    'answer' => 'Groq n a pas pu repondre pour le moment. Reessayez dans quelques instants.',
                ], 502);
            }

            return response()->json([
                'answer' => data_get($response->json(), 'choices.0.message.content')
                    ?: 'Je n ai pas trouve de reponse claire. Reformulez votre question sur la plateforme.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'answer' => 'Le chatbot est indisponible pour le moment. Verifiez la connexion serveur puis reessayez.',
            ], 500);
        }
    }

    public function transcribe(Request $request)
    {
        $request->validate([
            'audio' => ['required', 'file', 'max:10240'],
        ]);

        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            return response()->json(['text' => ''], 500);
        }

        $audio = $request->file('audio');

        try {
            $response = Http::withToken($apiKey)
                ->timeout(35)
                ->attach(
                    'file',
                    fopen($audio->getRealPath(), 'r'),
                    'question.' . ($audio->guessExtension() ?: 'webm')
                )
                ->post('https://api.groq.com/openai/v1/audio/transcriptions', [
                    'model' => env('GROQ_TRANSCRIBE_MODEL', 'whisper-large-v3-turbo'),
                    'language' => 'fr',
                    'response_format' => 'json',
                ]);

            if ($response->failed()) {
                return response()->json(['text' => ''], 502);
            }

            return response()->json([
                'text' => trim((string) data_get($response->json(), 'text', '')),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['text' => ''], 500);
        }
    }

    private function studentContext(): array
    {
        $user = Auth::user();
        $student = $user->student?->load('group.filiere');

        if (!$student) {
            return [
                'name' => $user->name,
                'role' => $user->role,
            ];
        }

        $grades = Grade::where('student_id', $student->id)->with('module')->get();
        $absencesCount = Absence::where('student_id', $student->id)->count();
        $pendingRequests = AdminRequest::where('user_id', $user->id)->where('status', 'pending')->count();
        $totalSessions = Schedule::where('group_id', $student->group_id)->count() * 14;
        $attendanceRate = $totalSessions > 0 ? round((($totalSessions - $absencesCount) / $totalSessions) * 100, 1) : 100;

        $modules = $grades->map(function ($grade) {
            return [
                'code' => $grade->module->code ?? null,
                'name' => $grade->module->name ?? null,
                'final_grade' => $grade->final_grade,
                'cc1' => $grade->cc1,
                'cc2' => $grade->cc2,
                'exam' => $grade->exam,
            ];
        })->values()->all();

        return [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'student',
            'group' => $student->group->name ?? null,
            'filiere' => $student->group->filiere->name ?? null,
            'average' => $grades->whereNotNull('final_grade')->avg('final_grade'),
            'target_grade' => $student->target_grade ?? 15,
            'absences' => $absencesCount,
            'attendance_rate' => $attendanceRate,
            'pending_requests' => $pendingRequests,
            'modules' => $modules,
            'available_features' => [
                'notes',
                'absences',
                'emploi du temps',
                'examens',
                'IA academique',
                'resume des cours',
                'fiches de revision',
                'aide a l orientation',
                'classroom et documents',
                'demandes administratives',
                'classement',
                'profil',
                'notifications',
            ],
        ];
    }

    private function systemPrompt(array $context): string
    {
        return 'Tu es l assistant officiel de la plateforme universitaire UPF Portal. '
            . 'Reponds en francais, clairement et brievement. '
            . 'Tu aides uniquement sur les sujets lies a la plateforme: notes, absences, emploi du temps, examens, IA academique, resumes des cours, fiches de revision, orientation, classroom, documents, demandes administratives, classement, objectif, profil et notifications. '
            . 'Si la question est hors plateforme, dis poliment que tu peux seulement aider sur UPF Portal. '
            . 'N invente pas de donnees. Utilise seulement ce contexte JSON: '
            . Str::limit(json_encode($context, JSON_UNESCAPED_UNICODE), 5000, '...');
    }
}
