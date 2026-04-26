<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_name'      => fake()->name(),
            'client_email'     => fake()->unique()->safeEmail(),
            'service_id'       => Service::inRandomOrder()->first()?->id ?? Service::factory(),
            'appointment_date' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'appointment_time' => fake()->time('H:i:s'),
            'status'           => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
        ];
    }
}
