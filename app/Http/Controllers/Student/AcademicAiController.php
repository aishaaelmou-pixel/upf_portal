<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AdminRequest;
use App\Models\CourseMaterial;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AcademicAiController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student->load('group.filiere');
        $modules = $student->group->modules()
            ->with(['professors.user', 'materials', 'announcements', 'videoLessons', 'quizzes'])
            ->orderBy('semester')
            ->orderBy('name')
            ->get();

        $grades = Grade::where('student_id', $student->id)->with('module')->get();
        $absencesCount = Absence::where('student_id', $student->id)->count();
        $pendingRequests = AdminRequest::where('user_id', Auth::id())->where('status', 'pending')->count();

        $stats = [
            'average' => $grades->whereNotNull('final_grade')->avg('final_grade'),
            'validated' => $grades->where('final_grade', '>=', 10)->count(),
            'at_risk' => $grades->whereNotNull('final_grade')->where('final_grade', '<', 10)->count(),
            'absences' => $absencesCount,
            'pending_requests' => $pendingRequests,
        ];

        return view('student.academic-ai.index', compact('student', 'modules', 'stats'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'mode' => ['required', 'in:assistant,document_analysis,summary,summary_global,summary_chapter,summary_section,summary_ultra,revision,flashcards,quiz,simplify,qa,exam_prep,gaps,advice,planning,revision_document,orientation'],
            'module_id' => ['nullable', 'integer', 'exists:modules,id'],
            'material_id' => ['nullable', 'integer', 'exists:course_materials,id'],
            'difficulty' => ['nullable', 'in:debutant,intermediaire,avance'],
            'question' => ['nullable', 'string', 'max:1500'],
        ]);

        $student = Auth::user()->student;
        $module = null;

        if (!empty($data['module_id'])) {
            $module = Module::with(['filiere', 'professors.user', 'materials', 'announcements', 'videoLessons', 'quizzes'])
                ->findOrFail($data['module_id']);

            if (!$module->groups()->where('groups.id', $student->group_id)->exists()) {
                abort(403);
            }
        }

        $material = null;
        if (!empty($data['material_id'])) {
            $material = CourseMaterial::with('module.groups')->findOrFail($data['material_id']);

            if (!$material->module?->groups()->where('groups.id', $student->group_id)->exists()) {
                abort(403);
            }

            $module = $material->module;
        }

        $context = $this->academicContext($module, $material);
        $prompt = $this->promptForMode(
            $data['mode'],
            (string) ($data['question'] ?? ''),
            $context,
            (string) ($data['difficulty'] ?? 'intermediaire')
        );

        $answer = $this->askGroq($prompt);
        if ($this->isWeakAcademicAnswer($data['mode'], $answer)) {
            $answer = null;
        }

        return response()->json([
            'answer' => $answer ?: $this->fallbackAnswer($data['mode'], $context, (string) ($data['question'] ?? '')),
        ]);
    }

    private function academicContext(?Module $selectedModule = null, ?CourseMaterial $selectedMaterial = null): array
    {
        $user = Auth::user();
        $student = $user->student->load('group.filiere');

        $modulesQuery = $student->group->modules()
            ->with(['filiere', 'professors.user', 'materials', 'announcements', 'videoLessons', 'quizzes']);

        if ($selectedModule) {
            $modulesQuery->where('modules.id', $selectedModule->id);
        }

        $modules = $modulesQuery->get();
        $grades = Grade::where('student_id', $student->id)->with('module')->get();
        $allAbsences = Absence::where('student_id', $student->id)->get();

        $moduleContext = $modules->map(function (Module $module) use ($grades, $allAbsences, $student) {
            $grade = $grades->firstWhere('module_id', $module->id);
            $moduleAbsences = $allAbsences->where('module_id', $module->id);
            $weeklySessions = Schedule::where('group_id', $student->group_id)->where('module_id', $module->id)->count();
            $expected = $weeklySessions > 0 ? $weeklySessions * 14 : 24;
            $attendance = $expected > 0 ? round((($expected - $moduleAbsences->count()) / $expected) * 100, 1) : 100;
            $firstMaterial = $module->materials->first();

            return [
                'id' => $module->id,
                'name' => $module->name,
                'code' => $module->code,
                'semester' => $module->semester,
                'year' => $module->year,
                'credits' => $module->credits,
                'teacher' => $module->professors->first()?->user?->name,
                'grade' => [
                    'cc1' => $grade?->cc1,
                    'cc2' => $grade?->cc2,
                    'exam' => $grade?->exam,
                    'final' => $grade?->final_grade,
                ],
                'attendance_rate' => $attendance,
                'absences' => [
                    'total' => $moduleAbsences->count(),
                    'justified' => $moduleAbsences->where('is_justified', true)->count(),
                    'unjustified' => $moduleAbsences->where('is_justified', false)->count(),
                ],
                'course_materials' => $module->materials->take(12)->map(fn ($m) => [
                    'id' => $m->id,
                    'title' => $m->title,
                    'type' => $m->type,
                    'file_path' => $m->file_path,
                ])->values()->all(),
                'announcements' => $module->announcements->take(5)->map(fn ($a) => [
                    'title' => $a->title,
                    'content' => Str::limit($a->content, 280),
                ])->values()->all(),
                'videos' => $module->videoLessons->take(5)->map(fn ($v) => [
                    'title' => $v->title,
                    'description' => Str::limit((string) $v->description, 220),
                ])->values()->all(),
                'quizzes' => $module->quizzes->take(5)->map(fn ($q) => [
                    'title' => $q->title,
                    'duration_minutes' => $q->duration_minutes,
                ])->values()->all(),
                'course_outline' => $this->generatedMaterialContent($module, $firstMaterial),
            ];
        })->values()->all();

        return [
            'student' => [
                'name' => $user->name,
                'email' => $user->email,
                'group' => $student->group->name ?? null,
                'level' => $student->group->level ?? null,
                'filiere' => $student->group->filiere->name ?? null,
                'filiere_code' => $student->group->filiere->code ?? null,
                'filiere_description' => $student->group->filiere->description ?? null,
                'target_grade' => $student->target_grade ?? 15,
            ],
            'summary' => [
                'average' => $grades->whereNotNull('final_grade')->avg('final_grade'),
                'validated_modules' => $grades->where('final_grade', '>=', 10)->count(),
                'risk_modules' => $grades->whereNotNull('final_grade')->where('final_grade', '<', 10)->count(),
                'total_absences' => $allAbsences->count(),
            ],
            'modules' => $moduleContext,
            'selected_document' => $selectedMaterial ? [
                'id' => $selectedMaterial->id,
                'title' => $selectedMaterial->title,
                'type' => $selectedMaterial->type,
                'file_path' => $selectedMaterial->file_path,
                'extracted_text' => $this->extractMaterialText($selectedMaterial),
                'academic_content' => $this->generatedMaterialContent($selectedMaterial->module, $selectedMaterial),
            ] : null,
        ];
    }

    private function promptForMode(string $mode, string $question, array $context, string $difficulty = 'intermediaire'): string
    {
        $instructions = [
            'assistant' => 'Réponds comme assistant IA étudiant. Aide sur la filière, le niveau, les modules, notes, absences, organisation, examens et plateforme. Donne une réponse actionnable.',
            'document_analysis' => 'Analyse le document académique choisi: titre principal, chapitres, sous-parties, concepts importants, définitions, formules, exemples et niveau de priorité pour réviser.',
            'summary' => 'Génère un résumé intelligent du cours ou du module. Structure: résumé global, résumé par chapitre si possible, notions clés, conclusion.',
            'summary_global' => 'Génère un résumé global complet en quelques paragraphes, fidèle au document ou aux ressources disponibles.',
            'summary_chapter' => 'Génère un résumé par chapitre. Si les chapitres ne sont pas explicitement disponibles, propose une structuration logique à partir du titre, module, supports, annonces et vidéos.',
            'summary_section' => 'Génère un résumé par section/sous-partie pour une révision ciblée. Indique clairement les sections déduites si le document ne les fournit pas.',
            'summary_ultra' => 'Génère un résumé ultra-court pour réviser juste avant un examen: 5 à 8 lignes maximum et les 5 mots-clés essentiels.',
            'revision' => 'Génère une fiche de révision complète: notions essentielles, définitions, concepts clés, méthodes, pièges fréquents, questions probables, checklist.',
            'flashcards' => 'Crée des flashcards sous forme Question / Réponse / Type. Utilise le contenu académique réel disponible, sinon les titres et métadonnées avec prudence.',
            'quiz' => 'Crée un quiz adaptable avec QCM, vrai/faux, questions ouvertes et exercices de compréhension. Ajoute les réponses attendues. Difficulté demandée: ' . $difficulty . '.',
            'simplify' => 'Explique le concept ou chapitre au niveau demandé: ' . $difficulty . '. Utilise un exemple concret et une analogie simple si utile.',
            'qa' => 'Réponds uniquement à partir des documents académiques, supports, annonces, vidéos, quiz et contexte fournis. Si la réponse n est pas dans les documents, dis-le.',
            'exam_prep' => 'Prépare l étudiant à l examen: chapitres importants, concepts récurrents, questions potentielles, exercices recommandés, points faibles à travailler.',
            'gaps' => 'Détecte les lacunes à partir des notes, quiz, évaluations disponibles, absences et modules. Identifie notions non maîtrisées probables et priorités.',
            'advice' => 'Propose des conseils personnalisés: recommandations de révision, ordre de priorité des chapitres, objectifs hebdomadaires, ressources adaptées au niveau.',
            'planning' => 'Crée un programme de révision intelligent en tenant compte du niveau, des modules prioritaires, des absences, des notes et des examens si disponibles.',
            'revision_document' => 'Génère un document de préparation aux examens: fiche de synthèse, résumé détaillé, résumé rapide, mini carte mentale textuelle et plan d action.',
            'orientation' => 'Donne une aide à l orientation adaptée à la filière, au niveau, aux modules, notes et absences: forces, points à améliorer, parcours possibles, compétences à renforcer, prochaines actions.',
        ];

        return $instructions[$mode]
            . "\nInstruction prioritaire: pour les modes de cours (résumé, résumé par section, fiche, flashcards, quiz, préparation examen), parle du contenu pédagogique du module/document: concepts, définitions, méthodes, exercices, exemples, pièges et questions probables. "
            . "Ne commence pas par les informations personnelles de l étudiant, les notes ou les absences, sauf si la question demande une analyse du profil. "
            . "Si le texte extrait du PDF est absent, utilise d abord academic_content et course_outline du contexte pour produire une vraie aide de révision. "
            . "Ne réponds jamais seulement avec les métadonnées administratives. "
            . "Réponds comme ChatGPT: naturel, clair, direct, et adapté à la question posée. "
            . "Quand tu fais un résumé ou une fiche, utilise des titres courts comme **Résumé**, **Sections du cours**, **Concepts clés**, **Questions probables**, **Plan d'action** pour permettre l'affichage en cartes. "
            . "\nRéponds en français, avec titres courts, puces utiles, ton professionnel. "
            . "Base-toi uniquement sur le contexte fourni. Si le contenu réel d un document n est pas extrait, dis clairement que l analyse complète nécessite un texte exploitable, mais exploite les métadonnées disponibles. "
            . "Si une donnée manque, dis-le clairement et propose quoi faire. "
            . "Question étudiant: " . ($question ?: 'Aucune question précise.') . "\n"
            . "Contexte JSON: " . Str::limit(json_encode($context, JSON_UNESCAPED_UNICODE), 11000, '...');
    }

    private function extractMaterialText(CourseMaterial $material): array
    {
        $path = $material->file_path;
        $diskPath = $path ? storage_path('app/public/' . ltrim($path, '/')) : null;

        if (!$diskPath || !is_file($diskPath)) {
            return [
                'status' => 'missing',
                'text' => '',
                'message' => 'Fichier introuvable dans le stockage public.',
            ];
        }

        $extension = strtolower(pathinfo($diskPath, PATHINFO_EXTENSION));
        $text = '';

        if (in_array($extension, ['txt', 'md', 'csv', 'html', 'htm'], true)) {
            $text = (string) file_get_contents($diskPath);
        } elseif ($extension === 'pdf') {
            $text = $this->roughPdfText($diskPath);
        } else {
            $text = '';
        }

        $text = trim(preg_replace('/\s+/', ' ', $text));

        return [
            'status' => $text !== '' ? 'extracted' : 'metadata_only',
            'text' => Str::limit($text, 7000, '...'),
            'message' => $text !== ''
                ? 'Texte extrait automatiquement depuis le fichier.'
                : 'Contenu non extractible automatiquement pour ce format. Analyse basée sur les métadonnées du support.',
        ];
    }

    private function roughPdfText(string $path): string
    {
        $raw = @file_get_contents($path);
        if (!$raw) {
            return '';
        }

        preg_match_all('/\(([^()]|\\\\.){3,}\)/', $raw, $matches);
        $parts = array_map(function ($value) {
            $value = trim($value, '()');
            $value = stripcslashes($value);
            return preg_replace('/[^\P{C}\n\r\t]+/u', ' ', $value) ?: '';
        }, $matches[0] ?? []);

        return implode(' ', array_filter($parts));
    }

    private function generatedMaterialContent(?Module $module, ?CourseMaterial $material = null): array
    {
        if (!$module) {
            return [
                'source' => 'generated_outline',
                'document_kind' => 'cours',
                'introduction' => 'Sélectionnez un module ou un support pour générer une révision ciblée.',
                'sections' => [],
                'key_concepts' => [],
                'exam_questions' => [],
            ];
        }

        $moduleName = (string) $module->name;
        $title = (string) ($material?->title ?? $moduleName);
        $kind = $this->inferDocumentKind($title, (string) ($material?->type ?? ''));
        $key = $this->moduleKnowledgeKey($moduleName);

        $packs = [
            'algorithmique' => [
                'intro' => "Ce support aide à maîtriser les bases de l'algorithmique: formulation d'un problème, écriture d'un algorithme, analyse de complexité et choix des structures de données.",
                'concepts' => ['Algorithme', 'Pseudo-code', 'Variable', 'Boucle', 'Condition', 'Tableau', 'Récursivité', 'Complexité O(n)', 'Tri', 'Recherche'],
                'sections' => [
                    ['title' => "Introduction à l'algorithmique", 'content' => "Un algorithme est une suite finie d'instructions permettant de transformer des entrées en résultats. Pour réviser, il faut savoir identifier les entrées, les sorties et les étapes de traitement."],
                    ['title' => 'Structures de contrôle', 'content' => "Les conditions orientent le traitement selon un test logique. Les boucles répètent une action tant qu'une condition est vraie ou pour un nombre fixe d'itérations."],
                    ['title' => 'Tableaux et parcours', 'content' => "Un tableau stocke plusieurs valeurs du même type. Les opérations fréquentes sont le parcours, la recherche d'un élément, le calcul d'une somme, d'un minimum ou d'un maximum."],
                    ['title' => 'Récursivité', 'content' => "Une fonction récursive s'appelle elle-même. Elle doit contenir un cas d'arrêt et un cas général. Les exemples classiques sont factorielle et Fibonacci."],
                    ['title' => 'Complexité', 'content' => "La complexité mesure le coût d'un algorithme. O(1) est constant, O(n) linéaire, O(n²) quadratique, O(log n) logarithmique. Elle sert à comparer les solutions."],
                ],
                'questions' => ["Définir un algorithme et ses propriétés.", "Écrire un pseudo-code de recherche dans un tableau.", "Comparer recherche séquentielle et recherche dichotomique.", "Calculer la complexité d'une double boucle.", "Expliquer la récursivité avec factorielle."],
                'td' => [
                    ['title' => 'Exercice 1: Tri', 'content' => 'Trier un tableau par sélection ou insertion, puis détailler les étapes et la complexité.'],
                    ['title' => 'Exercice 2: Recherche', 'content' => 'Appliquer une recherche séquentielle puis dichotomique sur un tableau trié.'],
                    ['title' => 'Exercice 3: Récursivité', 'content' => 'Écrire factorielle(n), Fibonacci(n), puis comparer version récursive et itérative.'],
                ],
            ],
            'base_donnees' => [
                'intro' => "Ce support couvre la modélisation et l'interrogation des bases de données relationnelles.",
                'concepts' => ['SGBD', 'Table', 'Attribut', 'Clé primaire', 'Clé étrangère', 'MCD', 'MLD', 'SQL', 'Jointure', 'Normalisation'],
                'sections' => [
                    ['title' => 'Modèle relationnel', 'content' => 'Les données sont organisées en tables. Chaque ligne représente un enregistrement et chaque colonne un attribut.'],
                    ['title' => 'Contraintes et clés', 'content' => 'La clé primaire identifie une ligne. La clé étrangère relie deux tables et protège la cohérence des données.'],
                    ['title' => 'SQL', 'content' => 'SQL permet de créer, consulter, modifier et supprimer des données avec SELECT, INSERT, UPDATE, DELETE et les jointures.'],
                    ['title' => 'Normalisation', 'content' => 'La normalisation réduit les redondances et évite les anomalies de mise à jour.'],
                ],
                'questions' => ['Différencier MCD et MLD.', 'Écrire une requête SELECT avec WHERE.', 'Expliquer une jointure.', 'Identifier une clé primaire.', 'Normaliser une table simple.'],
                'td' => [
                    ['title' => 'Exercice 1: MCD', 'content' => 'Modéliser une bibliothèque universitaire avec Livre, Auteur, Étudiant et Emprunt.'],
                    ['title' => 'Exercice 2: SQL', 'content' => "Écrire des requêtes de sélection, d'agrégation et de jointure."],
                    ['title' => 'Exercice 3: Normalisation', 'content' => 'Identifier les dépendances fonctionnelles et décomposer une relation.'],
                ],
            ],
            'programmation' => [
                'intro' => 'Ce support présente les bases du développement logiciel: variables, contrôle, fonctions, tableaux et organisation du code.',
                'concepts' => ['Variable', 'Type', 'Condition', 'Boucle', 'Fonction', 'Tableau', 'Objet', 'Classe', 'Exception', 'Test'],
                'sections' => [
                    ['title' => 'Bases du langage', 'content' => 'Un programme manipule des données avec des variables typées et exécute des instructions dans un ordre logique.'],
                    ['title' => 'Contrôle du flux', 'content' => "Les conditions et les boucles permettent d'adapter le traitement selon les cas et de répéter des opérations."],
                    ['title' => 'Fonctions', 'content' => 'Une fonction regroupe un traitement réutilisable avec des paramètres et une valeur de retour.'],
                    ['title' => 'Bonnes pratiques', 'content' => 'Un bon code est lisible, structuré, testé et séparé en petites fonctions.'],
                ],
                'questions' => ['Expliquer variable et type.', 'Écrire une boucle for.', 'Créer une fonction avec paramètres.', 'Comparer procédure et fonction.', 'Corriger une erreur logique simple.'],
                'td' => [
                    ['title' => 'Exercice 1: Conditions', 'content' => "Lire un nombre et indiquer s'il est pair, impair, positif ou négatif."],
                    ['title' => 'Exercice 2: Boucles', 'content' => 'Calculer une somme, un produit ou rechercher un maximum dans une liste.'],
                    ['title' => 'Exercice 3: Fonctions', 'content' => 'Découper un problème en fonctions simples et testables.'],
                ],
            ],
            'mathematiques' => [
                'intro' => "Ce support rassemble les outils mathématiques utiles aux sciences de l'ingénieur.",
                'concepts' => ['Fonction', 'Limite', 'Dérivée', 'Intégrale', 'Matrice', 'Vecteur', 'Système linéaire', 'Probabilité', 'Moyenne', 'Variance'],
                'sections' => [
                    ['title' => 'Analyse', 'content' => "Les limites, dérivées et intégrales permettent d'étudier le comportement des fonctions."],
                    ['title' => 'Algèbre linéaire', 'content' => 'Les matrices et vecteurs servent à représenter et résoudre des systèmes linéaires.'],
                    ['title' => 'Probabilités', 'content' => "Les probabilités modélisent l'incertitude et permettent d'analyser des phénomènes aléatoires."],
                ],
                'questions' => ['Calculer une dérivée.', 'Résoudre un système linéaire.', 'Interpréter une matrice.', 'Calculer une moyenne et une variance.', 'Expliquer une limite.'],
                'td' => [
                    ['title' => 'Exercice 1: Matrices', 'content' => 'Additionner, multiplier et inverser une matrice 2x2 si possible.'],
                    ['title' => 'Exercice 2: Dérivées', 'content' => "Calculer la dérivée d'une fonction polynomiale et chercher ses extrema."],
                    ['title' => 'Exercice 3: Probabilités', 'content' => 'Calculer une probabilité simple puis conditionnelle.'],
                ],
            ],
            'generic' => [
                'intro' => "Ce support structure les notions essentielles du module {$moduleName} pour faciliter la révision.",
                'concepts' => ['Définitions principales', 'Concepts clés', 'Méthodes', 'Exemples', 'Applications', 'Erreurs fréquentes'],
                'sections' => [
                    ['title' => 'Concepts fondamentaux', 'content' => "Identifier les définitions et les idées principales du module {$moduleName}."],
                    ['title' => 'Méthodes de résolution', 'content' => 'Repérer les procédures, étapes ou raisonnements à appliquer dans les exercices.'],
                    ['title' => 'Applications', 'content' => 'Relier le cours aux TD, TP, exemples et situations professionnelles de la filière.'],
                    ['title' => 'Préparation examen', 'content' => 'Transformer chaque section en questions probables et refaire les exercices sans correction.'],
                ],
                'questions' => ['Définir les notions principales.', 'Donner un exemple concret.', 'Expliquer la méthode du chapitre.', 'Comparer deux concepts.', 'Proposer une application.'],
                'td' => [
                    ['title' => 'Exercice 1: Définitions', 'content' => 'Expliquer les notions principales avec vos mots.'],
                    ['title' => 'Exercice 2: Application', 'content' => 'Résoudre un cas pratique en suivant la méthode du cours.'],
                    ['title' => 'Exercice 3: Synthèse', 'content' => 'Construire une fiche courte avec concepts, exemples et pièges.'],
                ],
            ],
        ];

        $pack = $packs[$key] ?? $packs['generic'];
        $sections = in_array($kind, ['td', 'tp'], true) ? $pack['td'] : $pack['sections'];

        return [
            'source' => 'platform_academic_outline',
            'document_kind' => $kind,
            'document_title' => $title,
            'module' => [
                'name' => $moduleName,
                'code' => $module->code,
                'semester' => $module->semester,
                'year' => $module->year,
                'credits' => $module->credits,
            ],
            'introduction' => $pack['intro'],
            'sections' => $sections,
            'key_concepts' => $pack['concepts'],
            'definitions_to_know' => array_slice($pack['concepts'], 0, 6),
            'exam_questions' => $pack['questions'],
            'revision_advice' => [
                'Faire un résumé de chaque section en 3 lignes.',
                'Transformer chaque concept en flashcard.',
                'Refaire les exercices du TD sans correction.',
                'Réviser en priorité les notions liées aux questions probables.',
            ],
        ];
    }

    private function inferDocumentKind(string $title, string $type): string
    {
        $value = Str::lower(Str::ascii($title . ' ' . $type));

        if (Str::contains($value, ['td', 'travaux diriges', 'exercice', 'exercices'])) {
            return 'td';
        }

        if (Str::contains($value, ['tp', 'travaux pratiques', 'atelier', 'lab'])) {
            return 'tp';
        }

        if (Str::contains($value, ['exam', 'controle', 'quiz', 'qcm', 'evaluation'])) {
            return 'exam';
        }

        return 'cours';
    }

    private function moduleKnowledgeKey(string $moduleName): string
    {
        $value = Str::lower(Str::ascii($moduleName));

        if (Str::contains($value, ['algo'])) {
            return 'algorithmique';
        }

        if (Str::contains($value, ['base', 'donnee', 'bdd'])) {
            return 'base_donnees';
        }

        if (Str::contains($value, ['programm', 'web', 'java', 'developp', 'technolog'])) {
            return 'programmation';
        }

        if (Str::contains($value, ['math', 'algebre', 'analyse', 'stat', 'probab'])) {
            return 'mathematiques';
        }

        return 'generic';
    }

    private function askGroq(string $prompt): ?string
    {
        $apiKey = env('GROQ_API_KEY');
        if (!$apiKey) {
            return null;
        }

        try {
            $response = Http::withToken($apiKey)
                ->timeout(35)
                ->post('https://api.groq.com/openai/v1/chat/completions', [
                    'model' => env('GROQ_CHAT_MODEL', 'llama-3.1-8b-instant'),
                    'temperature' => 0.25,
                    'max_tokens' => 900,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Tu es IA Académique UPF Portal. Tu ne révèles jamais de secrets. Tu aides uniquement à partir du contexte académique fourni.',
                        ],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                ]);

            if ($response->failed()) {
                return null;
            }

            return trim((string) data_get($response->json(), 'choices.0.message.content'));
        } catch (\Throwable) {
            return null;
        }
    }

    private function isWeakAcademicAnswer(string $mode, ?string $answer): bool
    {
        if (!$answer) {
            return true;
        }

        if (!in_array($mode, ['summary', 'summary_global', 'summary_chapter', 'summary_section', 'summary_ultra', 'revision', 'flashcards', 'quiz', 'exam_prep', 'revision_document', 'document_analysis'], true)) {
            return false;
        }

        $plain = Str::lower(Str::ascii($answer));

        return Str::contains($plain, ['informations personnelles de l etudiant', 'nom :', 'adresse e-mail'])
            && Str::contains($plain, ['analyse complete necessite', 'metadonnees']);
    }

    private function fallbackAnswer(string $mode, array $context, string $question): string
    {
        $student = $context['student'];
        $modules = collect($context['modules']);
        $moduleNames = $modules->pluck('name')->filter()->implode(', ') ?: 'aucun module disponible';
        $average = $context['summary']['average'] ? number_format((float) $context['summary']['average'], 2) . '/20' : 'non disponible';
        $document = $context['selected_document'];
        $documentTitle = $document['title'] ?? 'aucun document précis';
        $materials = $modules->flatMap(fn ($module) => $module['course_materials'] ?? [])->pluck('title')->filter()->take(8)->implode(', ') ?: 'aucun support listé';
        $outline = $document['academic_content'] ?? ($modules->first()['course_outline'] ?? null);
        $outlineText = $this->formatAcademicOutline($outline);

        return match ($mode) {
            'document_analysis' => "Analyse locale du document:\n\nDocument: {$documentTitle}\nSupports disponibles: {$materials}\n\n{$outlineText}",
            'summary_global' => "Résumé global local:\n\nDocument: {$documentTitle}\nModule(s): {$moduleNames}\n\n{$outlineText}",
            'summary_chapter' => "Résumé par chapitre local:\n\n{$outlineText}",
            'summary_section' => "Résumé par section pour la révision ciblée:\n\n{$outlineText}",
            'summary_ultra' => "Résumé ultra-court:\n\nModule(s): {$moduleNames}.\nÀ retenir: définitions clés, méthodes principales, exemples vus en TD/TP, questions de quiz et erreurs fréquentes. Révisez d abord les supports: {$materials}.",
            'summary' => "Résumé disponible localement:\n\nFilière: {$student['filiere']}\nNiveau/Groupe: {$student['level']} - {$student['group']}\nModules concernés: {$moduleNames}\n\nPour un résumé plus détaillé, ajoutez des supports de cours dans Classroom ou choisissez un module précis.",
            'revision' => "Fiche de révision locale:\n\n1. Relisez les supports Classroom des modules: {$moduleNames}.\n2. Priorisez les modules avec note finale faible ou absences élevées.\n3. Travaillez chaque module en 3 blocs: notions clés, exercices, auto-test.\n4. Objectif actuel: {$student['target_grade']}/20. Moyenne actuelle: {$average}.",
            'flashcards' => "Flashcards locales:\n\n1. Question: Quel est l objectif du module sélectionné ?\nRéponse: Maîtriser les notions principales indiquées dans les supports.\n\n2. Question: Quels documents réviser en priorité ?\nRéponse: {$materials}.\n\n3. Question: Comment vérifier ma maîtrise ?\nRéponse: refaire les exercices, quiz et expliquer chaque notion sans regarder le cours.",
            'quiz' => "Quiz local:\n\nQCM: Quel support faut-il réviser en premier ?\nA. Le support principal du module\nB. Un document non lié\nC. Rien\nRéponse: A\n\nVrai/Faux: Les TD/TP servent à appliquer le cours.\nRéponse: Vrai\n\nQuestion ouverte: Expliquez une notion clé du module avec un exemple concret.",
            'simplify' => "Explication simplifiée locale:\n\nPrenez le concept demandé, puis travaillez-le en 3 niveaux:\n1. Définition simple avec vos mots.\n2. Exemple concret lié au module.\n3. Exercice d application.\n\nQuestion reçue: " . ($question ?: 'aucune question précise.'),
            'qa' => "Réponse locale basée sur les documents disponibles:\n\nDocuments connus: {$materials}.\nJe peux répondre précisément si le document contient un texte exploitable ou si vous formulez une question sur un support/titre/module précis.",
            'exam_prep' => "Préparation examen locale:\n\n1. Modules à prioriser: ceux avec note faible, absences élevées ou supports nombreux.\n2. Réviser: {$materials}.\n3. Faire: fiches, flashcards, quiz, exercices.\n4. Vérifier: expliquer chaque notion et refaire les exemples sans aide.",
            'gaps' => "Détection des lacunes locale:\n\nMoyenne: {$average}.\nModules à renforcer: {$context['summary']['risk_modules']}.\nAbsences totales: {$context['summary']['total_absences']}.\n\nPriorité: modules non validés, chapitres manqués, exercices non maîtrisés.",
            'advice' => "Conseils personnalisés locaux:\n\n- Travaillez 2 modules prioritaires par semaine.\n- Faites une fiche par support important.\n- Transformez chaque définition en flashcard.\n- Gardez 30 minutes par jour pour exercices/quiz.\n- Objectif: progresser vers {$student['target_grade']}/20.",
            'planning' => "Programme de révision local:\n\nJour 1: lecture active des supports.\nJour 2: résumé par chapitre.\nJour 3: exercices TD/TP.\nJour 4: flashcards + quiz.\nJour 5: examen blanc.\nWeekend: correction des lacunes et révision ultra-courte.",
            'revision_document' => "Document de révision local:\n\nFiche de synthèse:\n- Module(s): {$moduleNames}\n- Supports: {$materials}\n- Objectifs: comprendre, appliquer, s auto-évaluer\n\nCarte mentale textuelle:\nCours -> Concepts -> Définitions -> Méthodes -> Exemples -> Exercices -> Quiz -> Examen.",
            'orientation' => "Orientation locale:\n\nFilière: {$student['filiere']}.\nMoyenne: {$average}.\nModules validés: {$context['summary']['validated_modules']}.\nModules à renforcer: {$context['summary']['risk_modules']}.\n\nConseil: consolidez d abord les modules à risque, puis développez un portfolio/projet lié à votre filière.",
            default => "Assistant IA local:\n\nVous êtes en {$student['filiere']} ({$student['group']}). Je peux aider sur vos modules, notes, absences, révisions, résumés et orientation. Question reçue: " . ($question ?: 'aucune question précise.'),
        };
    }

    private function formatAcademicOutline(?array $outline): string
    {
        if (!$outline) {
            return 'Aucun contenu pédagogique structuré n est disponible pour ce module.';
        }

        $lines = [];
        $lines[] = 'Introduction';
        $lines[] = $outline['introduction'] ?? 'Introduction non disponible.';
        $lines[] = '';
        $lines[] = 'Sections à réviser';

        foreach (($outline['sections'] ?? []) as $index => $section) {
            $number = $index + 1;
            $lines[] = "{$number}. " . ($section['title'] ?? 'Section');
            $lines[] = '- ' . ($section['content'] ?? 'Contenu à compléter.');
        }

        $concepts = collect($outline['key_concepts'] ?? [])->filter()->take(10)->implode(', ');
        if ($concepts !== '') {
            $lines[] = '';
            $lines[] = 'Concepts clés';
            $lines[] = $concepts;
        }

        $questions = collect($outline['exam_questions'] ?? [])->filter()->take(6);
        if ($questions->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'Questions probables';
            foreach ($questions as $question) {
                $lines[] = "- {$question}";
            }
        }

        $advice = collect($outline['revision_advice'] ?? [])->filter()->take(4);
        if ($advice->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'Méthode de révision';
            foreach ($advice as $item) {
                $lines[] = "- {$item}";
            }
        }

        return implode("\n", $lines);
    }
}
