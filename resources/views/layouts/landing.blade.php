<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UPF Portal - {{ __('landing.hero_subtitle') }}">
    <title>{{ __('landing.meta_title') }}</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('upf-theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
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
<body class="landing-body">
@yield('content')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
@stack('scripts')
</body>
</html>
