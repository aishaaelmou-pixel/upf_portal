<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Module;
use App\Models\Professor;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['group', 'professor.user', 'module', 'room'])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.schedules.index', [
            'schedules' => $schedules,
            'groups' => Group::all(),
            'professors' => Professor::with('user')->get(),
            'modules' => Module::all(),
            'rooms' => Room::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'group_id' => ['required', 'exists:groups,id'],
            'professor_id' => ['required', 'exists:professors,id'],
            'module_id' => ['required', 'exists:modules,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'],
        ]);

        Schedule::create($data);

        return back()->with('success', 'Créneau EDT ajouté.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Créneau supprimé.');
    }
}
