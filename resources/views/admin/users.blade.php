@php
    // Static users data
    $users = [
        [
            'id' => 1,
            'name' => 'John Doe',
            'username' => 'john_doe',
            'email' => 'john@example.com',
            'image' => null,
            'role' => 'admin',
            'posts_count' => 2,
            'followers_count' => 245,
            'following_count' => 89,
            'created_at' => '2024-01-15 10:00:00',
        ],
        [
            'id' => 2,
            'name' => 'Jane Smith',
            'username' => 'jane_smith',
            'email' => 'jane@example.com',
            'image' => null,
            'role' => 'user',
            'posts_count' => 2,
            'followers_count' => 180,
            'following_count' => 120,
            'created_at' => '2024-02-20 14:30:00',
        ],
        [
            'id' => 3,
            'name' => 'Mike Johnson',
            'username' => 'mike_johnson',
            'email' => 'mike@example.com',
            'image' => null,
            'role' => 'user',
            'posts_count' => 2,
            'followers_count' => 320,
            'following_count' => 95,
            'created_at' => '2024-03-10 09:15:00',
        ],
    ];
@endphp

<x-app-layout>
    <div x-data="{}" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Users</h1>
                    <p class="text-gray-600 mt-1">View and manage all registered users</p>
                </div>
                <a href="/admin/dashboard"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium">
                    ← Back to Dashboard
                </a>
            </div>

            @if (session('status'))
                <x-toast-notification type="success" :message="session('status')" />
            @endif

            @if (session('error'))
                <x-toast-notification type="error" :message="session('error')" />
            @endif

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                User
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Stats
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Joined
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if ($user['image'])
                                            <img src="{{ $user['image'] }}" alt="{{ $user['name'] }}"
                                                class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                                {{ substr($user['name'], 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="/{{ '@' . $user['username'] }}"
                                                class="text-sm font-medium text-gray-900 hover:text-indigo-600">
                                                {{ $user['name'] }}
                                            </a>
                                            <p class="text-sm text-gray-500">&#64;{{ $user['username'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user['email'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $user['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($user['role']) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="flex gap-3">
                                        <span title="Posts">📝 {{ $user['posts_count'] }}</span>
                                        <span title="Followers">👥 {{ $user['followers_count'] }}</span>
                                        <span title="Following">➡️ {{ $user['following_count'] }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($user['created_at'])->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex items-center gap-3">
                                        <a href="/{{ '@' . $user['username'] }}"
                                            class="text-indigo-600 hover:text-indigo-900 hover:underline cursor-pointer">
                                            View
                                        </a>
                                        @if ($user['role'] !== 'admin')
                                            <button type="button"
                                                onclick="if(confirm('Are you sure you want to delete this user?')) { alert('User {{ $user['name'] }} deleted!'); }"
                                                class="text-red-600 hover:text-red-900 hover:underline cursor-pointer">
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
