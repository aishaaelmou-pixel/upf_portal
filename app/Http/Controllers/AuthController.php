<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Professor;
use App\Models\Group;
use App\Models\Filiere;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // --- Login ---
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'        => ['required', 'email'],
            'password'     => ['required'],
        ]);

        // Attempt authentication with email & password only
        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']], $request->filled('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $user = Auth::user();

        // Enforce account approval check
        if (!$user->is_active) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => "Votre compte est en attente d'approbation par l'administration.",
            ]);
        }

        // 2FA check
        if (method_exists($user, 'hasTwoFactorEnabled') && $user->hasTwoFactorEnabled()) {
            session(['auth.2fa.id' => $user->id]);
            Auth::logout();
            return redirect()->route('login.2fa');
        }

        $request->session()->regenerate();
        return redirect()->intended($user->dashboardRoute());
    }

    // --- Logout ---
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // --- Register ---
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users'],
            'password'     => ['required', 'confirmed', 'min:8'],
            'role'         => ['required', 'in:student,professor'],
            'filiere_code' => ['nullable', 'string'],
            'level'        => ['nullable', 'integer'],
        ]);

        $user = User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => Hash::make($data['password']),
            'role'              => $data['role'],
            'email_verified_at' => null, // Enforce email verification
            'is_active'         => false,
        ]);

        if ($data['role'] === 'student') {
            $filiere = null;
            if (!empty($data['filiere_code'])) {
                $filiere = Filiere::where('code', $data['filiere_code'])->first();
            }
            if (!$filiere) {
                $filiere = Filiere::firstOrCreate(['code' => 'GI'], ['name' => 'Génie Informatique']);
            }
            
            $level = !empty($data['level']) ? $data['level'] : 1;
            
            $group = Group::where('filiere_id', $filiere->id)->where('level', $level)->first();
            if (!$group) {
                $group = Group::create(['name' => $filiere->code . '-' . $level, 'filiere_id' => $filiere->id, 'level' => $level]);
            }

            Student::create([
                'user_id'  => $user->id,
                'group_id' => $group->id,
                'cne'      => 'D130' . random_int(100000, 999999),
            ]);
        } else {
            // Professor
            $speciality = 'Informatique';
            if (!empty($data['filiere_code'])) {
                $filiere = Filiere::where('code', $data['filiere_code'])->first();
                if ($filiere) {
                    $speciality = $filiere->name;
                }
            }
            Professor::create([
                'user_id'    => $user->id,
                'speciality' => $speciality,
            ]);
        }

        // Notify all admins about the new pending registration
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title'   => 'Nouvelle inscription en attente',
                'message' => "L'utilisateur {$user->name} ({$user->email}) s'est inscrit en tant que " . ($user->role === 'student' ? 'étudiant' : 'professeur') . " et attend votre approbation.",
                'link'    => route('admin.approvals.index'),
            ]);
        }

        // Générer automatiquement la carte d'identification numérique
        try {
            $user->load(['student.group', 'professor']);
            app(\App\Services\IdCardService::class)->generate($user);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('ID card generation failed for user ' . $user->id . ': ' . $e->getMessage());
        }

        return redirect()->route('login')->with('success', 'Votre compte a été créé avec succès. L\'administration de l\'UPF doit maintenant vérifier votre identité académique et valider votre compte avant que vous ne puissiez vous connecter.');
    }

    // --- Forgot / Reset Password ---
    public function showForgotForm()
    {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $token = Str::random(60);
            // In a real application, send actual email. In this project we write to log.
            Log::info("Password reset link for {$user->email}: " . route('password.reset', ['token' => $token, 'email' => $user->email]));
            return back()->with('status', 'Un lien de réinitialisation a été consigné dans les logs.');
        }

        throw ValidationException::withMessages([
            'email' => 'Aucun utilisateur trouvé avec cette adresse email.',
        ]);
    }

    public function showResetForm(Request $request, $token)
    {
        return view('auth.passwords.reset', ['token' => $token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            throw ValidationException::withMessages(['email' => 'Utilisateur introuvable.']);
        }

        $user->forceFill([
            'password' => Hash::make($request->password),
            'remember_token' => Str::random(60),
        ])->save();

        return redirect()->route('login')->with('success', 'Votre mot de passe a été réinitialisé !');
    }

    // --- Email Verification ---
    public function showVerifyEmail()
    {
        return auth()->user()->hasVerifiedEmail() 
            ? redirect()->intended(auth()->user()->dashboardRoute())
            : view('auth.verify');
    }

    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403);
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        if (!Auth::check() || Auth::id() !== $user->id) {
            Auth::login($user);
        }

        return redirect()->intended($user->dashboardRoute())->with('success', 'Votre adresse email a été validée !');
    }

    public function resendVerificationEmail(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($request->user()->dashboardRoute());
        }

        Log::info("Resending verification link to " . $request->user()->email);

        return back()->with('resent', true);
    }

    // --- 2FA Verification Form & Logic ---
    public function show2faForm()
    {
        if (!session()->has('auth.2fa.id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor');
    }

    public function verify2fa(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $userId = session('auth.2fa.id');
        if (!$userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);

        // Accept simulated demo code '123456' OR actual DB field if matching
        if ($request->code === '123456' || ($user->two_factor_secret && $request->code === $user->two_factor_secret)) {
            Auth::login($user);
            session()->forget('auth.2fa.id');
            $request->session()->regenerate();

            return redirect()->intended($user->dashboardRoute());
        }

        throw ValidationException::withMessages([
            'code' => 'Le code saisi est incorrect.',
        ]);
    }

    // --- OAuth / SSO Google ---
    public function redirectToGoogle()
    {
        // Use prompt=select_account to show account chooser
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            $email = $googleUser->getEmail();
            $name = $googleUser->getName();
            $googleId = $googleUser->getId();

            if (!$email) {
                return redirect()->route('login')->with('error', 'Erreur SSO Google: Email non disponible');
            }

            $user = User::where('email', $email)->first();
            
            if (!$user) {
                // Create new user if doesn't exist
                $user = User::create([
                    'name'              => $name ?? explode('@', $email)[0],
                    'email'             => $email,
                    'password'          => Hash::make(Str::random(16)),
                    'role'              => 'student', // Default role for new OAuth users
                    'email_verified_at' => now(),
                    'google_id'         => $googleId,
                    'is_active'         => true,
                ]);

                // Create student profile
                $filiere = Filiere::first() ?? Filiere::create(['name' => 'Génie Informatique', 'code' => 'GI']);
                $group = Group::where('filiere_id', $filiere->id)->first() ?? Group::create(['name' => 'GI-1', 'filiere_id' => $filiere->id]);

                Student::create([
                    'user_id'  => $user->id,
                    'group_id' => $group->id,
                    'cne'      => 'D130' . random_int(100000, 999999),
                ]);
            } else {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->google_id = $googleId;
                    $user->save();
                }
                
                // Force verify email if signing in via SSO
                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                    $user->save();
                }
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended($user->dashboardRoute());
            
        } catch (\Exception $e) {
            Log::error('Google OAuth error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Erreur lors de l\'authentification Google. Veuillez réessayer.');
        }
    }

    public function redirectToMicrosoft()
    {
        // Si les credentials Microsoft Azure sont configurés → vrai OAuth
        if (env('MICROSOFT_CLIENT_ID') && env('MICROSOFT_CLIENT_ID') !== 'your-microsoft-client-id') {
            return Socialite::driver('azure')->redirect();
        }
        // Sinon → simulation démo
        return redirect()->route('auth.microsoft.simulate');
    }

    public function simulateMicrosoft()
    {
        $accounts = [
            ['name' => 'Amine Alami (Étudiant)', 'email' => 'etudiant1@upf.ma'],
            ['name' => 'Pr. Marwane Kzadri', 'email' => 'mkzadri@upf.ma'],
            ['name' => 'Direction Administration', 'email' => 'admin@upf.ma'],
        ];

        return view('auth.sso-simulate', [
            'provider'    => 'Microsoft',
            'accounts'    => $accounts,
            'callbackUrl' => route('auth.microsoft.callback'),
        ]);
    }

    public function handleMicrosoftCallback(Request $request)
    {
        // Same logic as Google
        $email = $request->get('email');
        $name = $request->get('name');
        $role = $request->get('role', 'student');

        if (!$email) {
            return redirect()->route('login')->with('error', 'Erreur SSO Microsoft');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::create([
                'name'              => $name ?? explode('@', $email)[0],
                'email'             => $email,
                'password'          => Hash::make(Str::random(16)),
                'role'              => $role,
                'email_verified_at' => now(),
                'microsoft_id'      => 'ms_' . Str::random(10),
                'is_active'         => true,
            ]);

            if ($role === 'student') {
                $filiere = Filiere::first() ?? Filiere::create(['name' => 'Génie Informatique', 'code' => 'GI']);
                $group = Group::where('filiere_id', $filiere->id)->first() ?? Group::create(['name' => 'GI-1', 'filiere_id' => $filiere->id]);

                Student::create([
                    'user_id'  => $user->id,
                    'group_id' => $group->id,
                    'cne'      => 'D130' . random_int(100000, 999999),
                ]);
            } else {
                Professor::create([
                    'user_id'    => $user->id,
                    'speciality' => 'Informatique',
                ]);
            }
        } else {
            if (!$user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }
        }

        Auth::login($user);

        // Génération automatique de la carte d'identification si absente
        if (!$user->id_card_token) {
            try {
                $user->load(['student.group', 'professor']);
                app(\App\Services\IdCardService::class)->generate($user);
            } catch (\Throwable) {}
        }

        return redirect()->intended($user->dashboardRoute());
    }

    // --- QR Login ---
    public function showQrLogin()
    {
        $accounts = [
            ['email' => 'admin@upf.ma',      'name' => 'Administration UPF',    'role' => 'admin',     'icon' => 'bi-shield-check'],
            ['email' => 'mkzadri@upf.ma',    'name' => 'Pr. Marwane Kzadri',   'role' => 'professor', 'icon' => 'bi-person-workspace'],
            ['email' => 'etudiant1@upf.ma',  'name' => 'Amine Alami',           'role' => 'student',   'icon' => 'bi-mortarboard'],
        ];
        return view('auth.qr-login', compact('accounts'));
    }

    public function qrLogin(Request $request)
    {
        $request->validate(['qr_token' => 'required']);

        $email = $request->get('selected_email');

        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            $user = User::where('role', 'student')->first();
        }

        if (!$user) {
            $user = User::first();
        }

        if ($user) {
            if (!$user->email_verified_at) {
                $user->update(['email_verified_at' => now()]);
            }
            if (!$user->is_active) {
                $user->update(['is_active' => true]);
            }
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended($user->dashboardRoute());
        }

        return redirect()->route('login')->with('error', 'Aucun compte démo disponible.');
    }

    // --- Biometric Login ---
    public function biometricLogin(Request $request)
    {
        $request->validate(['biometric_token' => 'required']);

        $email = $request->get('selected_email');

        if ($email) {
            $user = User::where('email', $email)->first();
        } else {
            $user = User::whereNotNull('face_id')->first()
                ?? User::where('role', 'student')->first();
        }

        if ($user) {
            if (!$user->email_verified_at) {
                $user->update(['email_verified_at' => now()]);
            }
            if (!$user->is_active) {
                $user->update(['is_active' => true]);
            }
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended($user->dashboardRoute());
        }

        return redirect()->route('login')->with('error', 'Aucun compte disponible.');
    }
}
