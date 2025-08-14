<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AcademicFeeFactory extends Factory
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
            'name' => $this->faker->randomElement(['Frais de scolarité', 'Frais d\'inscription', 'Frais de bibliothèque']),
            'code' => 'FEE'.$this->faker->unique()->numberBetween(100, 999),
            'amount' => $this->faker->numberBetween(50000, 300000),
            'filiere_id' => Filiere::factory(),
            'promotion_id' => Promotion::factory(),
            'frequency' => $this->faker->randomElement(['unique', 'semestriel', 'annuel']),
            'deadline' => $this->faker->dateTimeBetween('now', '+1 year'),
            'is_active' => true,
            'description' => $this->faker->sentence(),
        ];
    }
}
