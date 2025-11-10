@php
    $depth = $depth ?? 0;
    $isReply = $depth > 0;
    $commentUser = $users[$comment['user_id']];
    $createdAt = \Carbon\Carbon::parse($comment['created_at']);
@endphp

<div class="{{ $isReply ? 'py-2 ml-8 border-l-2 border-gray-100 pl-3' : 'py-4 mb-4' }}">
    <div class="flex {{ $isReply ? 'gap-2' : 'gap-3' }}">
        <!-- Avatar -->
        <div class="flex-shrink-0">
            @if ($commentUser['image'])
                <img src="{{ $commentUser['image'] }}" alt="{{ $commentUser['name'] }}"
                    class="{{ $isReply ? 'w-8 h-8' : 'w-10 h-10' }} rounded-full object-cover">
            @else
                <div
                    class="{{ $isReply ? 'w-8 h-8' : 'w-10 h-10' }} rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-semibold {{ $isReply ? 'text-xs' : 'text-sm' }}">
                    {{ substr($commentUser['name'], 0, 1) }}
                </div>
            @endif
        </div>

        <!-- Comment Content -->
        <div class="flex-1 min-w-0">
            <!-- Author & Time -->
            <div class="flex items-center gap-2 mb-1">
                <a href="/{{ '@' . $commentUser['username'] }}"
                    class="font-semibold text-sm text-gray-900 hover:text-gray-700">
                    {{ '@' . $commentUser['username'] }}
                </a>
                <span class="text-xs text-gray-500">
                    {{ $createdAt->diffForHumans() }}
                </span>
            </div>

            <!-- Comment Body -->
            <div class="text-sm text-gray-800 leading-relaxed">
                {{ $comment['body'] }}
            </div>

            <!-- Actions & Reply Form (Only for parent comments) -->
            @if (!$isReply && count($comment['replies']) > 0)
                <div x-data="{ showReplies: true }">
                    <!-- Toggle Replies Button -->
                    <div class="flex items-center gap-4 mt-2">
                        <button type="button" @click="showReplies = !showReplies"
                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 uppercase flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4 transition-transform"
                                :class="{ 'rotate-180': !showReplies }">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                            <span x-text="showReplies ? 'Hide' : 'Show'"></span>
                            {{ count($comment['replies']) }} {{ Str::plural('Reply', count($comment['replies'])) }}
                        </button>
                    </div>

                    <!-- Replies -->
                    <div x-show="showReplies" class="mt-3 space-y-2">
                        @foreach ($comment['replies'] as $reply)
                            @include('post.partials.comment', [
                                'comment' => $reply,
                                'users' => $users,
                                'depth' => 1,
                            ])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
