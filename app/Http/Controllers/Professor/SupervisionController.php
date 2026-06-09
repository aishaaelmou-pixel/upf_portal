<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupervisionController extends Controller
{
    public function index()
    {
        $professor  = Auth::user()->professor;
        $modules    = $professor->teachingModules()->with('groups.students.user', 'filiere')->get();
        $groups     = $modules->flatMap->groups->unique('id')->values();

        // PFE students = groups at level 3+ (final year)
        $pfeGroups   = $groups->where('level', '>=', 3)->values();
        $pfeStudents = Student::whereIn('group_id', $pfeGroups->pluck('id'))
            ->with('user', 'group')
            ->get();

        $meetings = [
            ['student' => 'Sélectionnez un étudiant', 'date' => now()->addDays(3)->format('d/m/Y'), 'topic' => 'Point d\'avancement', 'status' => 'Planifiée'],
            ['student' => 'À planifier', 'date' => now()->addDays(7)->format('d/m/Y'), 'topic' => 'Revue méthodologie', 'status' => 'En attente'],
        ];

        return view('professor.supervision.index', compact('pfeStudents', 'groups', 'meetings', 'modules'));
    }
}
