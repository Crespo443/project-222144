@php
    $posts = [
        [
            'id' => 1,
            'image' => 'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Getting Started with Laravel 11',
            'slug' => 'getting-started-with-laravel-11',
            'content' =>
                'Learn the basics of Laravel 11 and how to build modern web applications with the latest features. Laravel 11 brings new features and improvements that make development faster and more enjoyable.',
            'category_id' => 1,
            'user_id' => 1,
            'published_at' => '2025-11-01 10:00:00',
            'created_at' => '2025-11-01 09:00:00',
            'updated_at' => '2025-11-01 09:00:00',
        ],
        [
            'id' => 2,
            'image' => "https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg",
            'title' => '10 Tips for Better Health',
            'slug' => '10-tips-for-better-health',
            'content' =>
                'Discover simple yet effective ways to improve your overall health and wellness. From nutrition to exercise, these tips will help you live a healthier lifestyle.',
            'category_id' => 2,
            'user_id' => 2,
            'published_at' => '2025-11-02 11:00:00',
            'created_at' => '2025-11-02 10:00:00',
            'updated_at' => '2025-11-02 10:00:00',
        ],
        [
            'id' => 3,
            'image' => "https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg",
            'title' => 'The Future of Space Exploration',
            'slug' => 'the-future-of-space-exploration',
            'content' =>
                'Exploring the latest developments in space technology and what they mean for humanity. From Mars missions to new telescope discoveries, the future looks bright.',
            'category_id' => 3,
            'user_id' => 3,
            'published_at' => '2025-11-03 12:00:00',
            'created_at' => '2025-11-03 11:00:00',
            'updated_at' => '2025-11-03 11:00:00',
        ],
        [
            'id' => 4,
            'image' => "https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg",
            'title' => 'World Cup 2026: What to Expect',
            'slug' => 'world-cup-2026-what-to-expect',
            'content' =>
                'A preview of the upcoming World Cup with predictions and key players to watch. The tournament promises to be one of the most exciting in recent history.',
            'category_id' => 4,
            'user_id' => 1,
            'published_at' => '2025-11-04 13:00:00',
            'created_at' => '2025-11-04 12:00:00',
            'updated_at' => '2025-11-04 12:00:00',
        ],
        [
            'id' => 5,
            'image' => "https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg",
            'title' => 'Understanding Modern Politics',
            'slug' => 'understanding-modern-politics',
            'content' =>
                'An in-depth look at the political landscape and how it affects our daily lives. Understanding politics is crucial for informed citizenship.',
            'category_id' => 5,
            'user_id' => 2,
            'published_at' => '2025-11-05 14:00:00',
            'created_at' => '2025-11-05 13:00:00',
            'updated_at' => '2025-11-05 13:00:00',
        ],
        [
            'id' => 6,
            'image' => "https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg",
            'title' => 'Top Movies to Watch This Year',
            'slug' => 'top-movies-to-watch-this-year',
            'content' =>
                'Our picks for the best movies of 2025 that you absolutely cannot miss. From blockbusters to indie films, there is something for everyone.',
            'category_id' => 6,
            'user_id' => 3,
            'published_at' => '2025-11-06 15:00:00',
            'created_at' => '2025-11-06 14:00:00',
            'updated_at' => '2025-11-06 14:00:00',
        ],
    ];

    // Map category_id to slug for filtering
    $categoryMap = [
        1 => 'technology',
        2 => 'health',
        3 => 'science',
        4 => 'sports',
        5 => 'politics',
        6 => 'entertainment',
    ];

    // Filter by category if provided
    if (request('category')) {
        $categorySlug = request('category');
        $categoryId = array_search($categorySlug, $categoryMap);
        $posts = array_filter($posts, function ($post) use ($categoryId) {
            return $post['category_id'] === $categoryId;
        });
    }

    // Filter by search if provided
    if (request('search')) {
        $searchTerm = strtolower(request('search'));
        $posts = array_filter($posts, function ($post) use ($searchTerm) {
            return str_contains(strtolower($post['title']), $searchTerm) ||
                str_contains(strtolower($post['content']), $searchTerm);
        });
    }

    // Convert to collection-like behavior
    $posts = collect($posts);
@endphp

<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">
                    <x-category-tabs>
                        No Categories
                    </x-category-tabs>
                </div>
            </div>

            @if (request('search'))
                <div class="mt-6 bg-white rounded-lg shadow-sm p-4">
                    <p class="text-sm text-gray-600">
                        Search results for: <strong class="text-gray-900">"{{ request('search') }}"</strong>
                        <a href="{{ request()->url() }}" class="ml-4 text-indigo-600 hover:text-indigo-700">Clear
                            search</a>
                    </p>
                </div>
            @endif

            <div class="mt-8 text-gray-900">
                @forelse ($posts as $p)
                    <x-post-item :post="$p"></x-post-item>
                @empty
                    <div class="text-center text-gray-400 py-16">
                        {{ $emptyMessage ?? 'No Posts Found' }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
