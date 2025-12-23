<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 5 test users
        $users = User::factory(5)->create();

        // Create 20 posts distributed among users
        foreach ($users as $user) {
            // Each user creates 3-5 posts
            $postCount = rand(3, 5);
            
            for ($i = 0; $i < $postCount; $i++) {
                \App\Models\Post::create([
                    'user_id' => $user->id,
                    'title' => fake()->sentence(),
                    'content' => fake()->paragraphs(3, true),
                    'status' => fake()->randomElement(['draft', 'published']),
                ]);
            }
        }

        // Create a specific test user for easy testing
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Create some posts for the test user
        \App\Models\Post::create([
            'user_id' => $testUser->id,
            'title' => 'My First Blog Post',
            'content' => 'This is a test blog post created by the test user. It contains some sample content to demonstrate the API functionality.',
            'status' => 'published',
        ]);

        \App\Models\Post::create([
            'user_id' => $testUser->id,
            'title' => 'Draft Post - Work in Progress',
            'content' => 'This is a draft post that is not yet published. Only the author should be able to see this.',
            'status' => 'draft',
        ]);
    }
}
