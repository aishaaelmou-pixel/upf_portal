<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    /**
     * Display the academic structure hierarchy.
     */
    public function index()
    {
        // Eager load years, semesters, and modules for efficient queries
        $filieres = Filiere::with(['years.semesters.modules'])->get();
        return view('academic.index', compact('filieres'));
    }
}
