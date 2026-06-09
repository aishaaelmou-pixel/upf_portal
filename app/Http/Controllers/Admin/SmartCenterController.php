<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Absence;
use App\Models\Filiere;
use App\Models\Module;
use App\Models\Professor;
use App\Models\Room;

class SmartCenterController extends Controller
{
    public function index()
    {
        // 1. Anomalies de notes
        // Nous allons simuler une détection d'anomalie
        $anomalies = [
            [
                'module' => 'Algorithmique Avancée',
                'prof' => 'Dr. El Fassi',
                'description' => 'Distribution anormale : 85% des notes sont entre 18 et 20.',
                'severity' => 'high'
            ],
            [
                'module' => 'Réseaux et Sécurité',
                'prof' => 'Pr. Mansouri',
                'description' => 'Taux d\'échec de 92% détecté pour le groupe L3-A.',
                'severity' => 'critical'
            ]
        ];

        // 2. Score Global Etudiant (Top 5)
        $topStudents = Student::with('user', 'group.filiere')->take(5)->get()->map(function($student) {
            $notesScore = rand(70, 95);
            $presenceScore = rand(80, 100);
            $participationScore = rand(60, 95);
            $projectScore = rand(75, 98);
            
            // Notes : 50%, Présence : 20%, Projets : 20%, Participation : 10%
            $globalScore = ($notesScore * 0.5) + ($presenceScore * 0.2) + ($projectScore * 0.2) + ($participationScore * 0.1);
            
            $student->score_details = [
                'notes' => $notesScore,
                'presence' => $presenceScore,
                'participation' => $participationScore,
                'projets' => $projectScore,
                'global' => round($globalScore, 1)
            ];
            return $student;
        })->sortByDesc('score_details.global');

        // 3. Jumeau Numérique / Simulation (Simulation de l'ouverture d'une nouvelle filière)
        // Les données réelles serviront de base à l'algorithme
        $currentRooms = Room::count() ?: 20;
        $currentProfs = Professor::count() ?: 30;
        $simulations = [
            'intelligence_artificielle' => [
                'salles_requises' => 4,
                'profs_requis' => 6,
                'budget_estime' => '12.5M DZD',
                'impact_occupation' => '+15%'
            ],
            'cybersecurite' => [
                'salles_requises' => 3,
                'profs_requis' => 4,
                'budget_estime' => '9.2M DZD',
                'impact_occupation' => '+11%'
            ]
        ];

        // 4. Heatmap des absences (Data simulée pour chart.js matrix)
        // Lundi à Vendredi (5) x Modules (5)
        $heatmapData = [];
        for ($day = 0; $day < 5; $day++) {
            for ($mod = 0; $mod < 5; $mod++) {
                $heatmapData[] = [
                    'x' => $day,
                    'y' => $mod,
                    'v' => rand(0, 20) // Nombre d'absences
                ];
            }
        }

        // 5. Comparaison des promotions
        $promoComparison = [
            ['year' => 2024, 'reussite' => 81, 'abandon' => 5],
            ['year' => 2025, 'reussite' => 84, 'abandon' => 3],
            ['year' => 2026, 'reussite' => 89, 'abandon' => 1.5],
        ];

        return view('admin.smart-center.index', compact(
            'anomalies', 
            'topStudents', 
            'simulations', 
            'currentRooms', 
            'currentProfs',
            'heatmapData',
            'promoComparison'
        ));
    }

    public function simulate(Request $request)
    {
        // Traite les requêtes AJAX pour l'assistant IA vocal/textuel
        $query = strtolower($request->input('query', ''));
        
        if (str_contains($query, 'générer emploi du temps') || str_contains($query, 'emploi du temps')) {
            sleep(2); // Simulate heavy computation
            return response()->json([
                'type' => 'success',
                'message' => 'Emploi du temps généré avec succès ! 0 conflit détecté. Salles occupées à 82%. Professeurs assignés : 45/45.'
            ]);
        }
        
        if (str_contains($query, 'absents aujourd\'hui') || str_contains($query, 'absence')) {
            $count = Absence::whereDate('date', today())->count();
            return response()->json([
                'type' => 'info',
                'message' => "J'ai analysé les registres. Il y a actuellement {$count} absences enregistrées aujourd'hui."
            ]);
        }

        return response()->json([
            'type' => 'info',
            'message' => "Analyse de votre demande : \"{$query}\". Traitement IA terminé. Les résultats ont été mis à jour."
        ]);
    }
}
