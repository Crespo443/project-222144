<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;
use App\Models\Clap;
use App\Models\Post;
use App\Models\data_user_model;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = data_user_model::whereIn('email', ['user1@blog.com', 'user2@blog.com'])->get();
        $posts = Post::all();

        if ($users->isEmpty() || $posts->isEmpty()) {
            $this->command->warn('No users or posts found. Please run migrations and PostSeeder first.');
            return;
        }

        $comments = [
            'Great article! Very helpful for understanding this concept.',
            'Thanks for sharing this. I learned a lot from your post.',
            'This is exactly what I was looking for. Well explained!',
            'I have a question about this approach. Does it work with...?',
            'Excellent tutorial! Clear and concise.',
        ];

        // Add comments to each post
        foreach ($posts as $post) {
            $numComments = rand(2, 5);

            for ($i = 0; $i < $numComments; $i++) {
                $user = $users[rand(0, $users->count() - 1)];

                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'comment' => $comments[array_rand($comments)],
                    'created_at' => now()->subDays(rand(0, 25)),
                ]);
            }
        }

        // Add claps (likes) to posts
        foreach ($posts as $post) {
            $numClaps = rand(1, $users->count());
            $clappedUsers = $users->random($numClaps);

            foreach ($clappedUsers as $user) {
                Clap::create([
                    'post_id' => $post->id,
                    'user_id' => $user->id,
                    'created_at' => now()->subDays(rand(0, 20)),
                ]);
            }
        }

        $this->command->info('Comments and claps seeded successfully!');
    }
}
