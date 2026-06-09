<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AbsenceJustification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsenceController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        $modules = $student->group->modules;
        $allAbsences = Absence::where('student_id', $student->id)->get();
        
        $modulesData = [];
        $globalKpi = [
            'total_unjustified' => 0,
            'total_justified' => 0,
            'total_absences' => 0,
            'modules_at_risk' => 0,
            'global_attendance' => 100,
            'total_expected' => 0
        ];

        foreach ($modules as $module) {
            $moduleAbsences = $allAbsences->where('module_id', $module->id);
            $justified = $moduleAbsences->where('is_justified', true)->count();
            $unjustified = $moduleAbsences->where('is_justified', false)->count();
            $total = $moduleAbsences->count();
            
            // Expected sessions: schedule count * 14 weeks, fallback to 24 (average) if empty
            $weeklySessions = \App\Models\Schedule::where('group_id', $student->group_id)
                                ->where('module_id', $module->id)
                                ->count();
            $expected = $weeklySessions > 0 ? ($weeklySessions * 14) : 24;
            
            $attendanceRate = round(max(0, (($expected - $total) / $expected) * 100), 1);
            
            $status = 'Excellent';
            if ($attendanceRate < 60) {
                $status = 'Critique';
                $globalKpi['modules_at_risk']++;
            } elseif ($attendanceRate < 75) {
                $status = 'À risque';
                $globalKpi['modules_at_risk']++;
            }

            $globalKpi['total_unjustified'] += $unjustified;
            $globalKpi['total_justified'] += $justified;
            $globalKpi['total_absences'] += $total;
            $globalKpi['total_expected'] += $expected;

            $modulesData[] = [
                'id' => $module->id,
                'name' => $module->name,
                'semester' => $module->semester,
                'expected' => $expected,
                'justified' => $justified,
                'unjustified' => $unjustified,
                'total' => $total,
                'attendance_rate' => $attendanceRate,
                'status' => $status,
                'absences_list' => $moduleAbsences
            ];
        }

        if ($globalKpi['total_expected'] > 0) {
            $globalKpi['global_attendance'] = round(max(0, (($globalKpi['total_expected'] - $globalKpi['total_absences']) / $globalKpi['total_expected']) * 100), 1);
        }

        $justifications = $student->justifications()->with('module')->latest()->get();

        return view('student.absences.index', compact('modulesData', 'globalKpi', 'justifications', 'modules'));
    }

    public function storeJustification(Request $request)
    {
        $student = Auth::user()->student;

        $data = $request->validate([
            'module_id' => ['nullable', 'exists:modules,id'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $request->file('file')->store('justifications', 'public');

        AbsenceJustification::create([
            'student_id' => $student->id,
            'module_id' => $data['module_id'] ?? null,
            'file_path' => $path,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Justificatif déposé avec succès.');
    }
}
