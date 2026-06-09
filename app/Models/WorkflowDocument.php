<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class WorkflowDocument extends Model
{
    protected $fillable = [
        'created_by', 'type', 'title', 'description', 'payload',
        'status', 'reference', 'pdf_path', 'qr_path',
        'verification_hash', 'submitted_at', 'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'submitted_at' => 'datetime',
            'closed_at'    => 'datetime',
        ];
    }

    // ── Types disponibles ───────────────────────────────────────────
    public const TYPES = [
        'grade_validation'  => ['label' => 'Validation des notes',              'icon' => 'bi-patch-check-fill',    'color' => 'primary'],
        'pv_exam'           => ['label' => 'Validation du PV d\'examen',        'icon' => 'bi-file-earmark-check',  'color' => 'info'],
        'soutenance'        => ['label' => 'Validation de soutenance',          'icon' => 'bi-mortarboard-fill',    'color' => 'success'],
        'conge'             => ['label' => 'Demande de congé',                  'icon' => 'bi-calendar-x-fill',     'color' => 'warning'],
        'ordre_mission'     => ['label' => 'Ordre de mission',                  'icon' => 'bi-geo-alt-fill',        'color' => 'secondary'],
        'financement'       => ['label' => 'Demande de financement',            'icon' => 'bi-cash-coin',           'color' => 'danger'],
        'research_project'  => ['label' => 'Validation de projet de recherche', 'icon' => 'bi-journal-richtext',    'color' => 'dark'],
    ];

    // ── Statuts ─────────────────────────────────────────────────────
    public const STATUSES = [
        'draft'      => ['label' => 'Brouillon',       'badge' => 'secondary'],
        'pending'    => ['label' => 'En attente',       'badge' => 'warning'],
        'in_review'  => ['label' => 'En examen',        'badge' => 'info'],
        'approved'   => ['label' => 'Approuvé',         'badge' => 'success'],
        'rejected'   => ['label' => 'Rejeté',           'badge' => 'danger'],
        'archived'   => ['label' => 'Archivé',          'badge' => 'dark'],
    ];

    // ── Circuit de validation par type ──────────────────────────────
    public const CIRCUITS = [
        'grade_validation' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Soumission par le professeur'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Validation par l\'administration'],
        ],
        'pv_exam' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Rédaction du PV'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Visa de l\'administration'],
        ],
        'soutenance' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Proposition de soutenance'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Validation par la direction'],
        ],
        'conge' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Demande du professeur'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Approbation administrative'],
        ],
        'ordre_mission' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Demande de mission'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Validation et signature'],
        ],
        'financement' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Soumission du dossier'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Examen par la direction'],
        ],
        'research_project' => [
            ['order' => 1, 'role' => 'professor', 'label' => 'Dépôt du projet'],
            ['order' => 2, 'role' => 'admin',     'label' => 'Validation institutionnelle'],
        ],
    ];

    // ── Génération de la référence unique ───────────────────────────
    public static function generateReference(string $type): string
    {
        $prefix = strtoupper(substr($type, 0, 3));
        $year   = date('Y');
        $last   = self::where('type', $type)->count() + 1;
        return "WF-{$prefix}-{$year}-" . str_pad((string)$last, 4, '0', STR_PAD_LEFT);
    }

    // ── Relations ───────────────────────────────────────────────────
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(WorkflowStep::class)->orderBy('step_order');
    }

    public function latestStep(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(WorkflowStep::class)->latestOfMany('step_order');
    }

    // ── Helpers ─────────────────────────────────────────────────────
    public function getTypeInfoAttribute(): array
    {
        return self::TYPES[$this->type] ?? ['label' => $this->type, 'icon' => 'bi-file', 'color' => 'secondary'];
    }

    public function getStatusInfoAttribute(): array
    {
        return self::STATUSES[$this->status] ?? ['label' => $this->status, 'badge' => 'secondary'];
    }

    public function getCircuitAttribute(): array
    {
        return self::CIRCUITS[$this->type] ?? [];
    }

    public function getCurrentStepAttribute(): int
    {
        return $this->steps()->count();
    }

    public function getTotalStepsAttribute(): int
    {
        return count($this->circuit);
    }

    public function getProgressPercentAttribute(): int
    {
        $total = $this->total_steps;
        return $total > 0 ? (int) round(($this->current_step / $total) * 100) : 0;
    }

    public function canBeActedOn(User $user): bool
    {
        if ($this->status === 'approved' || $this->status === 'rejected' || $this->status === 'archived') {
            return false;
        }
        if ($this->status === 'draft' && $user->id === $this->created_by) {
            return true;
        }
        // Admin can validate any pending
        if ($this->status === 'pending' && $user->isAdmin()) {
            return true;
        }
        return false;
    }
}
