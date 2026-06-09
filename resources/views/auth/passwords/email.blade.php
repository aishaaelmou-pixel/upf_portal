<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — UPF Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-brand-panel">
        <img src="{{ asset('images/upf-logo.svg') }}" alt="UPF University" class="mb-4" style="max-height:110px;width:auto;background:#fff;border-radius:12px;padding:10px 14px;">
        <div class="brand-logo">UPF <span>Portal</span></div>
        <p class="mb-0 opacity-75">Plateforme de gestion pédagogique et administrative</p>
        <p class="small opacity-50">TW2 — Projet de Fin de Module 2025/2026</p>
        <ul class="features mt-4">
            <li><i class="bi bi-journal-check"></i> Notes, absences & emploi du temps</li>
            <li><i class="bi bi-mortarboard"></i> Espace cours type Classroom</li>
            <li><i class="bi bi-building"></i> Réservation de salles</li>
            <li><i class="bi bi-file-earmark-pdf"></i> Demandes administratives & PDF</li>
            <li><i class="bi bi-shield-lock"></i> Sécurisé par rôles & API REST</li>
        </ul>
    </div>

    <div class="auth-form-panel">
        <div class="auth-form-inner">
            <h2>Mot de passe oublié ?</h2>
            <p class="text-muted mb-4">Saisissez votre email pour recevoir un lien de réinitialisation</p>

            @if (session('status'))
                <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius:12px;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">Adresse email</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" required autofocus placeholder="nom@upf.ma">
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-upf w-100 btn-lg py-3 mb-3">
                    <i class="bi bi-send me-2"></i>Envoyer le lien
                </button>
            </form>

            <p class="text-center mb-0">
                <a href="{{ route('login') }}" class="text-decoration-none fw-bold text-upf-link"><i class="bi bi-arrow-left"></i> Retour à la connexion</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
