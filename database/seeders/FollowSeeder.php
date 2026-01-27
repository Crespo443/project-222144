<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Follow;
use App\Models\data_user_model;

class FollowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = data_user_model::whereIn('email', ['user1@blog.com', 'user2@blog.com'])->get();

        if ($users->count() < 2) {
            $this->command->warn('Need at least 2 users. Please run migrations first.');
            return;
        }

        // Make user1 follow admin
        $user1 = $users->where('email', 'user1@blog.com')->first();
        $user2 = $users->where('email', 'user2@blog.com')->first();

        if ($user1 && $user2) {
            Follow::create([
                'follower_id' => $user1->id,
                'following_id' => $user2->id,
                'created_at' => now()->subDays(rand(5, 15)),
            ]);

            // Make admin follow user1 back
            Follow::create([
                'follower_id' => $user2->id,
                'following_id' => $user1->id,
                'created_at' => now()->subDays(rand(3, 10)),
            ]);

            $this->command->info('Follow relationships seeded successfully!');
        }
    }
}
