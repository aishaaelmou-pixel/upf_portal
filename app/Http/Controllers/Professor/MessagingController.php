<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessagingController extends Controller
{
    public function index()
    {
        $professor = Auth::user()->professor;
        $messages = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(20);

        $students = User::where('role', 'student')
            ->whereHas('student.group.modules.professors', fn($q) => $q->where('professors.id', $professor->id))
            ->with('student.group')
            ->get();

        return view('professor.messaging.index', compact('messages', 'students'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'title'        => ['required', 'string', 'max:255'],
            'message'      => ['required', 'string', 'max:2000'],
        ]);

        Notification::create([
            'user_id' => $data['recipient_id'],
            'title'   => $data['title'],
            'message' => $data['message'],
            'link'    => null,
        ]);

        return back()->with('success', 'Message envoyé.');
    }

    public function broadcast(Request $request)
    {
        $professor = Auth::user()->professor;
        $data = $request->validate([
            'module_id' => ['required', 'exists:modules,id'],
            'title'     => ['required', 'string', 'max:255'],
            'message'   => ['required', 'string', 'max:2000'],
        ]);

        // Verify professor owns this module
        if (! $professor->teachingModules()->where('modules.id', $data['module_id'])->exists()) {
            abort(403);
        }

        $module = $professor->teachingModules()->with('groups.students.user')->find($data['module_id']);
        $students = $module->groups->flatMap(fn($g) => $g->students)->unique('id');

        foreach ($students as $student) {
            Notification::create([
                'user_id' => $student->user_id,
                'title'   => $data['title'],
                'message' => $data['message'],
                'link'    => null,
            ]);
        }

        return back()->with('success', 'Annonce envoyée à ' . $students->count() . ' étudiant(s).');
    }
}
