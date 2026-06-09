<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use Illuminate\Http\Request;

class AbsenceApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            $absences = Absence::where('student_id', $user->student->id)
                ->with('module')
                ->get();
        } else {
            $absences = Absence::with(['student.user', 'module'])->latest()->take(100)->get();
        }

        return response()->json(['data' => $absences]);
    }
}
