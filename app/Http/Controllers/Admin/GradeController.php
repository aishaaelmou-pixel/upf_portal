<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Student;
use App\Models\GradeHistory;
use App\Services\GradeCalculator;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $moduleId = $request->get('module_id');
        $grades = Grade::with(['student.user', 'module'])
            ->when($moduleId, fn ($q) => $q->where('module_id', $moduleId))
            ->latest()
            ->paginate(20);

        $students = Student::with('user')->get();

        return view('admin.grades.index', [
            'grades' => $grades,
            'modules' => Module::all(),
            'moduleId' => $moduleId,
            'students' => $students,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'module_id' => ['required', 'exists:modules,id'],
            'cc1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'cc2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'exam' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ]);

        $cc1 = isset($data['cc1']) && $data['cc1'] !== '' ? (float) $data['cc1'] : null;
        $cc2 = isset($data['cc2']) && $data['cc2'] !== '' ? (float) $data['cc2'] : null;
        $exam = isset($data['exam']) && $data['exam'] !== '' ? (float) $data['exam'] : null;

        Grade::updateOrCreate(
            ['student_id' => $data['student_id'], 'module_id' => $data['module_id']],
            [
                'cc1' => $cc1,
                'cc2' => $cc2,
                'exam' => $exam,
                'final_grade' => GradeCalculator::final($cc1, $cc2, $exam),
                'is_validated' => false,
            ]
        );

        return back()->with('success', 'Note ajoutée et calculée automatiquement.');
    }

    public function update(Request $request, Grade $grade)
    {
        $data = $request->validate([
            'cc1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'cc2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'exam' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ]);

        $cc1 = isset($data['cc1']) && $data['cc1'] !== '' ? (float) $data['cc1'] : null;
        $cc2 = isset($data['cc2']) && $data['cc2'] !== '' ? (float) $data['cc2'] : null;
        $exam = isset($data['exam']) && $data['exam'] !== '' ? (float) $data['exam'] : null;

        // Log history of changes
        GradeHistory::create([
            'grade_id' => $grade->id,
            'user_id' => auth()->id(),
            'old_cc1' => $grade->cc1,
            'old_cc2' => $grade->cc2,
            'old_exam' => $grade->exam,
            'new_cc1' => $cc1,
            'new_cc2' => $cc2,
            'new_exam' => $exam,
        ]);

        $grade->update([
            'cc1' => $cc1,
            'cc2' => $cc2,
            'exam' => $exam,
            'final_grade' => GradeCalculator::final($cc1, $cc2, $exam),
            'is_validated' => false, // Reset validation upon edit
        ]);

        return back()->with('success', 'Note mise à jour avec recalcul automatique. En attente de re-validation.');
    }

    public function validateGrade(Grade $grade)
    {
        $grade->update(['is_validated' => true]);
        return back()->with('success', 'Note validée officiellement.');
    }

    public function history()
    {
        $histories = GradeHistory::with(['grade.student.user', 'grade.module', 'user'])
            ->latest()
            ->paginate(30);

        return view('admin.grades.history', compact('histories'));
    }

    public function ranking(Request $request)
    {
        $moduleId = $request->get('module_id');

        $rankings = Grade::with(['student.user', 'module'])
            ->when($moduleId, fn($q) => $q->where('module_id', $moduleId))
            ->whereNotNull('final_grade')
            ->orderByDesc('final_grade')
            ->get();

        $totalCount = $rankings->count();
        $averageGrade = $totalCount > 0 ? round($rankings->avg('final_grade'), 2) : 0;
        $maxGrade = $totalCount > 0 ? round($rankings->max('final_grade'), 2) : 0;
        $minGrade = $totalCount > 0 ? round($rankings->min('final_grade'), 2) : 0;
        $passedCount = $rankings->where('final_grade', '>=', 10)->count();
        $passRate = $totalCount > 0 ? round(($passedCount / $totalCount) * 100, 1) : 0;

        // Grade distribution for chart
        $distribution = [
            '0-4'   => $rankings->filter(fn($g) => $g->final_grade < 5)->count(),
            '5-7'   => $rankings->filter(fn($g) => $g->final_grade >= 5 && $g->final_grade < 8)->count(),
            '8-9'   => $rankings->filter(fn($g) => $g->final_grade >= 8 && $g->final_grade < 10)->count(),
            '10-11' => $rankings->filter(fn($g) => $g->final_grade >= 10 && $g->final_grade < 12)->count(),
            '12-13' => $rankings->filter(fn($g) => $g->final_grade >= 12 && $g->final_grade < 14)->count(),
            '14-15' => $rankings->filter(fn($g) => $g->final_grade >= 14 && $g->final_grade < 16)->count(),
            '16-20' => $rankings->filter(fn($g) => $g->final_grade >= 16)->count(),
        ];

        // Component averages for radar chart
        $avgCc1  = $totalCount > 0 ? round($rankings->avg('cc1'), 2) : 0;
        $avgCc2  = $totalCount > 0 ? round($rankings->avg('cc2'), 2) : 0;
        $avgExam = $totalCount > 0 ? round($rankings->avg('exam'), 2) : 0;

        return view('admin.grades.ranking', [
            'rankings'     => $rankings,
            'modules'      => Module::all(),
            'moduleId'     => $moduleId,
            'totalCount'   => $totalCount,
            'averageGrade' => $averageGrade,
            'maxGrade'     => $maxGrade,
            'minGrade'     => $minGrade,
            'passedCount'  => $passedCount,
            'passRate'     => $passRate,
            'distribution' => $distribution,
            'avgCc1'       => $avgCc1,
            'avgCc2'       => $avgCc2,
            'avgExam'      => $avgExam,
        ]);
    }

    public function aiPerformanceAnalysis(Request $request)
    {
        $moduleId = $request->get('module_id');
        $module   = Module::find($moduleId);
        $modules  = Module::all();

        $grades = Grade::with(['student.user', 'module'])
            ->when($moduleId, fn($q) => $q->where('module_id', $moduleId))
            ->whereNotNull('final_grade')
            ->get();

        $totalCount   = $grades->count();
        $passedCount  = $grades->where('final_grade', '>=', 10)->count();
        $failedCount  = $totalCount - $passedCount;
        $averageGrade = $totalCount > 0 ? round($grades->avg('final_grade'), 2) : 0;
        $passedRate   = $totalCount > 0 ? round(($passedCount / $totalCount) * 100, 1) : 0;
        $maxGrade     = $totalCount > 0 ? round($grades->max('final_grade'), 2) : 0;
        $minGrade     = $totalCount > 0 ? round($grades->min('final_grade'), 2) : 0;

        // Component averages
        $avgCc1  = $totalCount > 0 ? round($grades->avg('cc1'), 2) : 0;
        $avgCc2  = $totalCount > 0 ? round($grades->avg('cc2'), 2) : 0;
        $avgExam = $totalCount > 0 ? round($grades->avg('exam'), 2) : 0;

        // Grade distribution
        $distribution = [
            '0-4'   => $grades->filter(fn($g) => $g->final_grade < 5)->count(),
            '5-7'   => $grades->filter(fn($g) => $g->final_grade >= 5 && $g->final_grade < 8)->count(),
            '8-9'   => $grades->filter(fn($g) => $g->final_grade >= 8 && $g->final_grade < 10)->count(),
            '10-11' => $grades->filter(fn($g) => $g->final_grade >= 10 && $g->final_grade < 12)->count(),
            '12-13' => $grades->filter(fn($g) => $g->final_grade >= 12 && $g->final_grade < 14)->count(),
            '14-15' => $grades->filter(fn($g) => $g->final_grade >= 14 && $g->final_grade < 16)->count(),
            '16-20' => $grades->filter(fn($g) => $g->final_grade >= 16)->count(),
        ];

        // Performance level
        $performanceLevel = 'Critique';
        $performanceColor = 'danger';
        if ($averageGrade >= 14) { $performanceLevel = 'Excellent'; $performanceColor = 'success'; }
        elseif ($averageGrade >= 12) { $performanceLevel = 'Bien'; $performanceColor = 'info'; }
        elseif ($averageGrade >= 10) { $performanceLevel = 'Passable'; $performanceColor = 'warning'; }
        elseif ($averageGrade >= 8) { $performanceLevel = 'Insuffisant'; $performanceColor = 'warning'; }

        // AI Insights — structured analysis
        $aiInsights = [];
        if ($avgCc1 > 0 && $avgCc2 > 0) {
            $ccDiff = round($avgCc2 - $avgCc1, 2);
            if ($ccDiff > 1) {
                $aiInsights[] = ['icon' => 'graph-up-arrow', 'color' => 'success', 'text' => "Progression positive : la moyenne CC2 ({$avgCc2}/20) est supérieure au CC1 ({$avgCc1}/20), indiquant une amélioration."];
            } elseif ($ccDiff < -1) {
                $aiInsights[] = ['icon' => 'graph-down-arrow', 'color' => 'danger', 'text' => "Régression détectée : la moyenne CC2 ({$avgCc2}/20) est inférieure au CC1 ({$avgCc1}/20). Accompagnement recommandé."];
            } else {
                $aiInsights[] = ['icon' => 'dash-lg', 'color' => 'info', 'text' => "Stabilité : les moyennes CC1 ({$avgCc1}/20) et CC2 ({$avgCc2}/20) sont proches, performance constante."];
            }
        }
        if ($passedRate >= 80) {
            $aiInsights[] = ['icon' => 'check-circle', 'color' => 'success', 'text' => "Taux de réussite excellent ({$passedRate}%). La majorité des étudiants maîtrise le contenu."];
        } elseif ($passedRate >= 50) {
            $aiInsights[] = ['icon' => 'exclamation-triangle', 'color' => 'warning', 'text' => "Taux de réussite modéré ({$passedRate}%). Des actions ciblées pourraient améliorer les résultats."];
        } elseif ($totalCount > 0) {
            $aiInsights[] = ['icon' => 'x-circle', 'color' => 'danger', 'text' => "Taux de réussite critique ({$passedRate}%). Révision urgente du programme recommandée."];
        }
        if ($avgExam > 0 && ($avgCc1 + $avgCc2) > 0) {
            $ccAvg = round(($avgCc1 + $avgCc2) / 2, 2);
            if ($avgExam < $ccAvg - 2) {
                $aiInsights[] = ['icon' => 'journal-text', 'color' => 'warning', 'text' => "Moyenne d'examen ({$avgExam}/20) nettement inférieure aux CC ({$ccAvg}/20). Préparation insuffisante."];
            } elseif ($avgExam > $ccAvg + 2) {
                $aiInsights[] = ['icon' => 'trophy', 'color' => 'success', 'text' => "Moyenne d'examen ({$avgExam}/20) supérieure aux CC ({$ccAvg}/20). Bonne performance en examen."];
            }
        }

        // Recommendations
        $recommendations = [];
        if ($failedCount > 0) {
            $recommendations[] = "Organiser des séances de tutorat pour les {$failedCount} étudiants en échec.";
        }
        if ($avgExam < 10 && $avgExam > 0) {
            $recommendations[] = "Revoir le format de l'examen ou proposer des examens blancs préparatoires.";
        }
        if ($passedRate < 50 && $totalCount > 0) {
            $recommendations[] = "Envisager une session de rattrapage ou des travaux supplémentaires.";
        }
        $recommendations[] = "Suivre l'évolution des notes CC pour anticiper les difficultés avant l'examen.";

        // Weak and strong students
        $weakStudents   = $grades->where('final_grade', '<', 8)->sortBy('final_grade')->take(5);
        $strongStudents = $grades->sortByDesc('final_grade')->take(5);

        return view('admin.grades.ia-analyse', compact(
            'modules', 'module', 'moduleId',
            'averageGrade', 'passedCount', 'failedCount', 'totalCount', 'passedRate',
            'avgCc1', 'avgCc2', 'avgExam',
            'distribution', 'maxGrade', 'minGrade',
            'performanceLevel', 'performanceColor',
            'aiInsights', 'recommendations',
            'weakStudents', 'strongStudents', 'grades'
        ));
    }

    public function exportPdf(Request $request)
    {
        $moduleId = $request->get('module_id');
        $grades = Grade::with(['student.user', 'module'])
            ->when($moduleId, fn($q) => $q->where('module_id', $moduleId))
            ->orderByDesc('final_grade')
            ->get();
        $module = $moduleId ? Module::find($moduleId) : null;

        return view('admin.grades.export-pdf', [
            'grades' => $grades,
            'module' => $module,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $moduleId = $request->get('module_id');
        $grades = Grade::with(['student.user', 'module'])
            ->when($moduleId, fn($q) => $q->where('module_id', $moduleId))
            ->orderByDesc('final_grade')
            ->get();

        $filename = 'notes_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($grades) {
            $handle = fopen('php://output', 'w');
            // BOM for UTF-8 Excel compatibility
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, ['Étudiant', 'CNE', 'Module', 'CC1', 'CC2', 'Examen', 'Note Finale', 'Statut'], ';');
            foreach ($grades as $g) {
                fputcsv($handle, [
                    $g->student->user->name,
                    $g->student->cne,
                    $g->module->name,
                    $g->cc1 ?? '',
                    $g->cc2 ?? '',
                    $g->exam ?? '',
                    $g->final_grade ?? '',
                    $g->is_validated ? 'Validée' : 'En attente',
                ], ';');
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
