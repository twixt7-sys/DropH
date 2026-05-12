<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        if (in_array($user->role, [UserRole::Admin->value, UserRole::Staff->value], true)) {
            return true;
        }

        if ($user->role === UserRole::Doctor->value) {
            $doctorId = $user->doctorProfile?->id;

            return $doctorId && (int) $appointment->doctor_id === (int) $doctorId;
        }

        if ($user->role === UserRole::Patient->value) {
            return (int) $appointment->patient_id === (int) $user->patient?->id;
        }

        return false;
    }

    public function manageAsPatient(User $user, Appointment $appointment): bool
    {
        return $user->role === UserRole::Patient->value
            && $user->patient
            && (int) $appointment->patient_id === (int) $user->patient->id;
    }
}
