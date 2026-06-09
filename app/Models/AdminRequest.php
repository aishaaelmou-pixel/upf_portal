<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminRequest extends Model
{
    protected $fillable = [
        'user_id', 'type', 'payload', 'status',
        'rejection_reason', 'pdf_path', 'processed_at',
        'signature_path', 'signed_at', 'qr_code_path',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public static array $types = [
        'attestation_scolarite' => 'Attestation de scolarité',
        'releve_notes' => 'Relevé de notes',
        'certificat_inscription' => 'Certificat d\'inscription',
        'attestation_travail' => 'Attestation de travail',
        'ordre_mission' => 'Ordre de mission',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
