<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['image', 'video', 'gif', 'article']);

        return [
            'user_id' => User::factory(),
            'type' => $type,
            'content' => fake()->optional(0.8)->paragraph(3),
            'media_url' => $type !== 'article' ? 'media/posts/'.fake()->uuid().'.jpg' : null,
            'media_thumbnail' => $type === 'video' ? 'media/thumbnails/'.fake()->uuid().'.jpg' : null,
            'likes_count' => fake()->numberBetween(0, 500),
            'comments_count' => fake()->numberBetween(0, 100),
            'bookmarks_count' => fake()->numberBetween(0, 50),
        ];
    }

    public function image(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'image',
            'media_url' => 'media/posts/'.fake()->uuid().'.jpg',
            'media_thumbnail' => null,
        ]);
    }

    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'video',
            'media_url' => 'media/posts/'.fake()->uuid().'.mp4',
            'media_thumbnail' => 'media/thumbnails/'.fake()->uuid().'.jpg',
        ]);
    }

    public function gif(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'gif',
            'media_url' => 'media/posts/'.fake()->uuid().'.gif',
            'media_thumbnail' => null,
        ]);
    }

    public function article(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'article',
            'content' => fake()->paragraphs(5, true),
            'media_url' => null,
            'media_thumbnail' => null,
        ]);
    }
}
