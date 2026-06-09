<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Professor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->get('role', 'student');
        
        // Allowed roles in our user management UI: student, professor, staff, admin
        $users = User::where('role', $role)
            ->with($role === 'student' ? 'student.group' : 'professor')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users', 'role'));
    }

    public function create()
    {
        $groups = Group::with('filiere')->get();
        return view('admin.users.create', compact('groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
            'role' => ['required', 'in:student,professor,staff,admin'],
            'phone' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'group_id' => ['required_if:role,student', 'nullable', 'exists:groups,id'],
            'cne' => ['required_if:role,student', 'nullable', 'string', 'unique:students,cne'],
            'birth_date' => ['nullable', 'date'],
            'speciality' => ['nullable', 'string'],
            'grade' => ['nullable', 'string'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profile_photos', 'public');
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'photo' => $photoPath,
            'email_verified_at' => now(),
        ]);

        if ($data['role'] === 'student') {
            Student::create([
                'user_id' => $user->id,
                'group_id' => $data['group_id'],
                'cne' => $data['cne'],
                'birth_date' => $data['birth_date'] ?? null,
            ]);
        } elseif ($data['role'] === 'professor') {
            Professor::create([
                'user_id' => $user->id,
                'speciality' => $data['speciality'] ?? null,
                'grade' => $data['grade'] ?? null,
            ]);
        }

        return redirect()->route('admin.users.index', ['role' => $data['role']])
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(User $user)
    {
        $user->load(['student.group.filiere', 'professor']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $groups = Group::with('filiere')->get();
        $user->load(['student', 'professor']);
        return view('admin.users.edit', compact('user', 'groups'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'min:8'],
            'role' => ['required', 'in:student,professor,staff,admin'],
            'phone' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'group_id' => ['required_if:role,student', 'nullable', 'exists:groups,id'],
            'cne' => ['required_if:role,student', 'nullable', 'string', 'unique:students,cne,' . ($user->student?->id ?? 'NULL')],
            'birth_date' => ['nullable', 'date'],
            'speciality' => ['nullable', 'string'],
            'grade' => ['nullable', 'string'],
        ]);

        $photoPath = $user->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('profile_photos', 'public');
        }

        $userUpdate = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'photo' => $photoPath,
        ];

        if ($request->filled('password')) {
            $userUpdate['password'] = Hash::make($data['password']);
        }

        $user->update($userUpdate);

        if ($data['role'] === 'student') {
            Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'group_id' => $data['group_id'],
                    'cne' => $data['cne'],
                    'birth_date' => $data['birth_date'] ?? null,
                ]
            );
            // Delete professor profile if changing role
            $user->professor()?->delete();
        } elseif ($data['role'] === 'professor') {
            Professor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'speciality' => $data['speciality'] ?? null,
                    'grade' => $data['grade'] ?? null,
                ]
            );
            // Delete student profile if changing role
            $user->student()?->delete();
        } else {
            // Delete profiles if changing to admin/staff
            $user->student()?->delete();
            $user->professor()?->delete();
        }

        return redirect()->route('admin.users.index', ['role' => $data['role']])
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Impossible de supprimer votre propre compte.');
        }

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}
