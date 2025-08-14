<?php

namespace Database\Factories;

use App\Models\AcademicFee;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PaymentFactory extends Factory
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
            'reference' => 'PAY'.$this->faker->unique()->numberBetween(10000, 99999),
            'amount' => $this->faker->numberBetween(50000, 500000),
            'payment_method' => $this->faker->randomElement(['cash', 'credit_card', 'mobile_money', 'bank_transfer']),
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'student_id' => Student::factory(),
            'academic_fee_id' => AcademicFee::factory(),
            'receipt_url' => $this->faker->url(),
            'currency' => 'USD',
        ];
    }
}
