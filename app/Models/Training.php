<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Training extends Model
{
    protected $fillable = ['application_id', 'student_id', 'company_id', 'supervisor_id', 'hours_required', 'status',
        'company_score', 'company_comment', 'supervisor_score', 'supervisor_comment'];

    public function application(): BelongsTo { return $this->belongsTo(Application::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function supervisor(): BelongsTo { return $this->belongsTo(User::class, 'supervisor_id'); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class)->orderByDesc('date'); }
    public function reports(): HasMany { return $this->hasMany(Report::class)->orderBy('week'); }

    public function approvedHours(): float
    {
        return (float) $this->attendances()->where('status', 'approved')->sum('hours');
    }

    public function progress(): int
    {
        return (int) min(100, round($this->approvedHours() / max($this->hours_required, 1) * 100));
    }

    /** العلامة النهائية من 100: 40 تقييم الشركة + 60 المشرف الأكاديمي */
    public function finalGrade(): ?int
    {
        return ($this->company_score !== null && $this->supervisor_score !== null)
            ? $this->company_score + $this->supervisor_score : null;
    }
}
