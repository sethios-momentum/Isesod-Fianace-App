<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class FiliereFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'code' => 'FIL'.$this->faker->unique()->numberBetween(10, 99),
            'name' => $this->faker->randomElement([
                'Informatique',
                'Gestion',
                'Droit',
                'Médecine',
                'Ingénierie',
            ]),
            'department' => $this->faker->randomElement(['Sciences', 'Lettres', 'Médecine', 'Droit']),
            'duration' => $this->faker->numberBetween(4, 10),
            'degree_level' => $this->faker->randomElement(['license', 'master', 'doctorat']),
            'responsable_id' => User::factory(),
        ];
    }
}
