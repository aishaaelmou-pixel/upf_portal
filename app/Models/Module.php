<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = ['filiere_id', 'name', 'code', 'year', 'semester', 'credits'];

    protected $appends = ['code', 'credits'];

    public function getCodeAttribute(): string
    {
        $filiereCode = $this->filiere ? $this->filiere->code : 'GEN';
        
        $mapping = [
            'Algorithmique 1' => 'ALGO1',
            'Programmation C' => 'PROG-C',
            'Mathématiques 1' => 'MATH1',
            'Architecture des ordinateurs' => 'ARCH1',
            'Anglais technique' => 'ANG-T',
            'Communication' => 'COMM',
            'Algorithmique 2' => 'ALGO2',
            'Structures de données' => 'STR-D',
            'Mathématiques 2' => 'MATH2',
            'Systèmes d\'exploitation' => 'SYS-EXP',
            'Base de données' => 'BBDD',
            'Python' => 'PYTH',
        ];

        $cleanName = trim($this->name);
        if (isset($mapping[$cleanName])) {
            return $filiereCode . '-' . $mapping[$cleanName];
        }

        // Default dynamic generation
        $words = explode(' ', preg_replace('/[^a-zA-Z0-9\s]/', '', $cleanName));
        $abbrev = '';
        foreach ($words as $w) {
            if (is_numeric($w)) {
                $abbrev .= $w;
            } else {
                $abbrev .= strtoupper(substr($w, 0, 1));
            }
        }
        return $filiereCode . '-' . (empty($abbrev) ? $this->id : substr($abbrev, 0, 6));
    }

    public function getCreditsAttribute(): int
    {
        return 5;
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'module_group');
    }

    public function professors(): BelongsToMany
    {
        return $this->belongsToMany(Professor::class, 'module_professor');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function absences(): HasMany
    {
        return $this->hasMany(Absence::class);
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }

    public function materials(): HasMany
    {
        return $this->hasMany(CourseMaterial::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function videoLessons(): HasMany
    {
        return $this->hasMany(VideoLesson::class);
    }

    public function liveStreams(): HasMany
    {
        return $this->hasMany(LiveStream::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}
