<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::where('group_id', Auth::user()->student->group_id)
            ->with(['module', 'professor.user', 'room'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('shared.schedule', [
            'schedules' => $schedules,
            'title' => 'Mon emploi du temps',
        ]);
    }
}
