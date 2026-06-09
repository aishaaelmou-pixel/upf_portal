<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Module;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $moduleIds = $professor->teachingModules()
            ->get()
            ->pluck('id');

        $sessions = AttendanceSession::where('professor_id', $professor->id)
            ->whereIn('module_id', $moduleIds)
            ->with(['module', 'records'])
            ->latest('date')
            ->get();

        return view('professor.attendance.index', compact('sessions'));
    }

    public function create(Module $module)
    {
        $this->authorizeModule($module);
        $students = Student::whereIn('group_id', $module->groups()->pluck('groups.id'))
            ->with('user')
            ->orderBy('cne')
            ->get();

        return view('professor.attendance.create', compact('module', 'students'));
    }

    public function store(Request $request, Module $module)
    {
        $this->authorizeModule($module);

        $data = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'required_with:end_time'],
            'end_time' => ['nullable', 'required_with:start_time', 'after:start_time'],
            'presence' => ['required', 'array'],
            'presence.*' => ['boolean'],
        ]);
        $professorId = Auth::user()->professor->id;

        if (!empty($data['start_time']) && !empty($data['end_time'])) {
            $hasConflict = AttendanceSession::where('professor_id', $professorId)
                ->whereDate('date', $data['date'])
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->exists();

            if ($hasConflict) {
                return back()
                    ->withErrors([
                        'start_time' => 'Ce professeur a deja une seance sur ce creneau. Choisissez un autre horaire.',
                    ])
                    ->withInput();
            }
        }

        $session = AttendanceSession::create([
            'module_id' => $module->id,
            'professor_id' => $professorId,
            'date' => $data['date'],
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
        ]);

        foreach ($data['presence'] as $studentId => $present) {
            AttendanceRecord::create([
                'attendance_session_id' => $session->id,
                'student_id' => $studentId,
                'is_present' => (bool) $present,
            ]);

            if (! $present) {
                Absence::firstOrCreate([
                    'student_id' => $studentId,
                    'module_id' => $module->id,
                    'date' => $data['date'],
                ], ['session_type' => 'cours']);
            }
        }

        return redirect()->route('professor.attendance.index')
            ->with('success', 'Liste de présence enregistrée.');
    }

    private function authorizeModule(Module $module): void
    {
        if (! Auth::user()->professor->teachingModules()->where('modules.id', $module->id)->exists()) {
            abort(403);
        }
    }
}
