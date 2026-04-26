<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $services = [
            ['name' => 'Consultation générale',    'description' => 'Consultation médicale générale.', 'price' => 30.00],
            ['name' => 'Consultation spécialisée', 'description' => 'Consultation avec un médecin spécialiste.', 'price' => 60.00],
            ['name' => 'Bilan de santé',            'description' => 'Bilan complet de santé.',          'price' => 80.00],
            ['name' => 'Suivi post-opératoire',     'description' => 'Suivi après une intervention chirurgicale.', 'price' => 50.00],
            ['name' => 'Vaccination',               'description' => 'Administration de vaccins.',       'price' => 25.00],
        ];
        $service = fake()->randomElement($services);

        return [
            'name'        => $service['name'],
            'description' => $service['description'],
            'price'       => $service['price'],
        ];
    }
}
