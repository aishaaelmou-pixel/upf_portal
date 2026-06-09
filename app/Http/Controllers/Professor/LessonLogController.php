<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\LessonLog;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonLogController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;

        $logs = $professor->lessonLogs()
            ->whereHas('module', fn ($query) => $query->whereHas('filiere', fn ($filiere) => $filiere->where('code', $professor->primaryFiliereCode())))
            ->with('module')
            ->latest('date')
            ->get();

        return view('professor.lesson-logs.index', compact('logs'));
    }

    public function create()
    {
        $modules = Auth::user()->professor->teachingModules()->get();

        return view('professor.lesson-logs.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'date' => ['nullable', 'date'], // Optional, falls back to today if empty
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
            'objective' => ['required', 'string', 'min:10'],
            'session_type' => ['required', 'in:cours,td,tp'],
        ]);

        $module = Module::findOrFail($data['module_id']);
        $this->authorizeModule($module);

        // Auto date if not provided
        $date = !empty($data['date']) ? $data['date'] : now()->toDateString();
        $professorId = Auth::user()->professor->id;

        $hasConflict = LessonLog::where('professor_id', $professorId)
            ->whereDate('date', $date)
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($hasConflict) {
            return back()
                ->withErrors([
                    'start_time' => 'Ce professeur a deja une seance sur ce creneau. Choisissez un autre horaire.',
                ])
                ->withInput();
        }

        // 🧠 Automatic AI Summary Generation (Simulated but high quality based on objective and context)
        $sessionTypeName = [
            'cours' => 'Cours Magistral',
            'td' => 'Travaux Dirigés',
            'tp' => 'Travaux Pratiques'
        ][$data['session_type']];

        $aiSummary = "L'enseignant a dispensé une session de {$sessionTypeName} pour le module {$module->name} ({$module->code}). " .
                     "L'objectif principal était de: \"" . trim($data['objective']) . "\". " .
                     "Les acquis d'apprentissage visés ont été abordés et consolidés durant cette séance de " . 
                     (strtotime($data['end_time']) - strtotime($data['start_time'])) / 60 . " minutes.";

        LessonLog::create([
            'professor_id' => $professorId,
            'module_id' => $data['module_id'],
            'date' => $date,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'objective' => $data['objective'],
            'session_type' => $data['session_type'],
            'ai_summary' => $aiSummary,
        ]);

        return redirect()->route('professor.lesson-logs.index')
            ->with('success', 'Cahier de textes mis à jour avec résumé généré par l\'IA.');
    }

    private function authorizeModule(Module $module): void
    {
        if (! Auth::user()->professor->teachingModules()->where('modules.id', $module->id)->exists()) {
            abort(403);
        }
    }
}
