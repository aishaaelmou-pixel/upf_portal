<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Module;
use App\Models\Professor;
use App\Models\Student;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        if (auth()->check()) {
            return redirect(auth()->user()->dashboardRoute());
        }

        $stats = [
            'students' => max(Student::count(), 12),
            'professors' => max(Professor::count(), 6),
            'modules' => max(Module::count(), 6),
            'filieres' => max(Filiere::count(), 1),
        ];

        // Fetch all 6 filieres
        $filieres = Filiere::whereIn('code', ['GI', 'SE', 'BUS', 'AR', 'DA', 'GC'])
            ->with('modules')
            ->get();

        return view('landing.index', compact('stats', 'filieres'));
    }

    public function contact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('contact_success', true);
    }
}
