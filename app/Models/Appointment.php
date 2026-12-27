<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'student_id',
        'professor_id',
        'administrative_service_id',
        'room_id',
        'appointment_date',
        'start_time',
        'end_time',
        'subject',
        'description',
        'status',
        'professor_note',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(Professor::class);
    }

    public function administrativeService(): BelongsTo
    {
        return $this->belongsTo(AdministrativeService::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}