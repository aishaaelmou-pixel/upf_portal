<?php

namespace App\Services;

use App\Models\AdminRequest;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfDocumentService
{
    public function generateForRequest(AdminRequest $request): string
    {
        $user = $request->user;
        $user->load(['student.group', 'student.grades.module', 'professor']);
        $payload = $request->payload ?? [];

        $view = match ($request->type) {
            'attestation_scolarite' => 'pdf.attestation-scolarite',
            'releve_notes' => 'pdf.releve-notes',
            'certificat_inscription' => 'pdf.certificat-inscription',
            'attestation_travail' => 'pdf.attestation-travail',
            'ordre_mission' => 'pdf.ordre-mission',
            default => 'pdf.generic',
        };

        $data = array_merge([
            'user' => $user,
            'request' => $request,
            'date' => now()->format('d/m/Y'),
        ], $payload);

        $pdf = Pdf::loadView($view, $data)->setPaper('a4');

        $filename = 'documents/request_'.$request->id.'_'.time().'.pdf';
        $path = storage_path('app/public/'.$filename);
        $dir = dirname($path);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $pdf->save($path);

        return 'public/'.$filename;
    }
}
