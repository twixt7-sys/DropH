<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'doctor_id',
    'available_date',
    'start_time',
    'end_time',
    'max_patients',
])]
class DoctorSchedule extends Model
{
    protected function casts(): array
    {
        return [
            'available_date' => 'date',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'schedule_id');
    }

    public function bookedCount(): int
    {
        return $this->appointments()
            ->whereNotIn('status', ['cancelled'])
            ->count();
    }
}
