<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\IdCardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class IdCardController extends Controller
{
    public function __construct(private IdCardService $idCardService) {}

    /**
     * Scan via token court (/c/{short}) — URL courte dans le QR code.
     */
    public function scanShort(string $short)
    {
        $user = User::where('id_card_short', $short)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'QR Code invalide ou expiré.');
        }

        return $this->loginWithCard($user);
    }

    /**
     * Scan via token complet (/id-card/scan/{token}).
     */
    public function scan(string $token)
    {
        $user = User::where('id_card_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'QR Code invalide. Veuillez vous connecter normalement.');
        }

        return $this->loginWithCard($user);
    }

    /**
     * Logique commune de connexion par carte.
     */
    private function loginWithCard(User $user)
    {
        if (!$user->is_active) {
            return redirect()->route('login')
                ->with('error', 'Ce compte est désactivé.');
        }

        if (isset($user->id_card_active) && !$user->id_card_active) {
            return redirect()->route('login')
                ->with('error', 'Cette carte a été désactivée par l\'administration.');
        }

        // Si déjà connecté avec le même compte
        if (auth()->check() && auth()->id() === $user->id) {
            return redirect($user->dashboardRoute());
        }

        // Si connecté avec un autre compte
        if (auth()->check() && auth()->id() !== $user->id) {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
        }

        // Forcer la création de session avant le login (important sur mobile)
        request()->session()->put('id_card_login', true);

        Auth::login($user);
        request()->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', '✅ Connexion par carte — ' . $user->name);
    }

    /**
     * Download the ID card PDF for the authenticated user.
     */
    public function download(Request $request)
    {
        $user = Auth::user()->load(['student.group', 'professor']);
        $filename = 'carte_' . Str::slug($user->name) . '_upf.pdf';
        return $this->idCardService->makePdf($user)->download($filename);
    }

    /**
     * Regenerate a card (admin or self).
     */
    public function regenerate(User $user)
    {
        if (!Auth::user()->isAdmin() && Auth::id() !== $user->id) {
            abort(403);
        }
        $user->load(['student.group', 'professor']);
        $this->idCardService->generate($user);
        return back()->with('success', 'Carte régénérée avec succès.');
    }
}
