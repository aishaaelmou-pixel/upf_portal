<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    protected $fillable = ['module_id', 'professor_id', 'title', 'content'];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(Reaction::class, 'reactionable_id')->where('reactionable_type', Announcement::class);
    }
}
