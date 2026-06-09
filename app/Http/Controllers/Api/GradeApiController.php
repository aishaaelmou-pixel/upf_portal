<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GradeApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->isStudent()) {
            return response()->json(['message' => 'Réservé aux étudiants'], 403);
        }

        $grades = $user->student->grades()->with('module')->get();

        return response()->json(['data' => $grades]);
    }
}
