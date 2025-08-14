<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class PromotionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        //
        static $years = [];

        do {
            $year = now()->year - $this->faker->numberBetween(0, 3);
            $yearRange = $year.'-'.($year + 1);
        } while (in_array($yearRange, $years));

        $years[] = $yearRange;

        return [
            'year' => $yearRange,
            'start_date' => $this->faker->dateTimeBetween("$year-09-01", "$year-10-31"),
            'end_date' => $this->faker->dateTimeBetween(($year + 1).'-06-01', ($year + 1).'-07-31'),
            'status' => $this->faker->randomElement(['planning', 'active', 'completed']),
            'capacity' => $this->faker->numberBetween(50, 300),
        ];
    }
}
