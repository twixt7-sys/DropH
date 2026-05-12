<?php

namespace App\Console\Commands;

use App\Repositories\AppointmentRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';

    protected $description = 'Queue or log appointment reminders (SMS/email integration point)';

    public function handle(AppointmentRepository $appointments): int
    {
        $upcoming = $appointments->upcomingForReminders(48);

        foreach ($upcoming as $appointment) {
            Log::info('Appointment reminder', [
                'appointment_id' => $appointment->id,
                'patient_email' => $appointment->patient?->user?->email,
                'date' => $appointment->appointment_date?->toDateString(),
            ]);
        }

        $this->info('Processed '.$upcoming->count().' upcoming appointments (see logs).');

        return self::SUCCESS;
    }
}
