<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['student' => 'طالب', 'company' => 'شركة', 'supervisor' => 'مشرف أكاديمي', 'admin' => 'منسق التدريب'];

    protected $fillable = ['name', 'email', 'password', 'role', 'university_id', 'major', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function company(): HasOne { return $this->hasOne(Company::class); }
    public function applications(): HasMany { return $this->hasMany(Application::class, 'student_id'); }
    public function trainings(): HasMany { return $this->hasMany(Training::class, 'student_id'); }
    public function supervised(): HasMany { return $this->hasMany(Training::class, 'supervisor_id'); }
    public function notices(): HasMany { return $this->hasMany(Notice::class); }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleName(): string { return self::ROLES[$this->role] ?? $this->role; }

    public function activeTraining(): ?Training
    {
        return $this->trainings()->latest()->first();
    }

    public function initials(): string
    {
        return mb_substr(trim($this->name), 0, 1);
    }
}
