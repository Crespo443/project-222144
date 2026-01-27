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
        $users = data_user_model::whereIn('email', ['user1@example.com', 'admin@example.com'])->get();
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
            'Could you provide more examples? This would be really helpful.',
            'I tried this and it works perfectly. Thank you!',
            'This saved me hours of debugging. Much appreciated!',
            'Very informative post. Looking forward to more content like this.',
            'I disagree with some points, but overall good explanation.',
            'This is the best explanation I\'ve found on this topic.',
            'Would love to see a follow-up article on advanced usage.',
            'Thanks for taking the time to write this detailed guide.',
            'I implemented this in my project and it works great!',
            'Can you explain more about the performance implications?',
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
