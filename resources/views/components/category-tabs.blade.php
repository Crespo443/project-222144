@php
    $categories = [
        ['id' => 1, 'name' => 'Technology', 'slug' => 'technology'],
        ['id' => 2, 'name' => 'Health', 'slug' => 'health'],
        ['id' => 3, 'name' => 'Science', 'slug' => 'science'],
        ['id' => 4, 'name' => 'Sports', 'slug' => 'sports'],
        ['id' => 5, 'name' => 'Politics', 'slug' => 'politics'],
        ['id' => 6, 'name' => 'Entertainment', 'slug' => 'entertainment'],
    ];

    $currentCategory = request('category');
@endphp

<ul class="flex flex-wrap text-sm font-medium text-center text-gray-500 dark:text-gray-400 justify-center">
    <li class="me-2">
        <a href="/index"
            class="inline-block px-4 py-2 rounded-lg {{ !$currentCategory
                ? 'text-white bg-blue-600 active'
                : 'hover:text-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 dark:hover:text-white transition-colors duration-200' }}">
            All
        </a>
    </li>
    @foreach ($categories as $category)
        <li class="me-2">
            <a href="/index?category={{ $category['slug'] }}"
                class="inline-block px-4 py-2 rounded-lg {{ $currentCategory == $category['slug']
                    ? 'text-white bg-blue-600 active'
                    : 'hover:text-gray-900 hover:bg-gray-100 dark:hover:bg-gray-800 dark:hover:text-white transition-colors duration-200' }}">
                {{ $category['name'] }}
            </a>
        </li>
    @endforeach
</ul>
