<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    protected $fillable = ['company_id', 'title', 'description', 'major', 'seats', 'hours_required', 'start_date', 'deadline', 'is_open'];

    protected $casts = ['start_date' => 'date', 'deadline' => 'date', 'is_open' => 'boolean'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function applications(): HasMany { return $this->hasMany(Application::class); }

    public function acceptedCount(): int { return $this->applications()->where('status', 'accepted')->count(); }

    public function isAvailable(): bool
    {
        return $this->is_open && $this->deadline->endOfDay()->isFuture() && $this->acceptedCount() < $this->seats;
    }
}
