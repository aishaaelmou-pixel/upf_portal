<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Filiere;
use App\Models\Group;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        // Fetch all inactive users (both students and professors)
        $users = User::where('is_active', false)
            ->with(['student.group.filiere', 'professor'])
            ->latest()
            ->paginate(15);

        return view('admin.approvals.index', compact('users'));
    }

    public function approve(User $user)
    {
        $user->is_active = true;
        $user->email_verified_at = now(); // Automatically mark verified once admin approves
        $user->save();

        return back()->with('success', "Le compte de {$user->name} a été approuvé avec succès ! Il peut désormais se connecter.");
    }

    public function reject(User $user)
    {
        $name = $user->name;
        // Delete student or professor profile if exists, then delete user
        if ($user->student) {
            $user->student->delete();
        }
        if ($user->professor) {
            $user->professor->delete();
        }
        $user->delete();

        return back()->with('success', "L'inscription de {$name} a été rejetée et son compte temporaire a été supprimé.");
    }
}
