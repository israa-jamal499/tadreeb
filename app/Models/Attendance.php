<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = ['training_id', 'date', 'hours', 'tasks', 'status'];

    protected $casts = ['date' => 'date', 'hours' => 'float'];

    public const STATUSES = ['pending' => 'بانتظار التأكيد', 'approved' => 'مؤكد', 'rejected' => 'مرفوض'];

    public function training(): BelongsTo { return $this->belongsTo(Training::class); }
}
