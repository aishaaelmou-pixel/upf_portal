<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LessonLog extends Model
{
    protected $fillable = [
        'professor_id', 'module_id', 'date', 'start_time', 'end_time', 'objective', 'session_type', 'ai_summary',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
