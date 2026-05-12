<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'birthdate' => fake()->dateTimeBetween('-80 years', '-30 years'),
            'gender' => fake()->randomElement(['female', 'male', 'other']),
            'address' => fake()->address(),
            'is_senior' => false,
            'emergency_contact' => fake()->phoneNumber(),
        ];
    }
}
