<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->create([
            'name' => 'Hospital Administrator',
            'email' => 'admin@droph.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin->value,
            'phone_number' => '+639171234567',
        ]);

        User::query()->create([
            'name' => 'Front Desk Staff',
            'email' => 'staff@droph.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Staff->value,
            'phone_number' => '+639181234567',
        ]);

        $doctorUser = User::query()->create([
            'name' => 'Dr. Maria Santos',
            'email' => 'doctor@droph.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Doctor->value,
            'phone_number' => '+639191234567',
        ]);

        $doctor = Doctor::query()->create([
            'user_id' => $doctorUser->id,
            'name' => 'Dr. Maria Santos',
            'specialization' => 'Internal Medicine',
            'email' => 'dr.santos@hospital.ph',
            'phone_number' => '+639191234567',
            'availability_status' => 'active',
        ]);

        $patientUser = User::query()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'patient@droph.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Patient->value,
            'phone_number' => '+639201234567',
        ]);

        Patient::query()->create([
            'user_id' => $patientUser->id,
            'birthdate' => now()->subYears(65),
            'gender' => 'male',
            'address' => 'Quezon City, Metro Manila',
            'is_senior' => true,
            'emergency_contact' => 'Maria Dela Cruz +639211234567',
        ]);

        $patientYoung = User::query()->create([
            'name' => 'Ana Reyes',
            'email' => 'patient2@droph.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Patient->value,
            'phone_number' => '+639221234567',
        ]);

        Patient::query()->create([
            'user_id' => $patientYoung->id,
            'birthdate' => now()->subYears(35),
            'gender' => 'female',
            'address' => 'Makati City, Metro Manila',
            'is_senior' => false,
            'emergency_contact' => null,
        ]);

        $doctor2 = Doctor::query()->create([
            'user_id' => null,
            'name' => 'Dr. Paolo Ramos',
            'specialization' => 'Cardiology',
            'email' => 'dr.ramos@hospital.ph',
            'phone_number' => '+639231234567',
            'availability_status' => 'active',
        ]);

        foreach ([$doctor, $doctor2] as $d) {
            for ($i = 0; $i < 5; $i++) {
                $date = now()->addDays($i)->toDateString();
                DoctorSchedule::query()->create([
                    'doctor_id' => $d->id,
                    'available_date' => $date,
                    'start_time' => '09:00',
                    'end_time' => '12:00',
                    'max_patients' => 8,
                ]);
                DoctorSchedule::query()->create([
                    'doctor_id' => $d->id,
                    'available_date' => $date,
                    'start_time' => '13:00',
                    'end_time' => '17:00',
                    'max_patients' => 8,
                ]);
            }
        }

        $this->command->info('Seeded users:');
        $this->command->info('  admin@droph.test / password (admin)');
        $this->command->info('  staff@droph.test / password (staff)');
        $this->command->info('  doctor@droph.test / password (doctor)');
        $this->command->info('  patient@droph.test / password (senior patient)');
        $this->command->info('  patient2@droph.test / password (patient)');
    }
}
