<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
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
        $type = fake()->randomElement(['like', 'comment', 'follow']);

        return [
            'user_id' => User::factory(),
            'from_user_id' => User::factory(),
            'type' => $type,
            'notifiable_type' => Post::class,
            'notifiable_id' => Post::factory(),
            'data' => null,
            'read_at' => fake()->optional(0.5)->dateTimeBetween('-1 week', 'now'),
        ];
    }

    public function like(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'like',
            'notifiable_type' => Post::class,
        ]);
    }

    public function comment(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'comment',
            'notifiable_type' => Post::class,
        ]);
    }

    public function follow(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'follow',
            'notifiable_type' => User::class,
            'notifiable_id' => User::factory(),
        ]);
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => null,
        ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => fake()->dateTimeBetween('-1 week', 'now'),
        ]);
    }
}
