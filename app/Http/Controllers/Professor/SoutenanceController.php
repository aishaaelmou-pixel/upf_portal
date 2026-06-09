<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Student;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SoutenanceController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $modules   = $professor->teachingModules()->with('groups.students.user', 'filiere')->get();
        $groups    = $modules->flatMap->groups->unique('id')->values();
        $pfeStudents = Student::whereIn('group_id', $groups->where('level', '>=', 3)->pluck('id'))
            ->with('user', 'group')
            ->get();

        $soutenances = session('soutenances', []);

        return view('professor.soutenances.index', compact('modules', 'pfeStudents', 'soutenances', 'professor'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_name'  => ['required', 'string', 'max:255'],
            'pfe_title'     => ['required', 'string', 'max:500'],
            'defense_date'  => ['required', 'date'],
            'defense_time'  => ['required'],
            'room'          => ['required', 'string', 'max:100'],
            'jury'          => ['required', 'string', 'max:1000'],
            'duration_min'  => ['required', 'integer', 'min:15', 'max:180'],
            'module_id'     => ['nullable', 'exists:modules,id'],
        ]);

        $data['reference'] = 'SOUT-' . date('Y') . '-' . str_pad((string)(count(session('soutenances', [])) + 1), 4, '0', STR_PAD_LEFT);
        $data['status']    = 'planifiée';
        $data['created_at'] = now()->format('d/m/Y H:i');

        $soutenances   = session('soutenances', []);
        $soutenances[] = $data;
        session(['soutenances' => $soutenances]);

        // Notify admins
        User::where('role', 'admin')->each(fn($a) => Notification::create([
            'user_id' => $a->id,
            'title'   => 'Nouvelle soutenance planifiée',
            'message' => "Soutenance de « {$data['pfe_title']} » le {$data['defense_date']} à {$data['defense_time']}.",
        ]));

        return back()->with('success', "Soutenance planifiée — Réf. {$data['reference']}");
    }
}
