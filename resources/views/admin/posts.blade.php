@php
    $allPosts = [
        [
            'id' => 1,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Getting Started with Laravel 11',
            'slug' => 'getting-started-with-laravel-11',
            'content' =>
                'Learn the basics of Laravel 11 and how to build modern web applications with the latest features.',
            'category_id' => 1,
            'user_id' => 1,
            'published_at' => '2025-11-01 10:00:00',
            'created_at' => '2025-11-01 09:00:00',
            'claps_count' => 42,
            'comments_count' => 7,
        ],
        [
            'id' => 2,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => '10 Tips for Better Health',
            'slug' => '10-tips-for-better-health',
            'content' => 'Discover simple yet effective ways to improve your overall health and wellness.',
            'category_id' => 2,
            'user_id' => 2,
            'published_at' => '2025-11-02 11:00:00',
            'created_at' => '2025-11-02 10:00:00',
            'claps_count' => 35,
            'comments_count' => 5,
        ],
        [
            'id' => 3,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'The Future of Space Exploration',
            'slug' => 'the-future-of-space-exploration',
            'content' => 'Exploring the latest developments in space technology and what they mean for humanity.',
            'category_id' => 3,
            'user_id' => 3,
            'published_at' => '2025-11-03 12:00:00',
            'created_at' => '2025-11-03 11:00:00',
            'claps_count' => 58,
            'comments_count' => 12,
        ],
        [
            'id' => 4,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'World Cup 2026: What to Expect',
            'slug' => 'world-cup-2026-what-to-expect',
            'content' => 'A preview of the upcoming World Cup with predictions and key players to watch.',
            'category_id' => 4,
            'user_id' => 1,
            'published_at' => '2025-11-04 13:00:00',
            'created_at' => '2025-11-04 12:00:00',
            'claps_count' => 28,
            'comments_count' => 8,
        ],
        [
            'id' => 5,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Understanding Modern Politics',
            'slug' => 'understanding-modern-politics',
            'content' => 'An in-depth look at the political landscape and how it affects our daily lives.',
            'category_id' => 5,
            'user_id' => 2,
            'published_at' => '2025-11-05 14:00:00',
            'created_at' => '2025-11-05 13:00:00',
            'claps_count' => 19,
            'comments_count' => 3,
        ],
        [
            'id' => 6,
            'image' =>
                'https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg',
            'title' => 'Top Movies to Watch This Year',
            'slug' => 'top-movies-to-watch-this-year',
            'content' => 'Our picks for the best movies of 2025 that you absolutely cannot miss.',
            'category_id' => 6,
            'user_id' => 3,
            'published_at' => '2025-11-06 15:00:00',
            'created_at' => '2025-11-06 14:00:00',
            'claps_count' => 47,
            'comments_count' => 15,
        ],
    ];

    // Static users
    $users = [
        1 => ['id' => 1, 'username' => 'john_doe', 'name' => 'John Doe'],
        2 => ['id' => 2, 'username' => 'jane_smith', 'name' => 'Jane Smith'],
        3 => ['id' => 3, 'username' => 'mike_johnson', 'name' => 'Mike Johnson'],
    ];

    // Static categories
    $categories = [
        1 => ['id' => 1, 'name' => 'Technology'],
        2 => ['id' => 2, 'name' => 'Health'],
        3 => ['id' => 3, 'name' => 'Science'],
        4 => ['id' => 4, 'name' => 'Sports'],
        5 => ['id' => 5, 'name' => 'Politics'],
        6 => ['id' => 6, 'name' => 'Entertainment'],
    ];

    $posts = $allPosts;
@endphp

<x-app-layout>
    <div x-data="{}" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Posts</h1>
                    <p class="text-gray-600 mt-1">View and manage all articles</p>
                </div>
                <a href="/admin/dashboard"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    ← Back to Dashboard
                </a>
            </div>

            @if (session('status'))
                <x-toast-notification type="success" :message="session('status')" />
            @endif

            <!-- Posts Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Post
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Author
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stats
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($posts as $post)
                            @php
                                $postUser = $users[$post['user_id']];
                                $postCategory = $categories[$post['category_id']];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-start gap-3">
                                        @if ($post['image'])
                                            <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}"
                                                class="w-16 h-16 object-cover rounded">
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <a href="/{{ '@' . $postUser['username'] }}/{{ $post['slug'] }}"
                                                class="text-sm font-medium text-gray-900 hover:text-indigo-600 line-clamp-2">
                                                {{ $post['title'] }}
                                            </a>
                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ \Carbon\Carbon::parse($post['created_at'])->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="/{{ '@' . $postUser['username'] }}"
                                        class="text-sm text-gray-900 hover:text-indigo-600">
                                        {{ $postUser['name'] }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded-full">
                                        {{ $postCategory['name'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $post['published_at'] ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $post['published_at'] ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex gap-3">
                                        <span title="Claps">👏 {{ $post['claps_count'] }}</span>
                                        <span title="Comments">💬 {{ $post['comments_count'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center gap-3">
                                        <a href="/{{ '@' . $postUser['username'] }}/{{ $post['slug'] }}"
                                            class="text-indigo-600 hover:text-indigo-900 hover:underline cursor-pointer">
                                            View
                                        </a>
                                        <button type="button"
                                            onclick="if(confirm('Are you sure you want to delete this post?')) { alert('Post {{ $post['title'] }} deleted!'); }"
                                            class="text-red-600 hover:text-red-900 hover:underline cursor-pointer">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No posts found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
