<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Comments - Bloggr</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
            <!-- Primary Navigation Menu -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="/index" class="flex items-center gap-3">
                                <svg class="h-6 w-6 text-gray-800" fill="currentColor" viewBox="0 0 48 48"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 6H42L36 24L42 42H6L12 24L6 6Z"></path>
                                </svg>
                                <h2 class="text-2xl font-bold tracking-tight">Bloggr</h2>
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                            <a href='/index'
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                Home
                            </a>

                            <a href="/following"
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                Following
                            </a>
                        </div>
                    </div>

                    <!-- Search Bar (Center) -->
                    <div class="hidden sm:flex flex-1 mx-8 items-center justify-center">
                        <form method="GET" class="w-full max-w-md">
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Search posts or users..."
                                    class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pl-4 pr-10 py-2 text-sm" />
                                <button type="submit"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="flex">
                        <a href="/post/create" class="flex items-center">
                            <button type="button"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Create Post
                            </button>
                        </a>

                        <!-- Settings Dropdown -->
                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false"
                                @close.stop="open = false">
                                <div @click="open = ! open">
                                    <button
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div>John Doe</div>

                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </div>

                                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-75"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="absolute z-50 mt-2 w-48 rounded-md shadow-lg ltr:origin-top-right rtl:origin-top-left end-0"
                                    style="display: none;" @click="open = false">
                                    <div class="rounded-md ring-1 ring-black ring-opacity-5 py-1 bg-white">
                                        <a href="/admin/dashboard"
                                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                            <span class="flex items-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                </svg>
                                                Admin Dashboard
                                            </span>
                                        </a>
                                        <div class="border-t border-gray-100"></div>
                                        <a href="/profile"
                                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                            Profile
                                        </a>

                                        <a href="/my-posts"
                                            class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                            My Posts
                                        </a>

                                        <!-- Authentication -->
                                        <form method="POST" action="/logout">
                                            @csrf
                                            <a href="/logout"
                                                onclick="event.preventDefault(); this.closest('form').submit();"
                                                class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                                Log Out
                                            </a>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hamburger -->
                        <div class="-me-2 flex items-center sm:hidden">
                            <button @click="open = ! open"
                                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
                <!-- Mobile Search -->
                <div class="px-4 py-3 border-t border-gray-200">
                    <form method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search posts or users..."
                                class="w-full rounded-full border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 pl-4 pr-10 py-2 text-sm" />
                            <button type="submit"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Responsive Settings Options -->
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="font-medium text-base text-gray-800">John Doe</div>
                        <div class="font-medium text-sm text-gray-500">john@example.com</div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <a href="/index"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            Home
                        </a>

                        <a href="/following"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            Following
                        </a>

                        <a href="/profile"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            Profile
                        </a>

                        <a href="/my-posts"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                            My Posts
                        </a>

                        <!-- Authentication -->
                        <form method="POST" action="/logout">
                            @csrf

                            <a href="/logout" onclick="event.preventDefault(); this.closest('form').submit();"
                                class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                                Log Out
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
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
                        <!-- Comment 1 -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    J
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@jane_smith"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            jane_smith
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        Great article! I learned a lot about Laravel 11. The new features are really
                                        exciting.
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Comment 2 -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    M
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@mike_johnson"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            mike_johnson
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        Can you make a tutorial on Laravel 11 advanced features? That would be awesome!
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Comment 3 - Reply -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    J
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@john_doe"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            john_doe
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                        <span
                                            class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded-full">Reply</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        <span class="text-indigo-600 font-medium">@jane_smith</span>
                                        Thank you! I'm glad you found it helpful.
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Comment 4 - Reply -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    M
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@mike_johnson"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            mike_johnson
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                        <span
                                            class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded-full">Reply</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        <span class="text-indigo-600 font-medium">@jane_smith</span>
                                        I agree! Laravel keeps getting better with each version.
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Comment 5 - Reply -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    J
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@john_doe"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            john_doe
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                        <span
                                            class="px-2 py-0.5 text-xs bg-blue-100 text-blue-700 rounded-full">Reply</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        <span class="text-indigo-600 font-medium">@mike_johnson</span>
                                        Sure! I'll work on that next. Stay tuned!
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- Comment 6 -->
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="flex items-start gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    J
                                </div>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-2">
                                        <a href="/@jane_smith"
                                            class="font-semibold text-sm text-gray-900 hover:text-indigo-600">
                                            jane_smith
                                        </a>
                                        <span class="text-xs text-gray-500">11 days ago</span>
                                    </div>

                                    <div class="text-sm text-gray-800 mb-3">
                                        The installation process is so much simpler now compared to older versions.
                                    </div>

                                    <div class="flex items-center gap-4 text-sm">
                                        <a href="/@john_doe/getting-started-with-laravel-11"
                                            class="text-indigo-600 hover:text-indigo-700 font-medium">
                                            View post: "Getting Started with Laravel 11"
                                        </a>
                                    </div>
                                </div>

                                <div class="flex-shrink-0">
                                    <button type="button"
                                        onclick="if(confirm('Are you sure you want to delete this comment?')) { alert('Comment deleted!'); }"
                                        class="px-3 py-1.5 bg-red-50 text-red-600 text-sm font-medium rounded-lg hover:bg-red-100 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
        </main>
    </div>
</body>

</html>
