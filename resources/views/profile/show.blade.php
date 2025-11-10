@php
    // Static user data - John Doe
    $user = [
        'id' => 1,
        'name' => 'John Doe',
        'username' => 'john_doe',
        'email' => 'john@example.com',
        'bio' =>
            'A passionate developer who loves coding and creating amazing applications. Laravel enthusiast and tech blogger.',
        'image' => null,
        'followers_count' => 245,
        'following_count' => 89,
        'created_at' => '2024-01-15 10:00:00',
    ];

    // Static posts data for John Doe (user_id = 1)
    $posts = [
        [
            'id' => 1,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Getting Started with Laravel 11',
            'slug' => 'getting-started-with-laravel-11',
            'content' =>
                'Learn the basics of Laravel 11 and how to build modern web applications with the latest features. Laravel 11 brings new features and improvements that make development faster and more enjoyable.',
            'category_id' => 1,
            'user_id' => 1,
            'published_at' => '2025-11-01 10:00:00',
            'created_at' => '2025-11-01 09:00:00',
            'updated_at' => '2025-11-01 09:00:00',
            'claps_count' => 42,
        ],
        [
            'id' => 4,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'World Cup 2026: What to Expect',
            'slug' => 'world-cup-2026-what-to-expect',
            'content' =>
                'A preview of the upcoming World Cup with predictions and key players to watch. The tournament promises to be one of the most exciting in recent history.',
            'category_id' => 4,
            'user_id' => 1,
            'published_at' => '2025-11-04 13:00:00',
            'created_at' => '2025-11-04 12:00:00',
            'updated_at' => '2025-11-04 12:00:00',
            'claps_count' => 28,
        ],
    ];

    $createdAt = \Carbon\Carbon::parse($user['created_at']);
    $postsCount = count($posts);
@endphp

<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Sidebar - User Info Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-md p-6 sticky top-8">
                        <!-- Avatar -->
                        <div class="flex justify-center mb-4">
                            @if ($user['image'])
                                <img src="{{ $user['image'] }}" alt="{{ $user['name'] }}"
                                    class="w-24 h-24 rounded-full object-cover">
                            @else
                                <div
                                    class="w-24 h-24 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-3xl">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <!-- User Info -->
                        <div class="text-center mb-4">
                            <h2 class="text-xl font-semibold text-gray-900">{{ $user['name'] }}</h2>
                            <p class="text-gray-500 text-sm mb-2">{{ '@' . $user['username'] }}</p>
                            <p class="text-gray-600 text-sm">{{ $user['bio'] ?? 'No bio yet.' }}</p>
                        </div>

                        <!-- Stats -->
                        <div class="flex justify-around py-4 border-t border-gray-200 text-sm" x-data="{ followersCount: {{ $user['followers_count'] }} }">
                            <div class="text-center">
                                <p class="text-lg font-bold text-gray-900">{{ $postsCount }}</p>
                                <p class="text-gray-500">Posts</p>
                            </div>
                            <div class="text-center">
                                <p class="text-lg font-bold text-gray-900" x-text="followersCount"></p>
                                <p class="text-gray-500">Followers</p>
                            </div>
                            <div class="text-center">
                                <p class="text-lg font-bold text-gray-900">{{ $user['following_count'] }}</p>
                                <p class="text-gray-500">Following</p>
                            </div>
                        </div>

                        <!-- Follow/Unfollow Button -->
                        <div x-data="{ following: false, userName: @js($user['name']) }">
                            <button
                                @click=" following = !following; alert(following ? 'Followed ' + userName + '!' : 'Unfollowed ' + userName + '!')"
                                class="w-full block text-center mt-5 rounded-lg px-6 py-2 font-semibold text-white transition-colors duration-200"
                                :class="following ? 'bg-red-600 hover:bg-red-700' : 'bg-indigo-600 hover:bg-indigo-700'"
                                x-text="following ? 'Unfollow' : 'Follow'">
                            </button>
                        </div>


                        <!-- Joined Date -->
                        <div class="mt-6 pt-4 border-t border-gray-200 text-center">
                            <p class="text-xs text-gray-500">Joined</p>
                            <p class="text-sm text-gray-700">{{ $createdAt->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Header -->
                    <div class="mb-8 mt-6">
                        <h3 class="text-2xl font-bold text-gray-900">Articles</h3>
                        <p class="text-gray-500">{{ $postsCount }} published
                            {{ Str::plural('article', $postsCount) }}</p>
                    </div>

                    <!-- Posts -->
                    @forelse ($posts as $p)
                        <div class="mb-8">
                            <x-post-item :post="$p" />
                        </div>
                    @empty
                        <div class="bg-white rounded-xl shadow-sm p-16 text-center">
                            <div
                                class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2m2 2a2 2 0 002-2m-2 2v-13a2 2 0 00-2-2H9a2 2 0 00-2 2v13a2 2 0 002 2h10a2 2 0 002-2z">
                                    </path>
                                </svg>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-1">No posts yet</h4>
                            <p class="text-gray-500">This user hasn't published any articles</p>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
