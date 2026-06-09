<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = ['student_id', 'module_id', 'cc1', 'cc2', 'exam', 'final_grade', 'is_validated'];

    protected function casts(): array
    {
        return [
            'cc1' => 'decimal:2',
            'cc2' => 'decimal:2',
            'exam' => 'decimal:2',
            'final_grade' => 'decimal:2',
            'is_validated' => 'boolean',
        ];
    }

    public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(GradeHistory::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
