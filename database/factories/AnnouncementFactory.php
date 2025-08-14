<?php

namespace Database\Factories;

use App\Models\Filiere;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Cible aléatoire (Filiere, Promotion, ou User)
        $target = $this->faker->randomElement([
            Filiere::factory()->create(),
            Promotion::factory()->create(),
            User::factory()->create(),
        ]);

        return [
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(3, true),
            'priority' => $this->faker->randomElement(['low', 'normal', 'high']),
            'start_at' => now(),
            'end_at' => now()->addDays(7),
            'is_pinned' => $this->faker->boolean(20),
            'author_id' => User::factory(),
            'target_type' => get_class($target),
            'target_id' => $target->id,
        ];
    }
}
