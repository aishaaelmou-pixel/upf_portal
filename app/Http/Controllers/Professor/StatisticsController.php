<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatisticsController extends Controller
{
    public function index()
    {
        $professor   = Auth::user()->professor;
        $filiereCode = $professor->primaryFiliereCode();
        $moduleScope = fn ($q) => $q->whereHas('filiere', fn ($f) => $f->where('code', $filiereCode));

        $modules  = $professor->teachingModules()->with('groups.students', 'filiere')->get();
        $moduleIds = $modules->pluck('id');
        $groups    = $modules->flatMap->groups->unique('id')->values();
        $groupIds  = $groups->pluck('id');
        $students  = Student::whereIn('group_id', $groupIds)->get();
        $studentIds = $students->pluck('id');

        $grades = Grade::whereIn('module_id', $moduleIds)
            ->whereIn('student_id', $studentIds)
            ->with('module', 'student.user', 'student.group')
            ->get();

        $finalGrades = $grades->filter(fn($g) => $g->final_grade !== null)->map(fn($g) => (float) $g->final_grade);
        $averageGrade = $finalGrades->count() ? round($finalGrades->avg(), 2) : 0;
        $successRate  = $finalGrades->count() ? round(($finalGrades->filter(fn($v) => $v >= 10)->count() / $finalGrades->count()) * 100, 1) : 0;
        $failureRate  = $finalGrades->count() ? round(100 - $successRate, 1) : 0;

        $gradeDistribution = [
            '0-8'   => $finalGrades->filter(fn($v) => $v < 8)->count(),
            '8-10'  => $finalGrades->filter(fn($v) => $v >= 8 && $v < 10)->count(),
            '10-12' => $finalGrades->filter(fn($v) => $v >= 10 && $v < 12)->count(),
            '12-14' => $finalGrades->filter(fn($v) => $v >= 12 && $v < 14)->count(),
            '14-16' => $finalGrades->filter(fn($v) => $v >= 14 && $v < 16)->count(),
            '16-20' => $finalGrades->filter(fn($v) => $v >= 16)->count(),
        ];

        $moduleAverages = $modules->map(fn($m) => [
            'label' => $m->code,
            'name'  => $m->name,
            'avg'   => $grades->where('module_id', $m->id)
                ->filter(fn($g) => $g->final_grade !== null)
                ->map(fn($g) => (float) $g->final_grade)
                ->avg() ?? 0,
            'success' => $grades->where('module_id', $m->id)
                ->filter(fn($g) => $g->final_grade !== null)
                ->filter(fn($g) => (float) $g->final_grade >= 10)
                ->count(),
            'total' => $grades->where('module_id', $m->id)->filter(fn($g) => $g->final_grade !== null)->count(),
        ])->values();

        $groupSuccess = $groups->map(fn($g) => [
            'group' => $g->name,
            'avg'   => $grades->whereIn('student_id', $g->students->pluck('id'))
                ->filter(fn($gr) => $gr->final_grade !== null)
                ->map(fn($gr) => (float) $gr->final_grade)->avg() ?? 0,
            'success' => $grades->whereIn('student_id', $g->students->pluck('id'))
                ->filter(fn($gr) => $gr->final_grade !== null && (float) $gr->final_grade >= 10)->count(),
            'total' => $grades->whereIn('student_id', $g->students->pluck('id'))
                ->filter(fn($gr) => $gr->final_grade !== null)->count(),
        ])->values();

        // Attendance stats
        $sessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereIn('module_id', $moduleIds)
            ->with('records')
            ->get();
        $records      = $sessions->flatMap->records;
        $avgPresence  = $records->count() ? round(($records->where('is_present', true)->count() / $records->count()) * 100, 1) : 0;

        $absencesByModule = $modules->map(fn($m) => [
            'label'   => $m->code,
            'absences' => Absence::where('module_id', $m->id)->whereIn('student_id', $studentIds)->count(),
        ])->values();

        return view('professor.statistics.index', compact(
            'modules', 'groups', 'averageGrade', 'successRate', 'failureRate',
            'gradeDistribution', 'moduleAverages', 'groupSuccess',
            'avgPresence', 'absencesByModule', 'finalGrades'
        ));
    }
}
