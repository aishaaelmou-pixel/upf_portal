<?php

namespace App\Services;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class IdCardService
{
    public function __construct(private QrCodeService $qrService) {}

    public function generate(User $user): string
    {
        // Token long (sécurité)
        if (!$user->id_card_token) {
            $user->id_card_token = hash('sha256', $user->id . $user->email . \Illuminate\Support\Str::random(32));
        }

        // Token court (6 chars) pour URL compacte dans le QR code
        if (!$user->id_card_short) {
            do {
                $short = strtoupper(\Illuminate\Support\Str::random(6));
            } while (User::where('id_card_short', $short)->exists());
            $user->id_card_short = $short;
        }

        $user->id_card_active = true;
        $user->save();

        // URL courte → QR code simple niveau 1 (facile à scanner)
        $scanUrl = route('id-card.scan-short', ['short' => $user->id_card_short]);

        // Générer QR code en data URI SVG (compatible DomPDF via <img>)
        try {
            $qrDataUri = $this->qrService->generateDataUri($scanUrl, 4);
        } catch (\Throwable $e) {
            $qrDataUri = '';
        }

        $roleLabel = match ($user->role) {
            'admin'     => 'ADMINISTRATEUR',
            'professor' => 'PROFESSEUR',
            default     => 'ÉTUDIANT',
        };

        $roleColor = match ($user->role) {
            'admin'     => '#7c3aed',
            'professor' => '#0f766e',
            default     => '#1d4ed8',
        };

        $roleBg = match ($user->role) {
            'admin'     => '#f5f3ff',
            'professor' => '#f0fdf4',
            default     => '#eff6ff',
        };

        $initials = collect(explode(' ', $user->name))
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->join('');

        $extraLabel = '';
        $extraValue = '';
        if ($user->student) {
            $extraLabel = 'CNE';
            $extraValue = $user->student->cne ?? '—';
        } elseif ($user->professor) {
            $extraLabel = 'Spécialité';
            $extraValue = $user->professor->speciality ?? '—';
        } else {
            $extraLabel = 'Fonction';
            $extraValue = 'Direction UPF';
        }

        $pdf = Pdf::loadView('pdf.id-card', compact(
            'user', 'roleLabel', 'roleColor', 'roleBg',
            'initials', 'qrDataUri', 'scanUrl',
            'extraLabel', 'extraValue'
        ))->setPaper([0, 0, 242.83, 153.07], 'landscape');

        $filename = 'id-cards/card_' . $user->id . '_' . time() . '.pdf';
        $dir = storage_path('app/public/id-cards');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $pdf->save(storage_path('app/public/' . $filename));

        $user->id_card_path = 'public/' . $filename;
        $user->save();

        return $user->id_card_path;
    }

    /**
     * Generate and return the PDF object without saving (for direct download).
     */
    public function makePdf(User $user): \Barryvdh\DomPDF\PDF
    {
        // Assure token court et long
        if (!$user->id_card_token) {
            $user->id_card_token = hash('sha256', $user->id . $user->email . Str::random(32));
        }
        if (!$user->id_card_short) {
            do {
                $short = strtoupper(Str::random(6));
            } while (User::where('id_card_short', $short)->exists());
            $user->id_card_short = $short;
        }
        $user->id_card_active = true;
        $user->save();

        // URL courte pour QR code compact
        $scanUrl = route('id-card.scan-short', ['short' => $user->id_card_short]);

        try {
            $qrDataUri = $this->qrService->generateDataUri($scanUrl, 4);
        } catch (\Throwable $e) {
            $qrDataUri = '';
        }

        $roleLabel = match ($user->role) {
            'admin'     => 'ADMINISTRATEUR',
            'professor' => 'PROFESSEUR',
            default     => 'ÉTUDIANT',
        };

        $roleColor = match ($user->role) {
            'admin'     => '#7c3aed',
            'professor' => '#0f766e',
            default     => '#1d4ed8',
        };

        $roleBg = match ($user->role) {
            'admin'     => '#f5f3ff',
            'professor' => '#f0fdf4',
            default     => '#eff6ff',
        };

        $initials = collect(explode(' ', $user->name))
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->join('');

        $extraLabel = '';
        $extraValue = '';
        if ($user->student) {
            $extraLabel = 'CNE';
            $extraValue = $user->student->cne ?? '—';
        } elseif ($user->professor) {
            $extraLabel = 'Spécialité';
            $extraValue = $user->professor->speciality ?? '—';
        } else {
            $extraLabel = 'Fonction';
            $extraValue = 'Direction UPF';
        }

        return Pdf::loadView('pdf.id-card', compact(
            'user', 'roleLabel', 'roleColor', 'roleBg',
            'initials', 'qrDataUri', 'scanUrl',
            'extraLabel', 'extraValue'
        ))->setPaper([0, 0, 242.83, 153.07], 'landscape');
    }
}
