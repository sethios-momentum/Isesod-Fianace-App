<?php

namespace Database\Factories;

use App\Models\Budget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ExpenseCategoryFactory extends Factory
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
            'name' => $this->faker->randomElement([
                'Fournitures de bureau',
                'Équipement informatique',
                'Maintenance',
                'Services publics',
                'Salaires',
            ]),
            'code' => 'CAT'.$this->faker->unique()->numberBetween(100, 999),
            'description' => $this->faker->sentence(),
            'budget_allocation' => $this->faker->numberBetween(500000, 5000000),
            'budget_id' => Budget::factory(),
        ];
    }
}
