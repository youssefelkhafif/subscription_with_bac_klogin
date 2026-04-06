<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function indexcreator()
    {
        $posts = Post::where('user_id', Auth::user()->id) 
                     ->latest()
                     ->get();

        return view('creator', compact('posts'));
    }

    public function indexParticipant()
    {
        $user = Auth::user(); // ✅ removed ->id, you need the full user object
        $hasSubscription = $user->hasActiveSubscription();

        $posts = Post::with('author')
            ->when(!$hasSubscription, fn($q) => $q->where('type', 'free'))
            ->latest()
            ->get();

        return view('home', compact('posts', 'hasSubscription'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'body'      => 'required|string',
            'type'      => 'required|in:free,paid',
            'thumbnail' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $data['user_id'] = Auth::user()->id;
        Post::create($data);

        return redirect()->route('creator')->with('success', 'Post published!');
    }
}