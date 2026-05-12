<?php

namespace App\Models;

use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'birthdate',
    'gender',
    'address',
    'is_senior',
    'emergency_contact',
])]
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'birthdate' => 'date',
            'is_senior' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public static function seniorAgeThreshold(): int
    {
        return 60;
    }

    public function syncSeniorFromBirthdate(): void
    {
        if (! $this->birthdate) {
            return;
        }

        $age = $this->birthdate->age;
        if ($age >= self::seniorAgeThreshold()) {
            $this->is_senior = true;
        }
    }
}
