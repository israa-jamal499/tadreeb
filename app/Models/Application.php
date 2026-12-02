<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    protected $fillable = ['opportunity_id', 'student_id', 'note', 'status'];

    public const STATUSES = ['pending' => 'قيد المراجعة', 'accepted' => 'مقبول', 'rejected' => 'مرفوض', 'withdrawn' => 'منسحب'];

    public function opportunity(): BelongsTo { return $this->belongsTo(Opportunity::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function training(): HasOne { return $this->hasOne(Training::class); }
}
