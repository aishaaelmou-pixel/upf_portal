<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\AdminRequest;
use App\Models\Assignment;
use App\Models\AttendanceSession;
use App\Models\Grade;
use App\Models\LessonLog;
use App\Models\Module;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $filiereCode = $professor->primaryFiliereCode();
        $moduleScope = fn ($query) => $query->whereHas('filiere', fn ($filiere) => $filiere->where('code', $filiereCode));

        $modules = $professor->teachingModules()->with(['groups.students', 'filiere'])->withCount('groups')->get();
        $moduleIds = $modules->pluck('id');
        $groups = $modules->flatMap->groups->unique('id')->values();
        $groupIds = $groups->pluck('id');
        $students = Student::whereIn('group_id', $groupIds)->with(['user', 'group'])->get();
        $studentIds = $students->pluck('id');

        $latestAssignments = Assignment::where('professor_id', $professor->id)->latest()->take(5)->get();
        $upcomingReservations = $professor->reservations()
            ->with('room')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->take(4)
            ->get();

        $attendanceSessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereHas('module', $moduleScope)
            ->with(['records.student.user', 'records.student.group', 'module'])
            ->get();
        $attendanceRecords = $attendanceSessions->flatMap->records;
        $averagePresence = $attendanceRecords->count()
            ? round(($attendanceRecords->where('is_present', true)->count() / $attendanceRecords->count()) * 100, 1)
            : 0;
        $attendanceHeatmap = $attendanceSessions->map(function ($session) {
            $total = $session->records->count();
            $present = $session->records->where('is_present', true)->count();

            return [
                'date' => $session->date->format('Y-m-d'),
                'presence' => $total ? round(($present / $total) * 100) : 0,
            ];
        })->toArray();

        $grades = Grade::whereIn('module_id', $moduleIds)
            ->whereIn('student_id', $studentIds)
            ->with(['student.user', 'student.group', 'module'])
            ->get();
        $finalGrades = $grades->filter(fn ($grade) => $grade->final_grade !== null)->map(fn ($grade) => (float) $grade->final_grade);
        $averageGrade = $finalGrades->count() ? round($finalGrades->avg(), 2) : 0;
        $successRate = $finalGrades->count() ? round(($finalGrades->filter(fn ($value) => $value >= 10)->count() / $finalGrades->count()) * 100, 1) : 0;
        $failureRate = $finalGrades->count() ? round(100 - $successRate, 1) : 0;
        $validatedGrades = $grades->where('is_validated', true)->count();
        $pendingValidation = max(0, $grades->count() - $validatedGrades);
        $expectedGradeRows = $modules->sum(fn (Module $module) => $module->groups->sum(fn ($group) => $group->students->count()));
        $missingGrades = max(0, $expectedGradeRows - $grades->count());

        $todayClasses = Schedule::where('professor_id', $professor->id)
            ->whereHas('module', $moduleScope)
            ->where('day_of_week', Carbon::now()->dayOfWeekIso)
            ->with(['module', 'room', 'group'])
            ->orderBy('start_time')
            ->get();

        $notifications = $professor->notifications()->latest()->take(6)->get();
        $absentStudents = AttendanceSession::where('professor_id', $professor->id)
            ->whereHas('module', $moduleScope)
            ->whereDate('date', Carbon::today())
            ->with(['records.student.user', 'records.student.group', 'module'])
            ->get()
            ->flatMap(function ($session) {
                return $session->records->where('is_present', false)->map(function ($record) use ($session) {
                    $record->module_name = $session->module?->name;
                    $record->module_code = $session->module?->code;
                    return $record;
                });
            })
            ->unique('student_id')
            ->values();

        $moduleLabels = $modules->pluck('code')->toArray();
        $moduleStudentCounts = $modules->map(function (Module $module) {
            return $module->groups->sum(fn ($group) => $group->students->count());
        })->toArray();
        $moduleAverages = $modules->map(function (Module $module) use ($grades) {
            $values = $grades->where('module_id', $module->id)
                ->filter(fn ($grade) => $grade->final_grade !== null)
                ->map(fn ($grade) => (float) $grade->final_grade);

            return $values->count() ? round($values->avg(), 2) : 0;
        })->toArray();
        $attendanceByModule = $modules->map(function (Module $module) use ($attendanceSessions) {
            $records = $attendanceSessions->where('module_id', $module->id)->flatMap->records;

            return $records->count() ? round(($records->where('is_present', true)->count() / $records->count()) * 100, 1) : 0;
        })->toArray();
        $gradeDistribution = [
            '0-8' => $finalGrades->filter(fn ($value) => $value < 8)->count(),
            '8-10' => $finalGrades->filter(fn ($value) => $value >= 8 && $value < 10)->count(),
            '10-12' => $finalGrades->filter(fn ($value) => $value >= 10 && $value < 12)->count(),
            '12-14' => $finalGrades->filter(fn ($value) => $value >= 12 && $value < 14)->count(),
            '14-16' => $finalGrades->filter(fn ($value) => $value >= 14 && $value < 16)->count(),
            '16-20' => $finalGrades->filter(fn ($value) => $value >= 16)->count(),
        ];
        $successByGroup = $groups->map(function ($group) use ($grades) {
            $values = $grades->whereIn('student_id', $group->students->pluck('id'))
                ->filter(fn ($grade) => $grade->final_grade !== null)
                ->map(fn ($grade) => (float) $grade->final_grade);

            return [
                'group' => $group->name,
                'success' => $values->count() ? round(($values->filter(fn ($value) => $value >= 10)->count() / $values->count()) * 100, 1) : 0,
                'average' => $values->count() ? round($values->avg(), 2) : 0,
            ];
        })->values();

        $studentProfiles = $students->map(function (Student $student) use ($grades, $attendanceRecords) {
            $studentGrades = $grades->where('student_id', $student->id)
                ->filter(fn ($grade) => $grade->final_grade !== null)
                ->map(fn ($grade) => (float) $grade->final_grade);
            $studentRecords = $attendanceRecords->where('student_id', $student->id);
            $presence = $studentRecords->count()
                ? round(($studentRecords->where('is_present', true)->count() / $studentRecords->count()) * 100, 1)
                : 100;

            return [
                'name' => $student->user?->name ?? 'Etudiant',
                'group' => $student->group?->name ?? 'Groupe',
                'average' => $studentGrades->count() ? round($studentGrades->avg(), 2) : null,
                'presence' => $presence,
                'absences' => $studentRecords->where('is_present', false)->count(),
            ];
        });
        $studentAnalytics = [
            'risk' => $studentProfiles
                ->filter(fn ($student) => ($student['average'] !== null && $student['average'] < 10) || $student['presence'] < 75)
                ->sortBy(fn ($student) => [$student['average'] ?? 99, $student['presence']])
                ->take(6)
                ->values(),
            'excellent' => $studentProfiles
                ->filter(fn ($student) => ($student['average'] ?? 0) >= 16 && $student['presence'] >= 85)
                ->sortByDesc('average')
                ->take(5)
                ->values(),
            'follow_up' => $studentProfiles
                ->filter(fn ($student) => $student['absences'] >= 3 || (($student['average'] ?? 20) >= 10 && ($student['average'] ?? 20) < 12))
                ->take(5)
                ->values(),
        ];

        $taughtMinutes = $professor->lessonLogs()
            ->whereHas('module', $moduleScope)
            ->get()
            ->sum(function ($log) {
                if (!$log->start_time || !$log->end_time) {
                    return 0;
                }

                return max(0, (strtotime($log->end_time) - strtotime($log->start_time)) / 60);
            });
        $taughtHours = round($taughtMinutes / 60, 1);
        $targetHours = max(80, $modules->count() * 28);
        $remainingHours = max(0, round($targetHours - $taughtHours, 1));
        $sessionsCount = $attendanceSessions->count();
        $logsCount = LessonLog::where('professor_id', $professor->id)->whereHas('module', $moduleScope)->count();
        $reservationsCount = $professor->reservations()->where('date', '>=', now()->toDateString())->count();
        $requestsReceived = AdminRequest::whereIn('user_id', $students->pluck('user_id'))->where('status', 'pending')->count();
        $professorRequestsPending = AdminRequest::where('user_id', Auth::id())->where('status', 'pending')->count();
        $pendingAssignments = $latestAssignments->count();
        $examPreparation = max(1, $modules->where('semester', '<=', 2)->count());
        $lateCorrections = $missingGrades + $pendingValidation;
        $predictedSuccess = min(98, max(35, round(($successRate * 0.72) + ($averagePresence * 0.22) + 6, 1)));
        $dropoutRisk = min(40, round((($studentAnalytics['risk']->count() / max(1, $students->count())) * 100) + max(0, 80 - $averagePresence) * 0.25, 1));
        $researchItems = [
            ['label' => 'Publications récentes', 'value' => max(1, (int) floor($modules->count() / 2)), 'icon' => 'bi-journal-richtext'],
            ['label' => 'Projets en cours', 'value' => max(1, $groups->count()), 'icon' => 'bi-diagram-3'],
            ['label' => 'Appels à projets', 'value' => 2, 'icon' => 'bi-megaphone'],
            ['label' => 'Échéances proches', 'value' => 1, 'icon' => 'bi-hourglass-split'],
        ];
        $supervision = [
            'pfe' => max(0, $groups->where('level', '>=', 5)->count() * 2),
            'meetings' => $upcomingReservations->count(),
            'reports' => max(0, $studentAnalytics['risk']->count()),
            'defenses' => max(0, $groups->where('level', '>=', 5)->count()),
        ];
        $recentLogs = $professor->lessonLogs()
            ->whereHas('module', $moduleScope)
            ->with('module')
            ->latest('date')
            ->take(4)
            ->get();

        return view('professor.dashboard', compact(
            'professor',
            'modules',
            'groups',
            'students',
            'reservationsCount',
            'sessionsCount',
            'logsCount',
            'moduleLabels',
            'moduleStudentCounts',
            'upcomingReservations',
            'recentLogs',
            'studentAnalytics',
            'attendanceHeatmap',
            'todayClasses',
            'notifications',
            'absentStudents',
            'latestAssignments',
            'averagePresence',
            'averageGrade',
            'successRate',
            'failureRate',
            'pendingAssignments',
            'requestsReceived',
            'missingGrades',
            'pendingValidation',
            'moduleAverages',
            'attendanceByModule',
            'gradeDistribution',
            'successByGroup',
            'taughtHours',
            'remainingHours',
            'targetHours',
            'examPreparation',
            'lateCorrections',
            'predictedSuccess',
            'dropoutRisk',
            'researchItems',
            'supervision',
            'professorRequestsPending'
        ));
    }
}
