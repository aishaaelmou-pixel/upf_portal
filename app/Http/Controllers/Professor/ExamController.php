<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Student;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $modules = $professor->teachingModules()
            ->with(['groups.students.user', 'filiere'])
            ->get();

        return view('professor.exams.index', compact('modules'));
    }

    public function emargement(Module $module)
    {
        $this->authorizeModule($module);
        $students = Student::whereIn('group_id', $module->groups()->pluck('groups.id'))
            ->with('user', 'group')
            ->orderBy('cne')
            ->get();

        return view('professor.exams.emargement', compact('module', 'students'));
    }

    private function authorizeModule(Module $module): void
    {
        if (! Auth::user()->professor->teachingModules()->where('modules.id', $module->id)->exists()) {
            abort(403);
        }
    }
}
