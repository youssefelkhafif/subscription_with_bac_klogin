<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                @php
                    $user = Auth::user();
                @endphp
                    @if ( $user->creator == "creator")
                        <div class="flex flex-col gap-3">
                            <a class="text-green-500"  href="{{ route('creator') }}">home for creator</a>
                        <a href="{{ route('participant') }}">home r</a>
                        </div>

                    @else
                        <a href="{{ route('participant') }}">home</a>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
