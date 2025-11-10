@php
    // All posts data (same as index page)
    $allPosts = [
        [
            'id' => 1,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Getting Started with Laravel 11',
            'slug' => 'getting-started-with-laravel-11',
            'content' =>
                'Learn the basics of Laravel 11 and how to build modern web applications with the latest features. Laravel 11 brings new features and improvements that make development faster and more enjoyable. This comprehensive guide will walk you through everything you need to know to get started with Laravel 11.',
            'category_id' => 1,
            'user_id' => 1,
            'published_at' => '2025-11-01 10:00:00',
            'created_at' => '2025-11-01 09:00:00',
            'updated_at' => '2025-11-01 09:00:00',
            'claps_count' => 42,
        ],
        [
            'id' => 2,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => '10 Tips for Better Health',
            'slug' => '10-tips-for-better-health',
            'content' =>
                'Discover simple yet effective ways to improve your overall health and wellness. From nutrition to exercise, these tips will help you live a healthier lifestyle. Regular exercise, balanced diet, adequate sleep, and stress management are key components of a healthy life.',
            'category_id' => 2,
            'user_id' => 2,
            'published_at' => '2025-11-02 11:00:00',
            'created_at' => '2025-11-02 10:00:00',
            'updated_at' => '2025-11-02 10:00:00',
            'claps_count' => 35,
        ],
        [
            'id' => 3,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'The Future of Space Exploration',
            'slug' => 'the-future-of-space-exploration',
            'content' =>
                'Exploring the latest developments in space technology and what they mean for humanity. From Mars missions to new telescope discoveries, the future looks bright. Space exploration continues to push the boundaries of what we know about the universe.',
            'category_id' => 3,
            'user_id' => 3,
            'published_at' => '2025-11-03 12:00:00',
            'created_at' => '2025-11-03 11:00:00',
            'updated_at' => '2025-11-03 11:00:00',
            'claps_count' => 58,
        ],
        [
            'id' => 4,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'World Cup 2026: What to Expect',
            'slug' => 'world-cup-2026-what-to-expect',
            'content' =>
                'A preview of the upcoming World Cup with predictions and key players to watch. The tournament promises to be one of the most exciting in recent history. Teams from around the world are preparing for this monumental event.',
            'category_id' => 4,
            'user_id' => 1,
            'published_at' => '2025-11-04 13:00:00',
            'created_at' => '2025-11-04 12:00:00',
            'updated_at' => '2025-11-04 12:00:00',
            'claps_count' => 28,
        ],
        [
            'id' => 5,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Understanding Modern Politics',
            'slug' => 'understanding-modern-politics',
            'content' =>
                'An in-depth look at the political landscape and how it affects our daily lives. Understanding politics is crucial for informed citizenship. Political systems and their impact on society continue to evolve.',
            'category_id' => 5,
            'user_id' => 2,
            'published_at' => '2025-11-05 14:00:00',
            'created_at' => '2025-11-05 13:00:00',
            'updated_at' => '2025-11-05 13:00:00',
            'claps_count' => 19,
        ],
        [
            'id' => 6,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Top Movies to Watch This Year',
            'slug' => 'top-movies-to-watch-this-year',
            'content' =>
                'Our picks for the best movies of 2025 that you absolutely cannot miss. From blockbusters to indie films, there is something for everyone. Cinema continues to be a powerful medium for storytelling and entertainment.',
            'category_id' => 6,
            'user_id' => 3,
            'published_at' => '2025-11-06 15:00:00',
            'created_at' => '2025-11-06 14:00:00',
            'updated_at' => '2025-11-06 14:00:00',
            'claps_count' => 47,
        ],
    ];

    // Get slug from URL (you would normally get this from route parameter)
    // For now, we'll use a default or you can pass it via query string
$currentSlug = request()->segment(2) ?? 'getting-started-with-laravel-11'; // Gets slug from URL like /@username/slug

// Find the post by slug
$post = collect($allPosts)->firstWhere('slug', $currentSlug);

// If post not found, use first post as fallback
if (!$post) {
    $post = $allPosts[0];
}

// Mock user data
$users = [
    1 => ['id' => 1, 'username' => 'john_doe', 'name' => 'John Doe', 'image' => null],
    2 => ['id' => 2, 'username' => 'jane_smith', 'name' => 'Jane Smith', 'image' => null],
    3 => ['id' => 3, 'username' => 'mike_johnson', 'name' => 'Mike Johnson', 'image' => null],
];

// Mock category data
$categories = [
    1 => ['id' => 1, 'name' => 'Technology', 'slug' => 'technology'],
    2 => ['id' => 2, 'name' => 'Health', 'slug' => 'health'],
    3 => ['id' => 3, 'name' => 'Science', 'slug' => 'science'],
    4 => ['id' => 4, 'name' => 'Sports', 'slug' => 'sports'],
    5 => ['id' => 5, 'name' => 'Politics', 'slug' => 'politics'],
    6 => ['id' => 6, 'name' => 'Entertainment', 'slug' => 'entertainment'],
];

$user = $users[$post['user_id']];
$category = $categories[$post['category_id']];
@endphp


<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl mb-4">
                Update Post: <strong class="font-bold">{{ $post['title'] }}</strong>
            </h1>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="/post/{{ $post['id'] }}" enctype="multipart/form-data" method="post">

                    @csrf
                    @method('put')

                    @if ($post['image'])
                        <div class="mb-8">
                            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full rounded-lg">
                        </div>
                    @endif

                    <!-- Image -->
                    <div>
                        <x-input-label for="image" :value="__('Image')" />
                        <x-text-input id="image" class="block mt-1 w-full" type="file" name="image"
                            :value="old('image')" autofocus />
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <!-- Title -->
                    <div class="mt-4">
                        <x-input-label for="title" :value="__('Title')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title"
                            :value="old('title', $post['title'])" autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Category -->
                    <div class="mt-4">
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">
                            <option value="">Select a Category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['id'] }}" @selected(old('category_id', $post['category_id']) == $cat['id'])>
                                    {{ $cat['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <!-- Content -->
                    <div class="mt-4">
                        <x-input-label for="content" :value="__('Content')" />
                        <x-input-textarea id="content" class="block mt-1 w-full"
                            name="content">{{ old('content', $post['content']) }}</x-input-textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>

                    <!-- Published At -->
                    <div class="mt-4">
                        <x-input-label for="published_at" :value="__('Published At')" />
                        <x-text-input id="published_at" class="block mt-1 w-full" type="datetime-local"
                            name="published_at" :value="old('published_at', $post['published_at'])" autofocus />
                        <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
                    </div>

                    <x-primary-button class="mt-4" onclick="alert('Edit Succesfully')">
                        Submit
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
