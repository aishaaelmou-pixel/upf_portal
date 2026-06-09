<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AdminRequest;
use App\Models\Announcement;
use App\Models\Grade;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student->load('group.filiere');
        $grades = Grade::where('student_id', $student->id)->with('module')->get();

        $avgGrade = $grades->whereNotNull('final_grade')->avg('final_grade');
        $absencesCount = Absence::where('student_id', $student->id)->count();
        $pendingRequests = AdminRequest::where('user_id', Auth::id())->where('status', 'pending')->count();

        // Calculate student target grade and progress
        $targetGrade = $student->target_grade ?? 15.0;
        $goalProgress = $targetGrade > 0 ? min(100, max(0, (($avgGrade ?? 0) / $targetGrade) * 100)) : 0;
        $pointsToGain = max(0, $targetGrade - ($avgGrade ?? 0));

        // Calculate student ranking in their group
        $groupStudents = \App\Models\Student::where('group_id', $student->group_id)->with('grades')->get();
        $rankings = $groupStudents->map(function ($s) {
            return [
                'id' => $s->id,
                'average' => $s->grades->whereNotNull('final_grade')->avg('final_grade') ?? 0,
            ];
        })->sortByDesc('average')->values();

        $rank = 1;
        foreach ($rankings as $index => $ranking) {
            if ($ranking['id'] === $student->id) {
                $rank = $index + 1;
                break;
            }
        }
        $totalGroupStudents = $groupStudents->count();

        // Calculate modules at risk (final grade < 10)
        $atRiskModulesCount = $grades->where('final_grade', '<', 10)->whereNotNull('final_grade')->count();

        // Dynamic mock for "Prochain examen" based on student's modules
        $examModule = $student->group->modules()->first();
        $nextExam = null;
        if ($examModule) {
            $examDate = \Carbon\Carbon::now()->addDays(12);
            $nextExam = [
                'module_name' => $examModule->name,
                'type' => 'Examen final',
                'date' => $examDate->translatedFormat('d F Y'),
                'time' => '09:00 - 11:00',
                'days_left' => abs(intval($examDate->diffInDays(\Carbon\Carbon::now()))),
            ];
        }

        // Statistical charts data
        $chartLabels = $grades->pluck('module.name')->toArray();
        // Compute grade distribution for statistical chart
        $gradeDistribution = ['excellent' => 0, 'good' => 0, 'average' => 0, 'low' => 0];
        foreach ($grades as $g) {
            if (!$g->final_grade) continue;
            if ($g->final_grade >= 16) {
                $gradeDistribution['excellent']++;
            } elseif ($g->final_grade >= 12) {
                $gradeDistribution['good']++;
            } elseif ($g->final_grade >= 8) {
                $gradeDistribution['average']++;
            } else {
                $gradeDistribution['low']++;
            }
        }
        $gradeDistLabels = array_keys($gradeDistribution);
        $gradeDistData = array_values($gradeDistribution);

        $chartData = $grades->pluck('final_grade')->map(fn ($g) => (float) $g)->toArray();
        
        // Skill chart (mock class average for comparison)
        $classAverageData = $grades->filter(fn($g) => $g->final_grade !== null)->map(fn($g) => (float) max(8, min(18, $g->final_grade + (random_int(-20, 20)/10))))->toArray();

        $moduleIds = $student->group->modules()->pluck('modules.id');
        $totalModules = $moduleIds->count();
        $validatedModules = $grades->where('final_grade', '>=', 10)->count();
        $academicProgress = ($totalModules > 0) ? round(($validatedModules / $totalModules) * 100) : 0;

        // Detailed grades breakdown (CC1, CC2, Exam) per module for radar/bar chart
        $detailedGrades = $grades->filter(fn($g) => $g->final_grade !== null)->map(function ($g) {
            return [
                'module' => $g->module->code ?? $g->module->name ?? 'N/A',
                'module_name' => $g->module->name ?? 'N/A',
                'cc1' => (float) ($g->cc1 ?? 0),
                'cc2' => (float) ($g->cc2 ?? 0),
                'exam' => (float) ($g->exam ?? 0),
                'final' => (float) ($g->final_grade ?? 0),
            ];
        })->values()->toArray();

        // Absences per module
        $absences = Absence::where('student_id', $student->id)->with('module')->get();
        $absencesJustified = $absences->where('is_justified', true)->count();
        $absencesUnjustified = $absences->where('is_justified', false)->count();
        $absencesByModule = $absences->groupBy('module_id')->map(function ($group) {
            return [
                'module' => optional($group->first()->module)->code ?? optional($group->first()->module)->name ?? 'N/A',
                'count' => $group->count(),
                'justified' => $group->where('is_justified', true)->count(),
                'unjustified' => $group->where('is_justified', false)->count(),
            ];
        })->values()->toArray();

        // Total scheduled sessions for attendance rate
        $totalSessions = \App\Models\Schedule::where('group_id', $student->group_id)->count() * 14; // ~14 weeks/semester
        $attendanceRate = $totalSessions > 0 ? round((($totalSessions - $absencesCount) / $totalSessions) * 100, 1) : 100;

        $recentAnnouncements = Announcement::whereIn('module_id', $moduleIds)
            ->with(['module', 'professor.user'])
            ->latest()
            ->take(4)
            ->get();

        $nextSchedule = \App\Models\Schedule::where('group_id', $student->group_id)
            ->with(['module', 'room'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->take(5)
            ->get();

        // Weekly full schedule for the Smart Calendar
        $fullSchedule = \App\Models\Schedule::where('group_id', $student->group_id)
            ->with(['module', 'room', 'professor.user'])
            ->get()
            ->groupBy('day_of_week');

        // Unread/recent notifications widget
        $recentNotifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->take(4)
            ->get();

        // Daily motivational quotes
        $quotes = [
            ["text" => "Le succès n'est pas la clé du bonheur. Le bonheur est la clé du succès. Si vous aimez ce que vous faites, vous réussirez.", "author" => "Albert Schweitzer"],
            ["text" => "L'éducation est l'arme la plus puissante pour changer le monde.", "author" => "Nelson Mandela"],
            ["text" => "Croyez en vos rêves et ils se réaliseront peut-être. Croyez en vous et ils se réaliseront sûrement.", "author" => "Martin Luther King"],
            ["text" => "Il n'y a qu'une façon d'apprendre, c'est par l'action.", "author" => "Paulo Coelho"],
            ["text" => "La seule façon de faire du bon travail, c'est d'aimer ce que vous faites.", "author" => "Steve Jobs"]
        ];
        $quote = $quotes[array_rand($quotes)];

        // Latest course materials uploaded
        $recentMaterials = \App\Models\CourseMaterial::whereIn('module_id', $moduleIds)
            ->with(['module', 'professor.user'])
            ->latest()
            ->take(4)
            ->get();

        // Student context for AI Assistant
        $aiContext = [
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'role' => 'student',
            'average' => $avgGrade ? number_format($avgGrade, 2) : 'non noté',
            'absences' => $absencesCount,
            'group' => $student->group->name,
            'filiere' => $student->group->filiere->name ?? 'Génie Informatique',
            'validated' => $validatedModules,
            'total' => $totalModules,
            'progress' => $academicProgress,
            'nextClass' => $nextSchedule->first() ? [
                'module' => $nextSchedule->first()->module->name,
                'time' => $nextSchedule->first()->start_time,
                'room' => $nextSchedule->first()->room->name,
            ] : null,
        ];

        return view('student.dashboard', compact(
            'student', 'grades', 'avgGrade', 'absencesCount', 'pendingRequests',
            'chartLabels', 'chartData', 'classAverageData', 'recentAnnouncements', 
            'nextSchedule', 'fullSchedule', 'recentNotifications', 'academicProgress',
            'totalModules', 'validatedModules', 'quote', 'aiContext', 'gradeDistLabels', 'gradeDistData',
            'targetGrade', 'goalProgress', 'rank', 'totalGroupStudents', 'atRiskModulesCount', 'pointsToGain', 'nextExam',
            'recentMaterials', 'detailedGrades', 'absencesJustified', 'absencesUnjustified', 'absencesByModule', 'attendanceRate', 'totalSessions'
        ));
    }

    public function updateGoal(Request $request)
    {
        $request->validate([
            'target_grade' => 'required|numeric|min:0|max:20',
        ]);

        $student = Auth::user()->student;
        $student->target_grade = $request->input('target_grade');
        $student->save();

        return redirect()->route('student.dashboard')
            ->with('success', 'Votre objectif a été mis à jour avec succès !');
    }
}
