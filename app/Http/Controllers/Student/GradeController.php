<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $grades = Auth::user()->student->grades()->with('module')->get();

        return view('student.grades.index', compact('grades'));
    }
}
