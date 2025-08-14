<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AdministrativeExpenseFactory extends Factory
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
            'reference' => 'EXP'.$this->faker->unique()->numberBetween(1000, 9999),
            'amount' => $this->faker->numberBetween(10000, 500000),
            'category_id' => ExpenseCategory::factory(),
            'payment_method' => $this->faker->randomElement(['cash', 'check', 'bank_transfer']),
            'description' => $this->faker->sentence(),
            'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'recipient' => $this->faker->company(),
            'status' => $this->faker->randomElement(['pending', 'approved', 'paid']),
            'document_path' => $this->faker->optional()->url(),
            'approved_by' => User::factory(),
            'budget_id' => Budget::factory(),
        ];
    }
}
