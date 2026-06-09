<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the homepage with academic hierarchy.
     */
    public function index()
    {
        // Eager load modules for each filiere
        $filieres = Filiere::with('modules')->get();
        return view('welcome', compact('filieres'));
    }
}
