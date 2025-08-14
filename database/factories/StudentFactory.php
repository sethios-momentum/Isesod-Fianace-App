<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class StudentFactory extends Factory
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
            'matricule' => 'STD'.$this->faker->unique()->numberBetween(1000, 9999),
            'user_id' => User::factory(),
            'promotion_id' => Promotion::factory(),
            'filiere_id' => Filiere::factory(),
            'niveau' => $this->faker->randomElement(['L1', 'L2', 'L3', 'M1', 'M2']),
            'status' => $this->faker->randomElement(['actif', 'suspendu']),
            'date_inscription' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'nationalite' => $this->faker->countryCode(),
        ];
    }
}
