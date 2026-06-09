<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de l'email — UPF Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Masquer l'interface Google Translate pour une intégration invisible premium */
        .goog-te-banner-frame,
        .goog-te-banner,
        .skiptranslate,
        #goog-gt-tt,
        .goog-te-balloon-frame {
            display: none !important;
        }
        body {
            top: 0px !important;
        }
        .goog-text-highlight {
            background-color: transparent !important;
            box-shadow: none !important;
        }
    </style>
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
        <div class="auth-form-inner text-center">
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center bg-light text-primary rounded-circle" style="width:80px;height:80px;">
                    <i class="bi bi-envelope-open" style="font-size: 2.5rem;"></i>
                </div>
            </div>
            <h2>Vérifiez votre adresse email</h2>
            <p class="text-muted mb-4">
                Un lien de vérification a été envoyé à l'adresse email fournie lors de l'inscription.
                Veuillez cliquer sur ce lien pour activer votre compte.
            </p>

            @if (session('resent'))
                <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius:12px;">
                    <i class="bi bi-check-circle-fill me-2"></i>Un nouveau lien de vérification a été envoyé.
                </div>
            @endif

            <div class="mb-4 bg-light p-3" style="border-radius:12px; text-align: left;">
                <p class="small text-muted mb-1"><i class="bi bi-info-circle me-1"></i> <strong>Simulation Démo :</strong></p>
                <p class="small text-muted mb-0">Comme nous sommes en environnement de développement, le mail n'est pas envoyé par SMTP mais stocké dans les logs. Vous pouvez valider directement votre adresse ci-dessous.</p>
                <a href="{{ route('verification.verify', ['id' => auth()->id(), 'hash' => sha1(auth()->user()->getEmailForVerification())]) }}" class="btn btn-sm btn-success mt-2 w-100">
                    <i class="bi bi-patch-check"></i> Simuler le clic sur le lien de vérification
                </a>
            </div>

            <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
                @csrf
                <button type="submit" class="btn btn-upf w-100 btn-lg py-3">
                    <i class="bi bi-envelope-arrow-up me-2"></i>Renvoyer le mail
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary w-100 py-3">
                    <i class="bi bi-box-arrow-right me-2"></i>Se déconnecter
                </button>
            </form>
        </div>
    </div>
</div>
<script>
    window.UPF_LOCALE = @json(app()->getLocale());

    // Intégration invisible automatique Google Translate
    (function() {
        const locale = window.UPF_LOCALE || 'fr';
        
        function setGTinterfaceCookie(lang) {
            const domain = window.location.hostname;
            document.cookie = "googtrans=/fr/" + lang + "; path=/";
            document.cookie = "googtrans=/fr/" + lang + "; path=/; domain=" + domain;
            const parts = domain.split('.');
            if (parts.length > 2) {
                const rootDomain = parts.slice(-2).join('.');
                document.cookie = "googtrans=/fr/" + lang + "; path=/; domain=." + rootDomain;
            }
        }
        
        if (locale !== 'fr') {
            setGTinterfaceCookie(locale);
            
            // Crée le div de traduction s'il n'existe pas
            document.addEventListener('DOMContentLoaded', function() {
                if (!document.getElementById('google_translate_element')) {
                    const gtDiv = document.createElement('div');
                    gtDiv.id = 'google_translate_element';
                    gtDiv.style.display = 'none';
                    document.body.appendChild(gtDiv);
                }
            });
            
            window.googleTranslateElementInit = function() {
                new google.translate.TranslateElement({
                    pageLanguage: 'fr',
                    includedLanguages: 'fr,en,ar',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                    autoDisplay: false
                }, 'google_translate_element');
            };
            
            const script = document.createElement('script');
            script.type = 'text/javascript';
            script.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
            script.async = true;
            document.head.appendChild(script);
        } else {
            // Nettoyage des cookies de traduction
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=" + window.location.hostname;
            const parts = window.location.hostname.split('.');
            if (parts.length > 2) {
                const rootDomain = parts.slice(-2).join('.');
                document.cookie = "googtrans=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; domain=." + rootDomain;
            }
        }
    })();
</script>
</body>
</html>
