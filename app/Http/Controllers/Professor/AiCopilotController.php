<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiCopilotController extends Controller
{
    // ── Modes disponibles ──────────────────────────────────────────
    private const MODES = [
        'chat'            => 'Assistant IA libre (commandes naturelles)',
        'exam_gen'        => 'Générateur d\'examen',
        'qcm_gen'         => 'Générateur de QCM',
        'analyze_grades'  => 'Analyse des notes d\'un groupe',
        'risk_students'   => 'Étudiants à risque d\'échec',
        'lesson_plan'     => 'Plan de cours',
        'exercise_gen'    => 'Générateur d\'exercices',
        'case_study'      => 'Étude de cas',
        'tp_gen'          => 'Sujet de TP',
        'rubric_gen'      => 'Rubrique d\'évaluation',
        'correction_gen'  => 'Corrigé type',
        'coach'           => 'Coach pédagogique',
        'heatmap_advice'  => 'Conseils heatmap étudiants',
        'module_twin'     => 'Jumeau numérique du module',
        'smart_classroom' => 'Smart Classroom — résumé & supports',
        'decision_center' => 'Centre de décision intelligente',
    ];

    // ── Page principale ─────────────────────────────────────────────
    public function index()
    {
        $professor = Auth::user()->professor;
        $modules   = $professor->teachingModules()->with('groups.students', 'filiere')->get();
        $groups    = $modules->flatMap->groups->unique('id')->values();
        $students  = Student::whereIn('group_id', $groups->pluck('id'))
            ->with('user', 'group')
            ->get();

        // Learning analytics pour heatmap
        $grades = Grade::whereIn('module_id', $modules->pluck('id'))
            ->whereIn('student_id', $students->pluck('id'))
            ->with('module')
            ->get();

        $attendanceSessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereIn('module_id', $modules->pluck('id'))
            ->with('records')
            ->get();
        $attendanceRecords = $attendanceSessions->flatMap->records;

        // Profil analytique de chaque étudiant
        $studentProfiles = $students->map(function (Student $s) use ($grades, $attendanceRecords) {
            $sg = $grades->where('student_id', $s->id)->filter(fn($g) => $g->final_grade !== null)->map(fn($g) => (float)$g->final_grade);
            $sr = $attendanceRecords->where('student_id', $s->id);
            $presence = $sr->count() ? round(($sr->where('is_present', true)->count() / $sr->count()) * 100, 1) : 100;
            $avg = $sg->count() ? round($sg->avg(), 2) : null;

            // Probabilité de réussite (formule heuristique)
            $successProb = $avg !== null
                ? min(99, max(5, round($avg * 4.5 + ($presence - 50) * 0.3)))
                : null;

            // Niveau de la heatmap
            $level = 'green';
            if ($avg !== null) {
                if ($avg < 8 || $presence < 60)       $level = 'red';
                elseif ($avg < 11 || $presence < 75)  $level = 'orange';
            }

            return [
                'id'           => $s->id,
                'name'         => $s->user?->name ?? 'Étudiant',
                'group'        => $s->group?->name ?? '—',
                'average'      => $avg,
                'presence'     => $presence,
                'absences'     => $sr->where('is_present', false)->count(),
                'success_prob' => $successProb,
                'engagement'   => min(100, max(10, (int)($presence * 0.6 + ($avg ?? 10) * 2))),
                'level'        => $level,
                'grades_detail'=> $grades->where('student_id', $s->id)->map(fn($g) => [
                    'module' => $g->module?->name,
                    'cc1'    => $g->cc1,
                    'cc2'    => $g->cc2,
                    'exam'   => $g->exam,
                    'final'  => $g->final_grade,
                ])->values()->toArray(),
            ];
        })->values();

        // Stats globales pour le centre de décision
        $avgGrade      = $grades->filter(fn($g) => $g->final_grade !== null)->avg('final_grade');
        $successRate   = $grades->filter(fn($g) => $g->final_grade !== null)->filter(fn($g) => (float)$g->final_grade >= 10)->count();
        $totalGraded   = $grades->filter(fn($g) => $g->final_grade !== null)->count();
        $riskCount     = $studentProfiles->where('level', 'red')->count();
        $orangeCount   = $studentProfiles->where('level', 'orange')->count();
        $greenCount    = $studentProfiles->where('level', 'green')->count();

        return view('professor.ai-copilot.index', compact(
            'professor', 'modules', 'groups', 'students',
            'studentProfiles', 'avgGrade', 'successRate', 'totalGraded',
            'riskCount', 'orangeCount', 'greenCount', 'grades'
        ));
    }

    // ── Endpoint AJAX principal ─────────────────────────────────────
    public function generate(Request $request)
    {
        $data = $request->validate([
            'mode'      => ['required', 'in:' . implode(',', array_keys(self::MODES))],
            'message'   => ['nullable', 'string', 'max:2000'],
            'module_id' => ['nullable', 'integer', 'exists:modules,id'],
            'group_id'  => ['nullable', 'integer', 'exists:groups,id'],
        ]);

        $professor = Auth::user()->professor;
        $context   = $this->buildContext($professor, $data);
        $prompt    = $this->buildPrompt($data['mode'], $data['message'] ?? '', $context);

        $answer = $this->callGroq($prompt, $data['mode']);

        return response()->json([
            'answer' => $answer ?: $this->fallback($data['mode'], $context),
            'mode'   => $data['mode'],
            'label'  => self::MODES[$data['mode']] ?? $data['mode'],
        ]);
    }

    // ── Construction du contexte pédagogique ────────────────────────
    private function buildContext($professor, array $data): array
    {
        $modules  = $professor->teachingModules()->with('groups.students.user', 'filiere')->get();
        $groups   = $modules->flatMap->groups->unique('id')->values();
        $students = Student::whereIn('group_id', $groups->pluck('id'))->with('user', 'group')->get();
        $grades   = Grade::whereIn('module_id', $modules->pluck('id'))
            ->whereIn('student_id', $students->pluck('id'))
            ->with('module', 'student.user')
            ->get();

        $attendanceSessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereIn('module_id', $modules->pluck('id'))
            ->with('records')
            ->get();
        $attendanceRecords = $attendanceSessions->flatMap->records;

        // Filtrer sur module/groupe si précisé
        $selectedModule = null;
        if (!empty($data['module_id'])) {
            $selectedModule = $modules->firstWhere('id', $data['module_id']);
        }

        // Analytics étudiants
        $studentAnalytics = $students->map(function (Student $s) use ($grades, $attendanceRecords, $selectedModule) {
            $sg = $selectedModule
                ? $grades->where('student_id', $s->id)->where('module_id', $selectedModule->id)
                : $grades->where('student_id', $s->id);
            $finals = $sg->filter(fn($g) => $g->final_grade !== null)->map(fn($g) => (float)$g->final_grade);
            $sr = $attendanceRecords->where('student_id', $s->id);
            $presence = $sr->count() ? round(($sr->where('is_present', true)->count() / $sr->count()) * 100, 1) : 100;
            $avg = $finals->count() ? round($finals->avg(), 2) : null;
            $risk = ($avg !== null && $avg < 10) || $presence < 75;

            return [
                'name'     => $s->user?->name ?? 'Étudiant',
                'group'    => $s->group?->name ?? '—',
                'average'  => $avg,
                'presence' => $presence,
                'absences' => $sr->where('is_present', false)->count(),
                'at_risk'  => $risk,
                'grades'   => $sg->map(fn($g) => ['module' => $g->module?->name, 'cc1' => $g->cc1, 'cc2' => $g->cc2, 'exam' => $g->exam, 'final' => $g->final_grade])->values()->toArray(),
            ];
        })->take(40)->values()->toArray();

        // Analytics par module
        $moduleAnalytics = $modules->map(function (Module $m) use ($grades) {
            $mg = $grades->where('module_id', $m->id)->filter(fn($g) => $g->final_grade !== null);
            $finals = $mg->map(fn($g) => (float)$g->final_grade);
            return [
                'id'           => $m->id,
                'name'         => $m->name,
                'code'         => $m->code,
                'filiere'      => $m->filiere?->name,
                'year'         => $m->year,
                'semester'     => $m->semester,
                'avg'          => $finals->count() ? round($finals->avg(), 2) : null,
                'success_rate' => $finals->count() ? round(($finals->filter(fn($v) => $v >= 10)->count() / $finals->count()) * 100, 1) : null,
                'students'     => $m->groups->sum(fn($g) => $g->students->count()),
            ];
        })->toArray();

        $allFinals = $grades->filter(fn($g) => $g->final_grade !== null)->map(fn($g) => (float)$g->final_grade);

        return [
            'professor' => [
                'name'       => $professor->user->name,
                'speciality' => $professor->speciality ?? 'Informatique',
                'filiere'    => $professor->primaryFiliereCode(),
            ],
            'summary' => [
                'modules_count'  => $modules->count(),
                'students_count' => $students->count(),
                'groups_count'   => $groups->count(),
                'avg_grade'      => $allFinals->count() ? round($allFinals->avg(), 2) : null,
                'success_rate'   => $allFinals->count() ? round(($allFinals->filter(fn($v) => $v >= 10)->count() / $allFinals->count()) * 100, 1) : null,
                'at_risk_count'  => collect($studentAnalytics)->where('at_risk', true)->count(),
            ],
            'selected_module'  => $selectedModule ? ['id' => $selectedModule->id, 'name' => $selectedModule->name, 'code' => $selectedModule->code] : null,
            'modules'          => Str::limit(json_encode($moduleAnalytics, JSON_UNESCAPED_UNICODE), 3000),
            'students'         => Str::limit(json_encode($studentAnalytics, JSON_UNESCAPED_UNICODE), 4000),
        ];
    }

    // ── Construction du prompt selon le mode ────────────────────────
    private function buildPrompt(string $mode, string $message, array $context): string
    {
        $ctxJson = Str::limit(json_encode($context, JSON_UNESCAPED_UNICODE), 6000, '...');
        $prof    = $context['professor']['name'];
        $mod     = $context['selected_module']['name'] ?? 'non précisé';

        $instructions = [
            'chat' => "Tu es le Copilote IA personnel du professeur {$prof}. Réponds à sa commande ou question de façon précise, actionnable et professionnelle. Contexte pédagogique disponible. Question : {$message}",

            'exam_gen' => "Génère un sujet d'examen complet et professionnel pour le module '{$mod}' (filière {$context['professor']['filiere']}). Inclus : en-tête (université, module, durée, barème), partie 1 QCM (5 questions), partie 2 exercices (2-3 exercices avec sous-questions), partie 3 problème ou étude de cas. Barème total /20. Adapte le niveau à une université marocaine. Spécificité demandée : {$message}",

            'qcm_gen' => "Génère un QCM complet de 10 questions pour le module '{$mod}'. Format : numéro, question, 4 options (A/B/C/D), puis à la fin liste des réponses correctes. Questions variées : définitions, applications, vrai/faux, calculs si pertinent. Difficulté progressive. Spécificité : {$message}",

            'analyze_grades' => "Analyse les performances du groupe pour le professeur {$prof}. Fournis : 1) Résumé statistique (moyenne, médiane, min, max, taux réussite), 2) Répartition par tranches (0-8, 8-10, 10-12, 12-14, 14-16, 16-20), 3) Identification des étudiants à risque avec noms et moyennes, 4) Points forts du groupe, 5) Points faibles, 6) Recommandations pédagogiques concrètes. Soit précis avec les données réelles fournies.",

            'risk_students' => "Identifie et analyse tous les étudiants à risque d'échec dans les données fournies. Pour chaque étudiant à risque : nom, groupe, moyenne actuelle, taux de présence, absences, probabilité d'échec estimée (%), facteurs de risque principaux, recommandation d'action immédiate (convoquer, soutien ciblé, contact parents...). Classe par niveau de risque : critique (rouge) → élevé → modéré.",

            'lesson_plan' => "Génère un plan de cours structuré et complet pour le module '{$mod}'. Inclus : objectifs pédagogiques (3-5 objectifs SMART), plan détaillé par séances (CM, TD, TP), progression logique des chapitres, méthodes pédagogiques recommandées, évaluations formatives, ressources suggérées, timeline sur le semestre. Spécificité : {$message}",

            'exercise_gen' => "Génère 5 exercices progressifs (niveau croissant : facile → intermédiaire → difficile → avancé → défi) pour le module '{$mod}'. Chaque exercice : titre, objectif, énoncé clair, données si nécessaire, barème indicatif. Adapté au niveau universitaire marocain. Thème spécifique demandé : {$message}",

            'case_study' => "Génère une étude de cas réaliste et engageante pour le module '{$mod}'. Structure : contexte professionnel concret (entreprise marocaine ou internationale), problématique, données fournies, questions de travail (analyse, synthèse, recommandations), barème, corrigé indicatif. Thème : {$message}",

            'tp_gen' => "Rédige un sujet de TP complet pour le module '{$mod}'. Inclus : objectifs du TP, matériel/outils nécessaires, partie théorique de rappel, manipulations pas-à-pas numérotées, questions d'analyse des résultats, compte-rendu à rendre (format et délai), critères d'évaluation. Sujet précis : {$message}",

            'rubric_gen' => "Crée une rubrique d'évaluation détaillée pour '{$mod}'. Format tableau : critères d'évaluation | Excellent (4pts) | Bien (3pts) | Passable (2pts) | Insuffisant (1pt). Couvre : maîtrise du contenu, raisonnement, présentation, originalité, respect des consignes. Barème total /20. Type d'évaluation : {$message}",

            'correction_gen' => "Génère un corrigé type complet et pédagogique pour le module '{$mod}'. Pour chaque question : réponse détaillée, justification, erreurs fréquentes à éviter, points clés à retenir, barème partiel. Inclus des notes pour le correcteur sur les réponses partielles acceptables. Sujet/exercice concerné : {$message}",

            'coach' => "Tu es le Coach Pédagogique IA du professeur {$prof}. Analyse ses données pédagogiques (notes, présences, réussite) et fournis : 1) Diagnostic global de la performance pédagogique, 2) Points forts à valoriser, 3) Points d'amélioration identifiés, 4) Recommandations concrètes (ex: réduire contenu chap X, ajouter exemples pratiques...), 5) Plan d'amélioration sur le prochain semestre. Sois direct, bienveillant et actionnable.",

            'heatmap_advice' => "Analyse la heatmap pédagogique des étudiants (rouge/orange/vert) et fournis des conseils ciblés : 1) Pour les étudiants rouges (risque élevé) : actions urgentes, 2) Pour les oranges : actions préventives, 3) Pour les verts : comment les valoriser et maintenir leur engagement, 4) Actions collectives recommandées pour améliorer la dynamique du groupe. Sois très concret et pratique.",

            'module_twin' => "Crée le Jumeau Numérique du module '{$mod}'. Analyse : 1) Niveau actuel du groupe (résumé analytique), 2) Concepts les plus difficiles détectés via les notes, 3) Concepts les mieux maîtrisés, 4) Questions/sujets les plus ratés, 5) Comparaison avec performances attendues, 6) Difficultés récurrentes typiques de ce module, 7) Suggestions d'amélioration du contenu, 8) Prévision du taux de réussite à l'examen final avec niveau de confiance.",

            'smart_classroom' => "Tu es l'assistant Smart Classroom du professeur {$prof}. Génère après un cours : 1) Résumé automatique du cours (basé sur le module '{$mod}'), 2) Points clés à retenir (bullet points), 3) Concepts difficiles qui nécessitent un approfondissement, 4) 3 exercices de consolidation rapide, 5) Suggestions pour le prochain cours. Contenu du cours / notes : {$message}",

            'decision_center' => "Tu es le Centre de Décision IA du professeur {$prof}. Analyse la situation pédagogique actuelle et propose un plan d'action : 1) Alertes prioritaires (étudiants à risque, notes insuffisantes, absentéisme), 2) Décisions recommandées (ajouter TP, séance révision, modifier évaluation, messages ciblés), 3) Actions immédiates (cette semaine), 4) Actions à moyen terme (ce mois), 5) Message type à envoyer aux étudiants faibles. Contexte supplémentaire : {$message}",
        ];

        $systemNote = "\nInstructions : Réponds en français. Sois précis, structuré, professionnel. Utilise des titres courts en gras (**Titre**) pour une lecture facile. Base-toi sur les données réelles du contexte JSON fourni. Si une donnée manque, indique-le et propose une alternative.\n\nContexte JSON : {$ctxJson}";

        return ($instructions[$mode] ?? "Aide le professeur : {$message}") . $systemNote;
    }

    // ── Appel Groq ──────────────────────────────────────────────────
    private function callGroq(string $prompt, string $mode): ?string
    {
        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) return null;

        $maxTokens = in_array($mode, ['exam_gen', 'lesson_plan', 'module_twin', 'correction_gen', 'case_study', 'tp_gen']) ? 1800 : 900;

        try {
            $response = Http::withToken($apiKey)
                ->timeout(40)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model'       => env('GROQ_CHAT_MODEL', 'llama-3.1-8b-instant'),
                    'temperature' => 0.3,
                    'max_tokens'  => $maxTokens,
                    'messages'    => [
                        ['role' => 'system', 'content' => 'Tu es le Copilote IA pédagogique du portail UPF Portal. Tu assistes exclusivement les professeurs dans leurs tâches pédagogiques, administratives et de recherche. Réponds toujours en français structuré avec des titres en gras.'],
                        ['role' => 'user',   'content' => $prompt],
                    ],
                ]);

            if ($response->failed()) return null;
            return trim((string) data_get($response->json(), 'choices.0.message.content'));
        } catch (\Throwable) {
            return null;
        }
    }

    // ── Fallback sans IA ────────────────────────────────────────────
    private function fallback(string $mode, array $context): string
    {
        $summary = $context['summary'];
        $mod     = $context['selected_module']['name'] ?? 'votre module';

        return match ($mode) {
            'analyze_grades'  => "**Analyse des notes — {$mod}**\n\n- Moyenne générale : " . ($summary['avg_grade'] ?? 'N/A') . "/20\n- Taux de réussite : " . ($summary['success_rate'] ?? 'N/A') . "%\n- Étudiants à risque : " . ($summary['at_risk_count'] ?? 0) . "\n\nL'IA est temporairement indisponible. Configurez votre clé GROQ_API_KEY pour une analyse complète.",
            'risk_students'   => "**Étudiants à risque**\n\n" . ($summary['at_risk_count'] ?? 0) . " étudiant(s) identifié(s) comme étant à risque (moyenne < 10 ou présence < 75%).\n\nActivez l'IA Groq pour une analyse détaillée avec recommandations.",
            default           => "L'IA Copilote est temporairement indisponible. Vérifiez votre clé GROQ_API_KEY dans le fichier .env et réessayez.",
        };
    }
}
