<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assignment extends Model
{
    protected $fillable = [
        'professor_id',
        'title',
        'description',
        'due_date',
    ];

    protected $dates = ['due_date'];

    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }
}
