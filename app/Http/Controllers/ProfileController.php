<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load(['student.group.filiere', 'professor']);

        return view('profile.show', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        if (! Hash::check($data['current_password'], Auth::user()->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect.');
        }

        Auth::user()->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', 'Mot de passe mis à jour.');
    }

    public function enable2fa(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        // Code verification simulation. We will accept '123456' as standard code.
        if ($request->code !== '123456') {
            return back()->with('error', 'Le code de vérification TOTP est incorrect.');
        }

        $user = Auth::user();
        $user->update([
            'two_factor_secret' => '123456',
        ]);

        return back()->with('success', 'Authentification Double Facteur activée avec succès.');
    }

    public function disable2fa(Request $request)
    {
        $user = Auth::user();
        $user->update([
            'two_factor_secret' => null,
        ]);

        return back()->with('success', 'Authentification Double Facteur désactivée.');
    }

    public function registerBiometric(Request $request)
    {
        $user = Auth::user();
        $user->update([
            'face_id' => 'mock-biometric-key-' . $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Clé biométrique enregistrée avec succès.',
        ]);
    }

    public function deleteBiometric(Request $request)
    {
        $user = Auth::user();
        $user->update([
            'face_id' => null,
        ]);

        return back()->with('success', 'Empreinte biométrique supprimée.');
    }
}
