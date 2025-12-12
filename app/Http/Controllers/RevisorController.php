<?php

namespace App\Http\Controllers;

use App\Models\Post;

class RevisorController extends Controller
{
    public function dashboard()
    {
        $posts = Post::whereNull('is_accepted')->latest()->get();

        return view('revisor.dashboard', compact('posts'));
    }

    public function accept(Post $post)
    {
        $post->update(['is_accepted' => true]);

        return redirect()->back()->with('success', 'Post accettato');
    }

    public function reject(Post $post)
    {
        $post->update(['is_accepted' => false]);

        return redirect()->back()->with('success', 'Post rifiutato');
    }
}
