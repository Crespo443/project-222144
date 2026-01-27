<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\data_user_model;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 users: admin, user1, user2
        $admin = data_user_model::firstOrCreate(
            ['email' => 'admin@blog.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'avatar' => 'avatars/admin.jpg',
            ]
        );

        $user1 = data_user_model::firstOrCreate(
            ['email' => 'user1@blog.com'],
            [
                'name' => 'John Doe',
                'username' => 'johndoe',
                'password' => bcrypt('password'),
                'role' => 'user',
                'avatar' => 'avatars/user1.jpg',
            ]
        );

        $user2 = data_user_model::firstOrCreate(
            ['email' => 'user2@blog.com'],
            [
                'name' => 'Jane Smith',
                'username' => 'janesmith',
                'password' => bcrypt('password'),
                'role' => 'user',
                'avatar' => 'avatars/user2.jpg',
            ]
        );

        // Only user1 and user2 will have posts (admin has no posts)
        $users = [$user1, $user2];

        $posts = [
            [
                'title' => 'Getting Started with Laravel 12',
                'content' => 'Laravel 12 brings exciting new features and improvements. In this comprehensive guide, we\'ll explore the major changes including enhanced routing, improved performance, and new developer tools. The framework continues to be the go-to choice for PHP developers building modern web applications. Let\'s dive into what makes Laravel 12 special and how you can leverage these new features in your projects.',
                'genre' => 'Technology',
            ],
            [
                'title' => 'Understanding Laravel Eloquent Relationships',
                'content' => 'Eloquent ORM provides an elegant way to interact with your database. Relationships are one of the most powerful features of Eloquent. In this article, we\'ll explore One-to-Many, Many-to-Many, and polymorphic relationships. We\'ll also cover eager loading, lazy loading, and best practices for optimizing your queries. By the end, you\'ll be able to model complex database relationships with ease.',
                'genre' => 'Education',
            ],
            [
                'title' => 'Building RESTful APIs with Laravel',
                'content' => 'REST APIs are the backbone of modern web applications. Laravel makes building APIs incredibly simple with its resource controllers, API authentication, and JSON responses. This tutorial covers everything from basic CRUD operations to advanced concepts like rate limiting, API versioning, and proper error handling. You\'ll learn how to build production-ready APIs that are secure, scalable, and maintainable.',
                'genre' => 'Technology',
            ],
            [
                'title' => 'Laravel Blade Templates: A Complete Guide',
                'content' => 'Blade is Laravel\'s powerful templating engine. It provides a clean syntax for working with templates while still allowing you to use plain PHP code. We\'ll cover directives, components, layouts, and template inheritance. You\'ll learn how to create reusable components, pass data to views, and organize your frontend code efficiently. Blade makes frontend development in Laravel a breeze.',
                'genre' => 'Education',
            ],
            [
                'title' => 'Database Migrations and Seeders in Laravel',
                'content' => 'Database migrations are version control for your database. They allow your team to define and share the application\'s database schema. In this guide, we\'ll explore how to create migrations, run them, and rollback changes. We\'ll also dive into seeders for populating your database with test data. These tools are essential for any Laravel developer working in a team environment.',
                'genre' => 'Technology',
            ],
           
        ];

        foreach ($posts as $index => $postData) {
            // Alternate between user1 and user2
            $user = $users[$index % count($users)];

            Post::create([
                'user_id' => $user->id,
                'title' => $postData['title'],
                'slug' => Str::slug($postData['title']),
                'content' => $postData['content'],
                'genre' => $postData['genre'],
                'image' => 'posts/testimage.webp',
                'created_at' => now()->subDays(rand(0, 30)),
                'updated_at' => now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('Posts seeded successfully!');
    }
}
