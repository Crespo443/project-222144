@php
    // Static users
    $users = [
        1 => ['id' => 1, 'username' => 'john_doe', 'name' => 'John Doe', 'image' => null],
        2 => ['id' => 2, 'username' => 'jane_smith', 'name' => 'Jane Smith', 'image' => null],
        3 => ['id' => 3, 'username' => 'mike_johnson', 'name' => 'Mike Johnson', 'image' => null],
    ];

    // Static posts (for reference)
    $posts = [
        1 => [
            'id' => 1,
            'title' => 'Getting Started with Laravel 11',
            'slug' => 'getting-started-with-laravel-11',
            'user_id' => 1,
        ],
        2 => [
            'id' => 2,
            'title' => '10 Tips for Better Health',
            'slug' => '10-tips-for-better-health',
            'user_id' => 2,
        ],
        3 => [
            'id' => 3,
            'title' => 'The Future of Space Exploration',
            'slug' => 'the-future-of-space-exploration',
            'user_id' => 3,
        ],
    ];

    // Static comments data (including parent and replies)
    $allComments = [
        [
            'id' => 1,
            'post_id' => 1,
            'user_id' => 2,
            'parent_id' => null,
            'body' => 'Great article! I learned a lot about Laravel 11. The new features are really exciting.',
            'created_at' => '2025-11-01 11:00:00',
        ],
        [
            'id' => 2,
            'post_id' => 1,
            'user_id' => 3,
            'parent_id' => null,
            'body' => 'Can you make a tutorial on Laravel 11 advanced features? That would be awesome!',
            'created_at' => '2025-11-01 14:00:00',
        ],
        [
            'id' => 3,
            'post_id' => 1,
            'user_id' => 1,
            'parent_id' => 1,
            'body' => 'Thank you! I\'m glad you found it helpful.',
            'created_at' => '2025-11-01 12:00:00',
        ],
        [
            'id' => 4,
            'post_id' => 1,
            'user_id' => 3,
            'parent_id' => 1,
            'body' => 'I agree! Laravel keeps getting better with each version.',
            'created_at' => '2025-11-01 13:00:00',
        ],
        [
            'id' => 5,
            'post_id' => 1,
            'user_id' => 1,
            'parent_id' => 2,
            'body' => 'Sure! I\'ll work on that next. Stay tuned!',
            'created_at' => '2025-11-01 15:00:00',
        ],
        [
            'id' => 6,
            'post_id' => 1,
            'user_id' => 2,
            'parent_id' => null,
            'body' => 'The installation process is so much simpler now compared to older versions.',
            'created_at' => '2025-11-01 16:00:00',
        ],
        [
            'id' => 7,
            'post_id' => 2,
            'user_id' => 1,
            'parent_id' => null,
            'body' => 'These health tips are very practical. Thank you for sharing!',
            'created_at' => '2025-11-02 12:00:00',
        ],
        [
            'id' => 8,
            'post_id' => 2,
            'user_id' => 3,
            'parent_id' => null,
            'body' => 'I started following tip #5 and already feeling better!',
            'created_at' => '2025-11-02 14:30:00',
        ],
        [
            'id' => 9,
            'post_id' => 3,
            'user_id' => 2,
            'parent_id' => null,
            'body' => 'Space exploration is fascinating! Can\'t wait to see what happens next.',
            'created_at' => '2025-11-03 13:00:00',
        ],
        [
            'id' => 10,
            'post_id' => 3,
            'user_id' => 1,
            'parent_id' => 9,
            'body' => 'Same here! The Mars mission is especially exciting.',
            'created_at' => '2025-11-03 15:00:00',
        ],
    ];

    $comments = $allComments;
@endphp

<x-app-layout>
    <div x-data="{}" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Comments</h1>
                    <p class="text-gray-600 mt-1">View and moderate all comments</p>
                </div>
                <a href="/admin/dashboard"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    ← Back to Dashboard
                </a>
            </div>

            <!-- Comments List -->
            <div class="space-y-4">
                @forelse ($comments as $comment)
                    @php
                        $commentUser = $users[$comment['user_id']];
                        $commentPost = $posts[$comment['post_id']];
                        $commentPostUser = $users[$commentPost['user_id']];
                        $parentComment = $comment['parent_id']
                            ? collect($allComments)->firstWhere('id', $comment['parent_id'])
                            : null;
                        $parentUser = $parentComment ? $users[$parentComment['user_id']] : null;
                        $createdAt = \Carbon\Carbon::parse($comment['created_at']);
                    @endphp
                    <div class="bg-white rounded-lg shadow-sm p-6">
                        <div class="flex items-start gap-4">
                            <!-- User Avatar -->
                            @if ($commentUser['image'])
                                <img src="{{ $commentUser['image'] }}" alt="{{ $commentUser['name'] }}"
                                    class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    {{ substr($commentUser['name'], 0, 1) }}
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <!-- Comment Header -->
                                <div class="flex items-center gap-2 mb-2">
                                    <a href="/{{ '@' . $commentUser['username'] }}"
                                        class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                        {{ $commentUser['username'] }}
                                    </a>
                                    <span class="text-xs text-gray-500">
                                        {{ $createdAt->diffForHumans() }}
                                    </span>
                                    @if ($comment['parent_id'])
                                        <span
                                            class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded-full">Reply</span>
                                    @endif
                                </div>

                                <!-- Comment Body -->
                                <div class="text-sm text-gray-800 mb-3">
                                    @if ($comment['parent_id'] && $parentUser)
                                        <span class="text-indigo-600 font-medium">
                                            &#64;{{ $parentUser['username'] }}
                                        </span>
                                    @endif
                                    {{ $comment['body'] }}
                                </div>

                                <!-- Comment Meta -->
                                <div class="flex items-center gap-4 text-sm">
                                    <a href="/{{ '@' . $commentPostUser['username'] }}/{{ $commentPost['slug'] }}"
                                        class="text-indigo-600 hover:text-indigo-700 font-medium">
                                        View post: "{{ Str::limit($commentPost['title'], 50) }}"
                                    </a>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex-shrink-0">
                                <button type="button"
                                    onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                    class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-lg shadow-sm p-8 text-center text-gray-500">
                        No comments found.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
