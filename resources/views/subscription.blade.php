<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Subscription Plans
        </h2>
    </x-slot>

    <div class="py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Success message --}}
        @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 rounded-xl px-5 py-3 text-sm font-medium">
            {{ session('success') }}
        </div>
        @endif

        {{-- Active subscription banner --}}
        @subscribed
        <div class="mb-8 bg-indigo-50 border border-indigo-200 rounded-2xl px-6 py-4 flex items-center justify-between">
            <div>
                <p class="font-semibold text-indigo-800">Active Plan: {{ $activeSubscription->name }}</p>
                <p class="text-sm text-indigo-500 mt-0.5">
                    Expires on {{ \Carbon\Carbon::parse($activeSubscription->pivot->ends_at)->format('M d, Y') }}
                </p>
            </div>
            <span class="bg-indigo-600 text-white text-xs font-semibold px-3 py-1.5 rounded-full">Active</span>
        </div>
        @endsubscribed

        {{-- No subscription banner --}}
        @notsubscribed
        <div class="mb-8 flex items-center justify-between bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-2xl px-6 py-4 shadow-lg">
            <div>
                <p class="font-semibold text-lg">You don't have an active subscription</p>
                <p class="text-sm text-indigo-100">Pick a plan below to unlock all premium content.</p>
            </div>
        </div>
        @endnotsubscribed

        {{-- Plans grid --}}
        @if($subscriptions->isEmpty())
            <p class="text-center text-gray-400 mt-20 text-lg">No subscription plans available yet.</p>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($subscriptions as $plan)

            @php $isActive = $activeSubscription && $activeSubscription->id === $plan->id; @endphp

            <div class="bg-white rounded-2xl border {{ $isActive ? 'border-indigo-400 ring-2 ring-indigo-300' : 'border-gray-100' }} shadow-sm p-6 flex flex-col justify-between">

                <div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $plan->name }}</h3>
                    <p class="text-sm text-gray-400 mb-4">{{ $plan->duration_days }} days access</p>

                    <div class="text-3xl font-extrabold text-indigo-600 mb-6">
                        ${{ number_format($plan->price, 2) }}
                    </div>

                    <ul class="space-y-2 text-sm text-gray-600 mb-6">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Access to all free content
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Access to all premium content
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ $plan->duration_days }} days validity
                        </li>
                    </ul>
                </div>

                @if($isActive)
                    <button disabled
                            class="w-full text-center bg-indigo-100 text-indigo-400 font-semibold py-2.5 rounded-xl cursor-not-allowed text-sm">
                        Current Plan
                    </button>
                @else
                    @notsubscribed
                    <form action="{{ route('subscription.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="subscription_id" value="{{ $plan->id }}">
                        <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl transition text-sm">
                            Subscribe Now
                        </button>
                    </form>
                    @endnotsubscribed

                    @subscribed
                    <button disabled
                            class="w-full text-center bg-gray-100 text-gray-400 font-semibold py-2.5 rounded-xl cursor-not-allowed text-sm">
                        Already Subscribed
                    </button>
                    @endsubscribed
                @endif

            </div>
            @endforeach
        </div>
        @endif

    </div>
</x-app-layout>