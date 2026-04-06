<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = Subscription::all();
        $activeSubscription = Auth::user()
            ->subscriptions()
            ->wherePivot('ends_at', '>=', now())
            ->first();

        return view('subscription', compact('subscriptions', 'activeSubscription'));
    }

    // User subscribes to a plan


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subscription_id' => ['required', 'exists:subscriptions,id'],
        ]);

        $plan = Subscription::findOrFail($request->subscription_id);

        // Attach the subscription with start and end dates
        Auth::user()->subscriptions()->attach($plan->id, [
            'starts_at' => now(),
            'ends_at'   => now()->addDays($plan->duration_days),
        ]);

        return redirect()->route('subscription')->with('success', 'You are now subscribed!');
    }
    /**
     * Display the specified resource.
     */
    public function show(Subscription $subscription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subscription $subscription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subscription $subscription)
    {
        //
    }
}
