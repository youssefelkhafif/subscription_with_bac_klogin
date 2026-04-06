<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Creator Dashboard
        </h2>
    </x-slot>

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        {{-- Success message --}}
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-5 py-3 text-sm font-medium">
            {{ session('success') }}
        </div>
        @endif

        {{-- New Post Form --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">Publish a New Post</h3>

            <form action="{{ route('creator.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-transparent outline-none transition"
                           placeholder="Your post title...">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="body" rows="5"
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-transparent outline-none transition resize-none"
                              placeholder="Write your post here...">{{ old('body') }}</textarea>
                    @error('body')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 outline-none transition">
                            <option value="free" {{ old('type') == 'free' ? 'selected' : '' }}>✓ Free</option>
                            <option value="paid" {{ old('type') == 'paid' ? 'selected' : '' }}>⭐ Premium (Paid)</option>
                        </select>
                        @error('type')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail <span class="text-gray-400">(optional)</span></label>
                        <input type="file" name="thumbnail" accept="image/*"
                               class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-medium hover:file:bg-indigo-100 cursor-pointer">
                        @error('thumbnail')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-xl transition text-sm">
                        Publish Post
                    </button>
                </div>
            </form>
        </div>

        {{-- My Posts --}}
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">My Posts ({{ $posts->count() }})</h3>

            @if($posts->isEmpty())
                <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-200">
                    <p class="text-gray-400">You haven't published anything yet.</p>
                </div>
            @else
            <div class="space-y-4">
                @foreach($posts as $post)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex gap-4 p-4 items-start">

                    @if($post->thumbnail)
                    <img src="{{ Storage::url($post->thumbnail) }}"
                         class="w-20 h-20 rounded-xl object-cover flex-shrink-0">
                    @else
                    <div class="w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14"/>
                        </svg>
                    </div>
                    @endif

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <h4 class="font-semibold text-gray-800 text-sm truncate">{{ $post->title }}</h4>
                            <span class="flex-shrink-0 text-xs font-medium px-2 py-0.5 rounded-full
                                {{ $post->type === 'paid' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                {{ $post->type === 'paid' ? '⭐ Premium' : '✓ Free' }}
                            </span>
                        </div>
                        <p class="text-gray-500 text-xs line-clamp-2">{{ $post->body }}</p>
                        <p class="text-gray-400 text-xs mt-2">{{ $post->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>

    </div>
</x-app-layout>