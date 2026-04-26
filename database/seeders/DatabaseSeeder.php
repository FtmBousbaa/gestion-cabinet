<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin / demo accounts
        User::factory()->create([
            'fullname' => 'Admin Demo',
            'email'    => 'admin@demo.com',
            'role'     => 'medecin',
        ]);

        // 5 médecins + 5 patients
        User::factory(5)->create(['role' => 'medecin']);
        User::factory(5)->create(['role' => 'patient']);

        // // 5 services médicaux
        // Service::factory(5)->create();

        // // 20 rendez-vous
        // Appointment::factory(20)->create();
    }
}
