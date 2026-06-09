<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialiser le mot de passe — UPF Portal</title>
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
            <h2>Réinitialisation</h2>
            <p class="text-muted mb-4">Choisissez votre nouveau mot de passe</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Adresse email</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                               value="{{ $email ?? old('email') }}" required autofocus readonly>
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nouveau mot de passe</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password" class="form-control form-control-lg pe-5" required minlength="8" placeholder="••••••••">
                        <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted"
                                data-toggle-password="#password" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                    <div class="input-group-icon position-relative">
                        <i class="bi bi-lock-check"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg pe-5" required minlength="8" placeholder="••••••••">
                        <button type="button" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted"
                                data-toggle-password="#password_confirmation" tabindex="-1">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-upf w-100 btn-lg py-3 mb-3">
                    <i class="bi bi-arrow-repeat me-2"></i>Réinitialiser le mot de passe
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-toggle-password]').forEach(toggleBtn => {
            toggleBtn.addEventListener('click', function() {
                const target = document.querySelector(this.getAttribute('data-toggle-password'));
                const icon = this.querySelector('i');
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    target.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });
    });
</script>
</body>
</html>
