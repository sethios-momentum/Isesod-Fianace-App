<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class BudgetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $total = $this->faker->numberBetween(5000000, 20000000);

        return [
            //
            'fiscal_year' => $this->faker->unique()->year(),
            'total_amount' => $total,
            'remaining_amount' => $total * 0.8, // Simule des dépenses
            'start_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'end_date' => $this->faker->dateTimeBetween('now', '+1 year'),
            'status' => $this->faker->randomElement(['draft', 'active', 'closed']),
        ];
    }
}
