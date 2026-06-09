<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\IdCardService;
use Illuminate\Http\Request;

class IdCardAdminController extends Controller
{
    public function __construct(private IdCardService $idCardService) {}

    public function index(Request $request)
    {
        $role   = $request->get('role', 'all');
        $search = $request->get('q', '');

        $query = User::with(['student.group', 'professor'])
            ->orderBy('role')
            ->orderBy('name');

        if ($role !== 'all') {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(20);

        $stats = [
            'total'         => User::count(),
            'with_card'     => User::whereNotNull('id_card_token')->count(),
            'without_card'  => User::whereNull('id_card_token')->count(),
            'students'      => User::where('role', 'student')->count(),
            'professors'    => User::where('role', 'professor')->count(),
            'admins'        => User::where('role', 'admin')->count(),
        ];

        return view('admin.id-cards.index', compact('users', 'stats', 'role', 'search'));
    }

    public function download(User $user)
    {
        $user->load(['student.group', 'professor']);
        $filename = 'carte_' . \Illuminate\Support\Str::slug($user->name) . '_upf.pdf';

        return $this->idCardService->makePdf($user)->download($filename);
/*
            return back()->with('error', 'Impossible de générer la carte pour ' . $user->name);
*/
    }

    public function regenerate(User $user)
    {
        $user->load(['student.group', 'professor']);
        $this->idCardService->generate($user);
        return back()->with('success', "Carte de {$user->name} régénérée avec succès.");
    }

    public function regenerateAll()
    {
        $users = User::with(['student.group', 'professor'])->get();
        $ok = 0;
        foreach ($users as $user) {
            try {
                $this->idCardService->generate($user);
                $ok++;
            } catch (\Throwable) {}
        }
        return back()->with('success', "{$ok} cartes régénérées avec succès.");
    }

    public function deactivate(User $user)
    {
        $user->update(['id_card_active' => false]);
        return back()->with('success', "Carte de {$user->name} désactivée.");
    }

    public function activate(User $user)
    {
        $user->update(['id_card_active' => true]);
        return back()->with('success', "Carte de {$user->name} réactivée.");
    }
}
