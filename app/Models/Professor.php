<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professor extends Model
{
    protected $fillable = ['user_id', 'speciality', 'grade'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'module_professor');
    }

    public function primaryFiliereCode(): string
    {
        $email = strtolower($this->user?->email ?? '');
        $profile = mb_strtolower(($this->speciality ?? '') . ' ' . ($this->user?->name ?? ''), 'UTF-8');
        $profile = strtr($profile, [
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a',
            'ç' => 'c',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
            'î' => 'i', 'ï' => 'i',
            'ô' => 'o', 'ö' => 'o',
            'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        ]);

        if ($email === 'mkzadri@upf.ma') {
            return 'GI';
        }

        $keywords = [
            'GI' => ['informatique', 'base', 'donnee', 'web', 'ia', 'machine', 'math', 'logiciel', 'data', 'cloud', 'devops', 'reseau', 'securite'],
            'SE' => ['embarque', 'micro', 'electronique', 'iot', 'arduino', 'robot', 'capteur', 'automobile', 'fpga'],
            'BUS' => ['gestion', 'projet', 'economie', 'finance', 'marketing', 'business', 'comptabilite', 'management'],
            'AR' => ['architecture', 'urbain', 'design', 'bim'],
            'DA' => ['anatomie', 'dentaire', 'dentisterie', 'physiologie', 'clinique', 'medical', 'chirurgie'],
            'GC' => ['civil', 'rdm', 'structure', 'beton', 'chantier', 'construction', 'topographie', 'hydraulique'],
        ];

        foreach ($keywords as $code => $words) {
            foreach ($words as $word) {
                if (mb_strpos($profile, $word) !== false) {
                    return $code;
                }
            }
        }

        return 'GI';
    }

    public function teachingModules(): BelongsToMany
    {
        $code = $this->primaryFiliereCode();

        return $this->modules()
            ->whereHas('filiere', fn (Builder $query) => $query->where('code', $code))
            ->orderBy('year')
            ->orderBy('semester')
            ->orderBy('name');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(RoomReservation::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id', 'user_id');
    }

    public function lessonLogs(): HasMany
    {
        return $this->hasMany(LessonLog::class);
    }
}
