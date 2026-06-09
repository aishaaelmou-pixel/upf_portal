<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student->load('group.modules');
        $modules = $student->group->modules;

        // Mock a list of exams based on the student's modules
        $exams = [];
        $baseDate = \Carbon\Carbon::now()->addDays(5);

        foreach ($modules as $index => $module) {
            $examDate = $baseDate->copy()->addDays($index * 2);
            $exams[] = [
                'module_name' => $module->name,
                'type' => 'Examen final',
                'date' => $examDate->translatedFormat('d F Y'),
                'time' => '09:00 - 11:00',
                'status' => 'À venir',
                'room' => 'Salle ' . (100 + $index),
                'days_left' => abs(intval($examDate->diffInDays(\Carbon\Carbon::now())))
            ];
        }

        return view('student.exams', compact('exams'));
    }
}
