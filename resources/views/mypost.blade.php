<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-display bg-background-light dark:bg-background-dark antialiased">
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
            <div class="py-4">
                <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                        <h1 class="text-2xl mb-4">Getting Started with Laravel 11</h1>

                        <!-- User Info -->
                        <div class="flex gap-4">
                            <div class="flex-shrink-0">
                                <div
                                    class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                    J
                                </div>
                            </div>
                            <div>
                                <div>
                                    <a href="/@john_doe" class="hover:underline font-semibold">
                                        John Doe
                                    </a>
                                </div>

                                <div class="flex gap-2 text-sm text-gray-500">
                                    3 min read

                                    Nov 01, 2025
                                </div>
                            </div>
                        </div>
                        <!-- User Info -->

                        <div class="py-4 mt-8 border-t border-b border-gray-200">
                            <div class="flex gap-3">
                                <a href="/post/getting-started-with-laravel-11"
                                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Edit Post
                                </a>
                                <form method='post' action="/post/1">
                                    @csrf
                                    @method('Delete')
                                    <button type="submit" onclick="alert('Delete Succesfully')"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        Delete Post
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="mt-8">
                            <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                alt="Getting Started with Laravel 11" class="w-full rounded-lg">

                            <div class="mt-4 text-gray-700 leading-relaxed">
                                Learn the basics of Laravel 11 and how to build modern web applications with the latest
                                features. Laravel 11 brings new features and improvements that make development faster
                                and more
                                enjoyable. This comprehensive guide will walk you through everything you need to know to
                                get
                                started with Laravel 11.
                            </div>
                        </div>

                        <div class="mt-8">
                            <span class="px-4 py-2 bg-gray-200 rounded-2xl text-sm">
                                Technology
                            </span>
                        </div>

                        <!-- Claps Section -->
                        <div class="mt-8 py-4 border-t border-gray-200" x-data="{ clapped: false, clapsCount: 42 }">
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
                                <h2 class="text-xl font-semibold">6 Comments</h2>
                            </div>

                            <div class="mb-8">
                                <form method="POST" action="/post/getting-started-with-laravel-11/comments"
                                    class="flex gap-4">
                                    @csrf
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold">
                                            J
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <textarea name="body" rows="4" placeholder="Add a comment..."
                                            class="w-full border-2 border-gray-200 rounded-lg focus:border-indigo-500 focus:ring-0 px-4 py-3"></textarea>

                                        <div class="flex gap-2 mt-3">
                                            <button type="submit" onclick="alert('Comment Submmited')"
                                                class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-full hover:bg-indigo-700">
                                                Comment
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Comment 1 -->
                            <div class="py-6 border-t border-gray-100">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <a href="/@jane_smith" class="font-semibold hover:underline">Jane
                                                Smith</a>
                                            <span class="text-sm text-gray-500">Nov 01, 2025</span>
                                        </div>
                                        <p class="text-gray-700 mb-3">
                                            Great article! I learned a lot about Laravel 11. The new features are really
                                            exciting.
                                        </p>

                                        <!-- Reply 1 to Comment 1 -->
                                        <div class="ml-8 mt-4 flex gap-4 border-l-2 border-gray-200 pl-4">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-xs">
                                                    J
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <a href="/@john_doe"
                                                        class="font-semibold hover:underline text-sm">John
                                                        Doe</a>
                                                    <span class="text-xs text-gray-500">Nov 01, 2025</span>
                                                </div>
                                                <p class="text-gray-700 text-sm">
                                                    Thank you! I'm glad you found it helpful.
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Reply 2 to Comment 1 -->
                                        <div class="ml-8 mt-4 flex gap-4 border-l-2 border-gray-200 pl-4">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-xs">
                                                    M
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <a href="/@mike_johnson"
                                                        class="font-semibold hover:underline text-sm">Mike
                                                        Johnson</a>
                                                    <span class="text-xs text-gray-500">Nov 01, 2025</span>
                                                </div>
                                                <p class="text-gray-700 text-sm">
                                                    I agree! Laravel keeps getting better with each version.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Comment 2 -->
                            <div class="py-6 border-t border-gray-100">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            M
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <a href="/@mike_johnson" class="font-semibold hover:underline">Mike
                                                Johnson</a>
                                            <span class="text-sm text-gray-500">Nov 01, 2025</span>
                                        </div>
                                        <p class="text-gray-700 mb-3">
                                            Can you make a tutorial on Laravel 11 advanced features? That would be
                                            awesome!
                                        </p>

                                        <!-- Reply 1 to Comment 2 -->
                                        <div class="ml-8 mt-4 flex gap-4 border-l-2 border-gray-200 pl-4">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-xs">
                                                    J
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-2">
                                                    <a href="/@john_doe"
                                                        class="font-semibold hover:underline text-sm">John
                                                        Doe</a>
                                                    <span class="text-xs text-gray-500">Nov 01, 2025</span>
                                                </div>
                                                <p class="text-gray-700 text-sm">
                                                    Sure! I'll work on that next. Stay tuned!
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Comment 3 -->
                            <div class="py-6 border-t border-gray-100">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-2">
                                            <a href="/@jane_smith" class="font-semibold hover:underline">Jane
                                                Smith</a>
                                            <span class="text-sm text-gray-500">Nov 01, 2025</span>
                                        </div>
                                        <p class="text-gray-700">
                                            The installation process is so much simpler now compared to older versions.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Comments Section -->
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
