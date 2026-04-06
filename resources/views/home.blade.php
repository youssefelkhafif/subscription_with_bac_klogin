<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Browse Content
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Subscription banner --}}
        @if(!$hasSubscription)
        <div class="mb-8 flex items-center justify-between bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl px-6 py-4 shadow-lg">
            <div>
                <p class="font-semibold text-lg">Unlock Premium Content</p>
                <p class="text-sm text-indigo-100">Subscribe to access all paid posts from our creators.</p>
            </div>
            <a href="{{ route('subscription') }}" class="bg-white text-indigo-600 font-semibold px-5 py-2 rounded-xl hover:bg-indigo-50 transition">
                Subscribe Now
            </a>
        </div>
        @else
        <div class="mb-8 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl px-6 py-4">
            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="font-medium">You have an active subscription — enjoy all content!</span>
        </div>
        @endif

        {{-- Posts grid --}}
        @if($posts->isEmpty())
            <p class="text-center text-gray-400 mt-20 text-lg">No posts available yet.</p>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">

                {{-- Thumbnail --}}
                @if($post->thumbnail)
                <img src="{{ Storage::url($post->thumbnail) }}" alt="{{ $post->title }}"
                     class="w-full h-44 object-cover">
                @else
                <div class="w-full h-44 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                    </svg>
                </div>
                @endif

                <div class="p-5">
                    {{-- Badge --}}
                    <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-full mb-3
                        {{ $post->type === 'paid' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                        {{ $post->type === 'paid' ? '⭐ Premium' : '✓ Free' }}
                    </span>

                    <h3 class="font-semibold text-gray-800 text-base mb-1 line-clamp-1">{{ $post->title }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-3 mb-4">{{ $post->body }}</p>

                    <div class="flex items-center gap-2 text-xs text-gray-400">
                        <div class="w-6 h-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs">
                            {{ strtoupper(substr($post->author->name, 0, 1)) }}
                        </div>
                        <span>{{ $post->author->name }}</span>
                        <span>·</span>
                        <span>{{ $post->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</x-app-layout>