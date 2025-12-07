<?php

namespace Database\Seeders;

use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\Like;
use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'bio' => 'This is a test user account for Koraloff social media app.',
            'followers_count' => 0,
            'following_count' => 0,
            'posts_count' => 0,
        ]);

        // Create regular users
        $users = User::factory(20)->create();
        $allUsers = $users->push($testUser);

        // Create posts for each user
        $allUsers->each(function ($user) use ($allUsers) {
            $postsCount = fake()->numberBetween(3, 10);

            $posts = Post::factory($postsCount)->create([
                'user_id' => $user->id,
            ]);

            // Update user posts count
            $user->update(['posts_count' => $postsCount]);

            // Add some likes to posts
            $posts->each(function ($post) use ($allUsers) {
                $likers = $allUsers->random(fake()->numberBetween(0, 10));

                foreach ($likers as $liker) {
                    if ($liker->id !== $post->user_id) {
                        Like::create([
                            'user_id' => $liker->id,
                            'post_id' => $post->id,
                        ]);

                        // Create notification for like
                        if (fake()->boolean(70)) {
                            Notification::create([
                                'user_id' => $post->user_id,
                                'from_user_id' => $liker->id,
                                'type' => 'like',
                                'notifiable_type' => Post::class,
                                'notifiable_id' => $post->id,
                                'read_at' => fake()->optional(0.6)->dateTimeBetween('-1 week', 'now'),
                            ]);
                        }
                    }
                }

                // Update post likes count
                $post->update(['likes_count' => $post->likes()->count()]);
            });

            // Add some comments
            $posts->each(function ($post) use ($allUsers) {
                $commenters = $allUsers->random(fake()->numberBetween(0, 5));

                foreach ($commenters as $commenter) {
                    $comment = Comment::create([
                        'user_id' => $commenter->id,
                        'post_id' => $post->id,
                        'content' => fake()->sentence(fake()->numberBetween(5, 20)),
                    ]);

                    // Create notification for comment
                    if ($commenter->id !== $post->user_id && fake()->boolean(70)) {
                        Notification::create([
                            'user_id' => $post->user_id,
                            'from_user_id' => $commenter->id,
                            'type' => 'comment',
                            'notifiable_type' => Post::class,
                            'notifiable_id' => $post->id,
                            'read_at' => fake()->optional(0.6)->dateTimeBetween('-1 week', 'now'),
                        ]);
                    }

                    // Add some replies
                    if (fake()->boolean(30)) {
                        $replier = $allUsers->random();
                        Comment::create([
                            'user_id' => $replier->id,
                            'post_id' => $post->id,
                            'parent_id' => $comment->id,
                            'content' => fake()->sentence(fake()->numberBetween(3, 15)),
                        ]);
                    }
                }

                // Update post comments count
                $post->update(['comments_count' => $post->comments()->count()]);
            });

            // Add some bookmarks
            $posts->each(function ($post) use ($allUsers) {
                $bookmarkers = $allUsers->random(fake()->numberBetween(0, 5));

                foreach ($bookmarkers as $bookmarker) {
                    if ($bookmarker->id !== $post->user_id) {
                        Bookmark::create([
                            'user_id' => $bookmarker->id,
                            'post_id' => $post->id,
                        ]);
                    }
                }

                // Update post bookmarks count
                $post->update(['bookmarks_count' => $post->bookmarks()->count()]);
            });
        });

        // Create follow relationships
        $allUsers->each(function ($user) use ($allUsers) {
            $toFollow = $allUsers->random(fake()->numberBetween(3, 10));

            foreach ($toFollow as $followUser) {
                if ($followUser->id !== $user->id) {
                    // Avoid duplicate follows
                    $existingFollow = Follow::where('follower_id', $user->id)
                        ->where('following_id', $followUser->id)
                        ->exists();

                    if (! $existingFollow) {
                        Follow::create([
                            'follower_id' => $user->id,
                            'following_id' => $followUser->id,
                        ]);

                        // Create notification for follow
                        if (fake()->boolean(70)) {
                            Notification::create([
                                'user_id' => $followUser->id,
                                'from_user_id' => $user->id,
                                'type' => 'follow',
                                'notifiable_type' => User::class,
                                'notifiable_id' => $user->id,
                                'read_at' => fake()->optional(0.6)->dateTimeBetween('-1 week', 'now'),
                            ]);
                        }
                    }
                }
            }
        });

        // Update followers and following counts
        $allUsers->each(function ($user) {
            $user->update([
                'followers_count' => $user->followers()->count(),
                'following_count' => $user->following()->count(),
            ]);
        });

        $this->command->info('Database seeded successfully!');
        $this->command->info('Test user credentials:');
        $this->command->info('Email: test@example.com');
        $this->command->info('Password: password');
    }
}
