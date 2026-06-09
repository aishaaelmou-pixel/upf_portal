<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Module;
use App\Models\Student;
use App\Services\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $modules = Auth::user()->professor->teachingModules()->with('groups.students.user')->get();

        return view('professor.grades.index', compact('modules'));
    }

    public function edit(Module $module)
    {
        $this->authorizeModule($module);
        $students = Student::whereIn('group_id', $module->groups()->pluck('groups.id'))
            ->with('user')
            ->get();
        $grades = Grade::where('module_id', $module->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('professor.grades.edit', compact('module', 'students', 'grades'));
    }

    public function update(Request $request, Module $module)
    {
        $this->authorizeModule($module);

        $data = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.cc1' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'grades.*.cc2' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'grades.*.exam' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ]);

        foreach ($data['grades'] as $studentId => $values) {
            $cc1 = isset($values['cc1']) && $values['cc1'] !== '' ? (float) $values['cc1'] : null;
            $cc2 = isset($values['cc2']) && $values['cc2'] !== '' ? (float) $values['cc2'] : null;
            $exam = isset($values['exam']) && $values['exam'] !== '' ? (float) $values['exam'] : null;

            Grade::updateOrCreate(
                ['student_id' => $studentId, 'module_id' => $module->id],
                [
                    'cc1' => $cc1,
                    'cc2' => $cc2,
                    'exam' => $exam,
                    'final_grade' => GradeCalculator::final($cc1, $cc2, $exam),
                ]
            );
        }

        return back()->with('success', 'Notes enregistrées. Notes finales calculées automatiquement.');
    }

    private function authorizeModule(Module $module): void
    {
        if (! Auth::user()->professor->teachingModules()->where('modules.id', $module->id)->exists()) {
            abort(403);
        }
    }
}
