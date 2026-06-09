<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Semester extends Model
{
    protected $fillable = ['year_id', 'semester_number', 'name'];

    public function year(): BelongsTo
    {
        return $this->belongsTo(Year::class);
    }
}
