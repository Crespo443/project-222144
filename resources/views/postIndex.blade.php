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
                                class="inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out">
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
                                        {{-- <a href="/admin/dashboard"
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
                                        </a> --}}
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
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-indigo-400 text-start text-base font-medium text-indigo-700 bg-indigo-50 focus:outline-none focus:text-indigo-800 focus:bg-indigo-100 focus:border-indigo-700 transition duration-150 ease-in-out">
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
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-4 text-gray-900">
                            <div class="flex flex-wrap gap-2">
                                <a href="/index"
                                    class="px-4 py-2 rounded-full text-sm font-medium bg-indigo-600 text-white">
                                    All
                                </a>
                                <a href="/index?category=technology"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Technology
                                </a>
                                <a href="/index?category=health"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Health
                                </a>
                                <a href="/index?category=science"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Science
                                </a>
                                <a href="/index?category=sports"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Sports
                                </a>
                                <a href="/index?category=politics"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Politics
                                </a>
                                <a href="/index?category=entertainment"
                                    class="px-4 py-2 rounded-full text-sm font-medium hover:bg-gray-100 text-gray-700">
                                    Entertainment
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 text-gray-900">
                        <!-- Post 1 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                        <div>
                                            <a href="/@john_doe" class="font-semibold hover:underline text-sm">John
                                                Doe</a>
                                        </div>
                                    </div>

                                    <a href="/@john_doe/mypost/getting-started-with-laravel-11" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">Getting Started with
                                            Laravel 11
                                        </h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            Learn the basics of Laravel 11 and how to build modern web applications with
                                            the
                                            latest features. Laravel 11 brings new features and improvements that make
                                            development faster and more enjoyable.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 01, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Technology</span>
                                    </div>
                                </div>

                                <a href="/@john_doe/mypost/getting-started-with-laravel-11" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="Getting Started with Laravel 11"
                                        class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>

                        <!-- Post 2 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                        <div>
                                            <a href="/@jane_smith" class="font-semibold hover:underline text-sm">Jane
                                                Smith</a>
                                        </div>
                                    </div>

                                    <a href="/@jane_smith/10-tips-for-better-health" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">10 Tips for Better
                                            Health</h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            Discover simple yet effective ways to improve your overall health and
                                            wellness. From
                                            nutrition to exercise, these tips will help you live a healthier lifestyle.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 02, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Health</span>
                                    </div>
                                </div>

                                <a href="/@jane_smith/10-tips-for-better-health" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="10 Tips for Better Health" class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>

                        <!-- Post 3 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            M
                                        </div>
                                        <div>
                                            <a href="/@mike_johnson"
                                                class="font-semibold hover:underline text-sm">Mike
                                                Johnson</a>
                                        </div>
                                    </div>

                                    <a href="/@mike_johnson/the-future-of-space-exploration" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">The Future of Space
                                            Exploration
                                        </h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            Exploring the latest developments in space technology and what they mean for
                                            humanity. From Mars missions to new telescope discoveries, the future looks
                                            bright.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 03, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Science</span>
                                    </div>
                                </div>

                                <a href="/@mike_johnson/the-future-of-space-exploration" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="The Future of Space Exploration"
                                        class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>

                        <!-- Post 4 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                        <div>
                                            <a href="/@john_doe" class="font-semibold hover:underline text-sm">John
                                                Doe</a>
                                        </div>
                                    </div>

                                    <a href="/@john_doe/world-cup-2026-what-to-expect" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">World Cup 2026: What
                                            to Expect
                                        </h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            A preview of the upcoming World Cup with predictions and key players to
                                            watch. The
                                            tournament promises to be one of the most exciting in recent history.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 04, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Sports</span>
                                    </div>
                                </div>

                                <a href="/@john_doe/world-cup-2026-what-to-expect" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="World Cup 2026: What to Expect"
                                        class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>

                        <!-- Post 5 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            J
                                        </div>
                                        <div>
                                            <a href="/@jane_smith" class="font-semibold hover:underline text-sm">Jane
                                                Smith</a>
                                        </div>
                                    </div>

                                    <a href="/@jane_smith/understanding-modern-politics" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">Understanding Modern
                                            Politics
                                        </h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            An in-depth look at the political landscape and how it affects our daily
                                            lives.
                                            Understanding politics is crucial for informed citizenship.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 05, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Politics</span>
                                    </div>
                                </div>

                                <a href="/@jane_smith/understanding-modern-politics" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="Understanding Modern Politics" class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>

                        <!-- Post 6 -->
                        <article class="bg-white rounded-lg shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                            <div class="flex gap-6">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold text-sm">
                                            M
                                        </div>
                                        <div>
                                            <a href="/@mike_johnson"
                                                class="font-semibold hover:underline text-sm">Mike
                                                Johnson</a>
                                        </div>
                                    </div>

                                    <a href="/@mike_johnson/top-movies-to-watch-this-year" class="block group">
                                        <h2 class="text-xl font-bold mb-2 group-hover:underline">Top Movies to Watch
                                            This Year
                                        </h2>
                                        <p class="text-gray-600 mb-3 line-clamp-2">
                                            Our picks for the best movies of 2025 that you absolutely cannot miss. From
                                            blockbusters to indie films, there is something for everyone.
                                        </p>
                                    </a>

                                    <div class="flex items-center gap-4 text-sm text-gray-500">
                                        <time>Nov 06, 2025</time>
                                        <span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Entertainment</span>
                                    </div>
                                </div>

                                <a href="/@mike_johnson/top-movies-to-watch-this-year" class="flex-shrink-0">
                                    <img src="https://cdn.britannica.com/45/5645-050-B9EC0205/head-treasure-flower-disk-flowers-inflorescence-ray.jpg"
                                        alt="Top Movies to Watch This Year" class="w-32 h-32 object-cover rounded-lg">
                                </a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
