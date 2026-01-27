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
        // Get user1 and admin users
        $users = data_user_model::whereIn('email', ['user1@example.com', 'admin@example.com'])->get();

        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run migrations first.');
            return;
        }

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
            [
                'title' => 'Laravel Authentication Made Easy',
                'content' => 'Authentication is a critical part of any web application. Laravel provides multiple ways to implement authentication out of the box. We\'ll explore Laravel Breeze, Fortify, and custom authentication solutions. You\'ll learn about password hashing, session management, remember me functionality, and email verification. Security best practices and common pitfalls will also be covered.',
                'genre' => 'Business',
            ],
            [
                'title' => 'Optimizing Laravel Application Performance',
                'content' => 'Performance optimization is crucial for user experience and SEO. This article covers caching strategies, database query optimization, eager loading, and reducing N+1 queries. We\'ll also explore Laravel\'s built-in caching mechanisms, queue systems, and performance monitoring tools. Learn how to identify bottlenecks and make your Laravel application blazing fast.',
                'genre' => 'Technology',
            ],
            [
                'title' => 'Laravel Middleware: Filtering HTTP Requests',
                'content' => 'Middleware provides a convenient mechanism for filtering HTTP requests entering your application. We\'ll explore how to create custom middleware, register it, and use it in your routes. Common use cases include authentication, CORS handling, logging, and request validation. Middleware is essential for building secure and maintainable applications.',
                'genre' => 'Education',
            ],
            [
                'title' => 'Working with Laravel Queues and Jobs',
                'content' => 'Queue systems allow you to defer time-consuming tasks like sending emails or processing files. Laravel\'s queue system is powerful yet simple to use. We\'ll cover creating jobs, dispatching them to queues, handling failures, and monitoring queue workers. You\'ll learn how to improve application responsiveness and handle background tasks efficiently.',
                'genre' => 'Technology',
            ],
            [
                'title' => 'Laravel Testing: Unit and Feature Tests',
                'content' => 'Testing ensures your application works as expected and prevents regressions. Laravel makes testing easy with PHPUnit integration and helpful testing utilities. We\'ll cover unit tests, feature tests, database testing, and mocking. You\'ll learn how to write comprehensive tests that give you confidence in your code and enable rapid development.',
                'genre' => 'Technology',
            ],
        ];

        foreach ($posts as $index => $postData) {
            // Alternate between users
            $user = $users[$index % $users->count()];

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
