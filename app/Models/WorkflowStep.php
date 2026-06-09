<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowStep extends Model
{
    protected $fillable = [
        'workflow_document_id', 'actor_id', 'step_order',
        'role', 'action', 'comment', 'signature_data', 'acted_at',
    ];

    protected function casts(): array
    {
        return [
            'acted_at' => 'datetime',
        ];
    }

    public const ACTIONS = [
        'submit'           => ['label' => 'Soumis',            'icon' => 'bi-send-fill',           'color' => 'info'],
        'approve'          => ['label' => 'Approuvé',          'icon' => 'bi-check-circle-fill',   'color' => 'success'],
        'reject'           => ['label' => 'Rejeté',            'icon' => 'bi-x-circle-fill',       'color' => 'danger'],
        'request_revision' => ['label' => 'Révision demandée', 'icon' => 'bi-arrow-return-left',   'color' => 'warning'],
        'sign'             => ['label' => 'Signé',             'icon' => 'bi-pen-fill',            'color' => 'primary'],
        'archive'          => ['label' => 'Archivé',           'icon' => 'bi-archive-fill',        'color' => 'dark'],
    ];

    public function getActionInfoAttribute(): array
    {
        return self::ACTIONS[$this->action] ?? ['label' => $this->action, 'icon' => 'bi-circle', 'color' => 'secondary'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(WorkflowDocument::class, 'workflow_document_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
