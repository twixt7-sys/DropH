<?php

namespace App\Repositories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AppointmentRepository
{
    public function forPatient(int $patientId): Builder
    {
        return Appointment::query()
            ->where('patient_id', $patientId)
            ->with(['doctor', 'schedule'])
            ->orderByDesc('priority_level')
            ->orderByDesc('appointment_date');
    }

    public function forDoctor(int $doctorId): Builder
    {
        return Appointment::query()
            ->where('doctor_id', $doctorId)
            ->with(['patient.user', 'schedule'])
            ->orderByDesc('appointment_date');
    }

    public function adminList(?string $status = null): Builder
    {
        $q = Appointment::query()->with(['patient.user', 'doctor', 'schedule']);

        if ($status) {
            $q->where('status', $status);
        }

        return $q->orderByDesc('appointment_date');
    }

    public function countBookedForSchedule(int $scheduleId): int
    {
        return Appointment::query()
            ->where('schedule_id', $scheduleId)
            ->whereNotIn('status', ['cancelled'])
            ->count();
    }

    /**
     * @return Collection<int, Appointment>
     */
    public function upcomingForReminders(int $withinHours = 24): Collection
    {
        $from = now();
        $to = now()->addHours($withinHours);

        return Appointment::query()
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereBetween('appointment_date', [$from->toDateString(), $to->toDateString()])
            ->with(['patient.user'])
            ->get();
    }
}
