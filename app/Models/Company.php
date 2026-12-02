<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = ['user_id', 'name', 'field', 'city', 'description', 'contact_person', 'status'];

    public const STATUSES = ['pending' => 'بانتظار الاعتماد', 'approved' => 'معتمدة', 'rejected' => 'مرفوضة'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function opportunities(): HasMany { return $this->hasMany(Opportunity::class); }
    public function trainings(): HasMany { return $this->hasMany(Training::class); }
}
