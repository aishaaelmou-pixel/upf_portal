<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\LessonLog;
use App\Models\Grade;
use App\Models\AttendanceSession;
use Illuminate\Support\Facades\Auth;

class PortfolioController extends Controller
{
    public function index()
    {
        $professor  = Auth::user()->professor;
        $user       = Auth::user();
        $modules    = $professor->teachingModules()->with('filiere', 'groups')->get();

        $taughtMinutes = $professor->lessonLogs()->get()->sum(function ($log) {
            if (!$log->start_time || !$log->end_time) return 0;
            return max(0, (strtotime($log->end_time) - strtotime($log->start_time)) / 60);
        });
        $taughtHours = round($taughtMinutes / 60, 1);

        $sessionsCount     = AttendanceSession::where('professor_id', $professor->id)->count();
        $modulesCount      = $modules->count();
        $studentsReached   = $modules->flatMap->groups->flatMap->students->unique('id')->count();
        $recentLogs        = $professor->lessonLogs()->with('module')->latest('date')->take(5)->get();

        return view('professor.portfolio.index', compact(
            'professor', 'user', 'modules',
            'taughtHours', 'sessionsCount', 'modulesCount',
            'studentsReached', 'recentLogs'
        ));
    }
}
