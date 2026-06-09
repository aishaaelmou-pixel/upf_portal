<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AdminRequest;
use App\Models\Filiere;
use App\Models\Grade;
use App\Models\Group;
use App\Models\Module;
use App\Models\Notification;
use App\Models\Student;
use App\Models\User;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $roomsCount = Room::count();
        $studentsCount = Student::count();
        $professorsCount = User::where('role', 'professor')->count();
        $modulesCount = Module::count();
        $filieresCount = Filiere::count();

        // Absences aujourd'hui
        $absencesToday = Absence::whereDate('date', today())->count();
        $totalAbsences = Absence::count();

        // Taux de présence
        $schedulesToday = Schedule::where('day_of_week', now()->dayOfWeek)->count();
        $expectedPresences = $schedulesToday * ($studentsCount > 0 ? (int)($studentsCount / max(Group::count(), 1)) : 0);
        $presenceRate = $expectedPresences > 0 ? round((1 - $absencesToday / max($expectedPresences, 1)) * 100, 1) : 100;

        // Moyenne générale
        $avgGrade = round((float) Grade::whereNotNull('final_grade')->avg('final_grade'), 2);

        // Étudiants à risque (moyenne < 8)
        $studentAvgs = Grade::select('student_id', DB::raw('AVG(final_grade) as avg_grade'))
            ->whereNotNull('final_grade')
            ->groupBy('student_id')
            ->get();
        $atRiskStudents = $studentAvgs->filter(fn($s) => $s->avg_grade < 8);
        $atRiskCount = $atRiskStudents->count();

        // Taux réussite / échec
        $totalWithGrades = $studentAvgs->count();
        $successCount = $studentAvgs->filter(fn($s) => $s->avg_grade >= 10)->count();
        $failureCount = $totalWithGrades - $successCount;
        $successRate = $totalWithGrades > 0 ? round($successCount / $totalWithGrades * 100, 1) : 0;
        $failureRate = $totalWithGrades > 0 ? round($failureCount / $totalWithGrades * 100, 1) : 0;

        $stats = [
            'students' => $studentsCount,
            'professors' => $professorsCount,
            'rooms' => $roomsCount,
            'modules' => $modulesCount,
            'filieres' => $filieresCount,
            'pending_requests' => AdminRequest::where('status', 'pending')->count(),
            'absences' => $totalAbsences,
            'absences_today' => $absencesToday,
            'presence_rate' => $presenceRate,
            'avg_grade' => $avgGrade,
            'at_risk_count' => $atRiskCount,
            'success_rate' => $successRate,
            'failure_rate' => $failureRate,
        ];

        $recentRequests = AdminRequest::with('user')->latest()->take(6)->get();

        $requestsByStatus = [
            'pending' => AdminRequest::where('status', 'pending')->count(),
            'approved' => AdminRequest::where('status', 'approved')->count(),
            'rejected' => AdminRequest::where('status', 'rejected')->count(),
        ];

        $topModules = Module::withCount('grades')
            ->orderByDesc('grades_count')
            ->take(5)
            ->get()
            ->map(fn ($m) => ['label' => $m->code, 'count' => $m->grades_count]);

        // Notifications importantes
        $importantNotifications = Notification::with('user')
            ->whereNull('read_at')
            ->latest()
            ->take(8)
            ->get();

        // Filière stats pour graphiques
        $filiereStats = Filiere::with('groups.students')->get()->map(function ($fil) {
            $studentIds = $fil->groups->flatMap(fn($g) => $g->students->pluck('id'));
            $avg = 0;
            if ($studentIds->count()) {
                $avg = Grade::whereIn('student_id', $studentIds)->whereNotNull('final_grade')->avg('final_grade');
            }
            return [
                'name' => $fil->name,
                'students_count' => $studentIds->count(),
                'avg' => round($avg ?? 0, 2),
            ];
        });

        // Étudiants à risque (détaillé)
        $atRiskDetails = [];
        if ($atRiskCount > 0) {
            $riskIds = $atRiskStudents->pluck('student_id');
            $atRiskDetails = Student::with(['user', 'group.filiere'])
                ->whereIn('id', $riskIds)
                ->get()
                ->map(function ($s) use ($studentAvgs) {
                    $avg = $studentAvgs->firstWhere('student_id', $s->id);
                    $s->avg_grade = round($avg->avg_grade ?? 0, 2);
                    $s->absence_count = Absence::where('student_id', $s->id)->count();
                    return $s;
                })->sortBy('avg_grade')->take(10);
        }

        // Absences par jour (7 derniers jours) pour graphique
        $absencesByDay = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $absencesByDay[] = [
                'label' => $date->format('d/m'),
                'count' => Absence::whereDate('date', $date->format('Y-m-d'))->count(),
            ];
        }

        // Calendrier académique (événements simulés)
        $calendarEvents = [
            ['title' => 'Rentrée universitaire', 'date' => '2024-09-15', 'type' => 'info'],
            ['title' => 'Début examens S1', 'date' => '2025-01-10', 'type' => 'danger'],
            ['title' => 'Vacances d\'hiver', 'date' => '2024-12-20', 'type' => 'success'],
            ['title' => 'Début S2', 'date' => '2025-02-01', 'type' => 'primary'],
            ['title' => 'Examens rattrapage', 'date' => '2025-06-15', 'type' => 'warning'],
            ['title' => 'Fin d\'année', 'date' => '2025-07-15', 'type' => 'info'],
        ];

        $recentActivities = User::orderBy('updated_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'recentRequests', 'requestsByStatus', 'topModules', 'recentActivities',
            'importantNotifications', 'filiereStats', 'atRiskDetails',
            'absencesByDay', 'calendarEvents', 'successRate', 'failureRate'
        ));
    }
}
