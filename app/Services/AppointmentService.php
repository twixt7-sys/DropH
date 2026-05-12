<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Repositories\AppointmentRepository;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AppointmentService
{
    public function __construct(
        protected AppointmentRepository $appointments,
        protected NotificationService $notifications,
    ) {}

    public function book(Patient $patient, int $doctorId, int $scheduleId, ?string $notes = null): Appointment
    {
        return DB::transaction(function () use ($patient, $doctorId, $scheduleId, $notes): Appointment {
            $schedule = DoctorSchedule::query()
                ->whereKey($scheduleId)
                ->where('doctor_id', $doctorId)
                ->lockForUpdate()
                ->firstOrFail();

            $booked = $this->appointments->countBookedForSchedule($schedule->id);
            if ($booked >= $schedule->max_patients) {
                throw new InvalidArgumentException('This time slot is fully booked.');
            }

            $patient->syncSeniorFromBirthdate();
            if ($patient->isDirty('is_senior')) {
                $patient->save();
            }

            $priority = $patient->is_senior ? 1 : 0;

            $appointment = Appointment::query()->create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctorId,
                'schedule_id' => $schedule->id,
                'appointment_date' => $schedule->available_date,
                'status' => AppointmentStatus::Pending->value,
                'priority_level' => $priority,
                'notes' => $notes,
            ]);

            $this->notifications->notify(
                $patient->user,
                'appointment_booked',
                'Your appointment was requested. We will confirm it shortly.'
            );

            return $appointment->load(['doctor', 'schedule']);
        });
    }

    public function reschedule(Appointment $appointment, int $scheduleId): Appointment
    {
        return DB::transaction(function () use ($appointment, $scheduleId): Appointment {
            $schedule = DoctorSchedule::query()
                ->whereKey($scheduleId)
                ->where('doctor_id', $appointment->doctor_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $schedule->id !== (int) $appointment->schedule_id) {
                $booked = $this->appointments->countBookedForSchedule($schedule->id);
                if ($booked >= $schedule->max_patients) {
                    throw new InvalidArgumentException('This time slot is fully booked.');
                }
            }

            $appointment->update([
                'schedule_id' => $schedule->id,
                'appointment_date' => $schedule->available_date,
            ]);

            $appointment->load('patient.user');

            $this->notifications->notify(
                $appointment->patient->user,
                'appointment_rescheduled',
                'Your appointment was rescheduled to '.$schedule->available_date->toDateString().'.'
            );

            return $appointment->fresh(['doctor', 'schedule']);
        });
    }

    public function cancel(Appointment $appointment): void
    {
        $appointment->update(['status' => AppointmentStatus::Cancelled->value]);
        $this->notifications->notify(
            $appointment->patient->user,
            'appointment_cancelled',
            'Your appointment was cancelled.'
        );
    }
}
