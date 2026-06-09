<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;

        $schedules = Schedule::where('professor_id', $professor->id)
            ->whereHas('module', fn ($query) => $query->whereHas('filiere', fn ($filiere) => $filiere->where('code', $professor->primaryFiliereCode())))
            ->with(['module', 'group', 'room'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('shared.schedule', [
            'schedules' => $schedules,
            'title' => 'Mon emploi du temps',
        ]);
    }
}
