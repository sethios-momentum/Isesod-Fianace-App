<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class NotificationFactory extends Factory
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
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(3, true),
            'notification_type' => $this->faker->randomElement(['academic', 'financial', 'event']),
            'send_email' => $this->faker->boolean(),
            'send_sms' => $this->faker->boolean(30),
            'send_in_app' => true,
            'scheduled_at' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
            'status' => $this->faker->randomElement(['draft', 'scheduled', 'sent']),
            'creator_id' => User::factory(),
            'target_type' => 'role',
            'target_id' => 1,
        ];
    }
}
