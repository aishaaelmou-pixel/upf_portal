<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index()
    {
        $user           = Auth::user();
        $currentStudent = $user->student()->with('group')->first();
        $groupId        = $currentStudent->group_id;

        // All students in the same group with their grades
        $students = Student::where('group_id', $groupId)
            ->with(['grades', 'user'])
            ->get();

        // Compute average and build ranking list
        $sorted = $students->map(function ($student) use ($currentStudent) {
            $avg = $student->grades
                ->whereNotNull('final_grade')
                ->avg('final_grade');

            return [
                'id'                  => $student->id,
                'name'                => $student->user->name,
                'average'             => $avg !== null ? round($avg, 2) : null,
                'is_current_student'  => $student->id === $currentStudent->id,
            ];
        })
        ->sortByDesc(fn ($s) => $s['average'] ?? -1)
        ->values()
        ->toArray();

        // Add rank position
        $ranking = [];
        foreach ($sorted as $index => $item) {
            $item['rank'] = $index + 1;
            $ranking[] = $item;
        }

        return view('student.ranking', [
            'ranking'   => $ranking,
            'groupName' => $currentStudent->group->name ?? 'Groupe',
        ]);
    }
}
