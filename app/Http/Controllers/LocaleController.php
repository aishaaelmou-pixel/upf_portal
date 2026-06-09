<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        if (! in_array($locale, SetLocale::LOCALES, true)) {
            $locale = 'fr';
        }

        session(['locale' => $locale]);

        // Définir le cookie googtrans pour Google Translate (format: /langue_source/langue_cible)
        if ($locale === 'fr') {
            cookie()->queue(cookie()->forget('googtrans'));
            cookie()->queue('googtrans', '/fr/fr', 1440, '/', null, false, false);
        } else {
            cookie()->queue('googtrans', "/fr/{$locale}", 1440, '/', null, false, false);
        }

        return back();
    }
}

