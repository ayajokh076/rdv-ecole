<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'role_id',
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

    // Relation avec Role
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    // Relation avec Student
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    // Relation avec Professor
    public function professor(): HasOne
    {
        return $this->hasOne(Professor::class);
    }

    // Relation avec les notifications
    public function notificationsList(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Relation avec l'historique des actions
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}