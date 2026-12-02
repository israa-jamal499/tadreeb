<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = ['training_id', 'week', 'content', 'file', 'feedback', 'grade'];

    public function training(): BelongsTo { return $this->belongsTo(Training::class); }
}
