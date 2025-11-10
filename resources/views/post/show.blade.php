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
$createdAt = \Carbon\Carbon::parse($post['created_at']);
$readTime = ceil(str_word_count($post['content']) / 200);

$comments = [
    [
        'id' => 1,
        'post_id' => 1,
        'user_id' => 2,
        'parent_id' => null,
        'body' => 'Great article! I learned a lot about Laravel 11. The new features are really exciting.',
        'created_at' => '2025-11-01 11:00:00',
        'replies' => [
            [
                'id' => 3,
                'post_id' => 1,
                'user_id' => 1,
                'parent_id' => 1,
                'body' => 'Thank you! I\'m glad you found it helpful.',
                    'created_at' => '2025-11-01 12:00:00',
                    'replies' => [],
                ],
                [
                    'id' => 4,
                    'post_id' => 1,
                    'user_id' => 3,
                    'parent_id' => 1,
                    'body' => 'I agree! Laravel keeps getting better with each version.',
                    'created_at' => '2025-11-01 13:00:00',
                    'replies' => [],
                ],
            ],
        ],
        [
            'id' => 2,
            'post_id' => 1,
            'user_id' => 3,
            'parent_id' => null,
            'body' => 'Can you make a tutorial on Laravel 11 advanced features? That would be awesome!',
            'created_at' => '2025-11-01 14:00:00',
            'replies' => [
                [
                    'id' => 5,
                    'post_id' => 1,
                    'user_id' => 1,
                    'parent_id' => 2,
                    'body' => 'Sure! I\'ll work on that next. Stay tuned!',
                    'created_at' => '2025-11-01 15:00:00',
                    'replies' => [],
                ],
            ],
        ],
        [
            'id' => 6,
            'post_id' => 1,
            'user_id' => 2,
            'parent_id' => null,
            'body' => 'The installation process is so much simpler now compared to older versions.',
            'created_at' => '2025-11-01 16:00:00',
            'replies' => [],
        ],
    ];

    $totalComments = count($comments);
    foreach ($comments as $comment) {
        $totalComments += count($comment['replies']);
    }
@endphp

<x-app-layout>
    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <h1 class="text-2xl mb-4">{{ $post['title'] }}</h1>

                <!-- User Info -->
                <div class="flex gap-4">
                    <div class="flex-shrink-0">
                        @if ($user['image'])
                            <img src="{{ $user['image'] }}" alt="{{ $user['name'] }}"
                                class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div
                                class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                {{ substr($user['name'], 0, 1) }}
                            </div>
                        @endif
                    </div>

                    <div>
                        <div>
                            <a href="/{{ '@' . $user['username'] }}" class="hover:underline font-semibold">
                                {{ $user['name'] }}
                            </a>
                        </div>

                        <div class="flex gap-2 text-sm text-gray-500">
                            {{ $readTime }} min read
                            &middot;
                            {{ $createdAt->format('M d, Y') }}
                        </div>
                    </div>
                </div>
                <!-- User Info -->

                @php
                    $authUserId = 1;
                @endphp

                @if ($post['user_id'] === $authUserId)
                    <div class="py-4 mt-8 border-t border-b border-gray-200">
                        <div class="flex gap-3">
                            <a href="/post/{{ $post['slug'] }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Edit Post
                            </a>
                            <button type="button" onclick="alert('Delete Succesfully')"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Delete Post
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Content Section -->
                <div class="mt-8">
                    @if ($post['image'])
                        <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="w-full rounded-lg">
                    @endif

                    <div class="mt-4 text-gray-700 leading-relaxed">
                        {{ $post['content'] }}
                    </div>
                </div>

                <div class="mt-8">
                    <span class="px-4 py-2 bg-gray-200 rounded-2xl text-sm">
                        {{ $category['name'] }}
                    </span>
                </div>

                <!-- Claps Section -->
                <div class="mt-8 py-4 border-t border-gray-200" x-data="{ clapped: false, clapsCount: {{ $post['claps_count'] ?? 0 }} }">
                    <button
                        @click="
                        clapped = !clapped;
                        clapsCount = clapped ? clapsCount + 1 : clapsCount - 1;
                        alert(clapped ? 'You clapped for this post!' : 'You unclapped this post!');"
                        class="flex items-center gap-2 transition-colors duration-200"
                        :class="clapped ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-800'">
                        <svg xmlns="http://www.w3.org/2000/svg" :fill="clapped ? 'currentColor' : 'none'"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                            class="w-6 h-6 transition-all duration-200" :class="clapped ? 'scale-110' : ''">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.633 10.25c.806 0 1.533-.446 2.031-1.08a9.041 9.041 0 0 1 2.861-2.4c.723-.384 1.35-.956 1.653-1.715a4.498 4.498 0 0 0 .322-1.672V2.75a.75.75 0 0 1 .75-.75 2.25 2.25 0 0 1 2.25 2.25c0 1.152-.26 2.243-.723 3.218-.266.558.107 1.282.725 1.282m0 0h3.126c1.026 0 1.945.694 2.054 1.715.045.422.068.85.068 1.285a11.95 11.95 0 0 1-2.649 7.521c-.388.482-.987.729-1.605.729H13.48c-.483 0-.964-.078-1.423-.23l-3.114-1.04a4.501 4.501 0 0 0-1.423-.23H5.904m10.598-9.75H14.25M5.904 18.5c.083.205.173.405.27.602.197.4-.078.898-.523.898h-.908c-.889 0-1.713-.518-1.972-1.368a12 12 0 0 1-.521-3.507c0-1.553.295-3.036.831-4.398C3.387 9.953 4.167 9.5 5 9.5h1.053c.472 0 .745.556.5.96a8.958 8.958 0 0 0-1.302 4.665c0 1.194.232 2.333.654 3.375Z" />
                        </svg>
                        <span class="font-medium" x-text="clapsCount + ' claps'"></span>
                    </button>
                </div>

                <!-- Comments Section -->
                <div class="mt-12 border-t border-gray-200 pt-8" id="comments">
                    <div class="flex items-center gap-3 mb-6">
                        <h2 class="text-xl font-semibold">{{ $totalComments }}
                            {{ Str::plural('Comment', $totalComments) }}</h2>
                    </div>

                    <div class="mb-8">
                        <form method="POST" action="/post/{{ $post['slug'] }}/comments" class="flex gap-4">
                            @csrf
                            <div class="flex-shrink-0">
                                <div
                                    class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <x-input-textarea name="body" rows="4" placeholder="Add a comment..."
                                    class="w-full border-2 border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-0 px-4 py-3">{{ old('parent_id') ? '' : old('body') }}</x-input-textarea>

                                @if ($errors->has('body') && !old('parent_id'))
                                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                                @endif

                                <div class="flex gap-2 mt-3">
                                    <button type="submit" onclick="alert('Comment Submmited')"
                                        class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-full hover:bg-indigo-700">
                                        Comment
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse ($comments as $comment)
                            @include('post.partials.comment', [
                                'comment' => $comment,
                                'users' => $users,
                                'depth' => 0,
                            ])
                        @empty
                            <div class="py-8 text-center">
                                <p class="text-sm text-gray-500">No comments yet. Be the first to share your thoughts!
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
                <!-- Comments Section -->
            </div>
        </div>
    </div>
</x-app-layout>
