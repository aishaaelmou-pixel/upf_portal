<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeHistory extends Model
{
    protected $fillable = [
        'grade_id', 'user_id',
        'old_cc1', 'old_cc2', 'old_exam',
        'new_cc1', 'new_cc2', 'new_exam'
    ];

    protected $casts = [
        'old_cc1' => 'decimal:2',
        'old_cc2' => 'decimal:2',
        'old_exam' => 'decimal:2',
        'new_cc1' => 'decimal:2',
        'new_cc2' => 'decimal:2',
        'new_exam' => 'decimal:2',
    ];

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
