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

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class);
    }

    public function learner(): HasOne
    {
        return $this->hasOne(Learner::class);
    }

    public function registrationApplications(): HasMany
    {
        return $this->hasMany(RegistrationApplication::class);
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'super_user' => 'super.dashboard',
            'administrator' => 'admin.dashboard',
            'teacher_owner' => 'teacher.dashboard',
            'parent' => 'parent.dashboard',
            'learner' => 'learner.dashboard',
            default => 'home',
        };
    }
}