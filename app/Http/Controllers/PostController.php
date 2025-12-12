<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME PUBBLICA
    | SOLO post accettati
    |--------------------------------------------------------------------------
    */
    public function publicIndex()
    {
        $posts = Post::where('is_accepted', true)
            ->latest()
            ->get();

        return view('posts.index', compact('posts'));
    }

    /*
    |--------------------------------------------------------------------------
    | LISTA PRIVATA (author / admin)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */
    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query = $request->query('query');

        $posts = Post::where('title', 'like', "%{$query}%")
            ->orWhere('content', 'like', "%{$query}%")
            ->latest()
            ->get();

        return view('posts.index', compact('posts'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('posts.create');
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'category' => 'required|max:100',
            'image'    => 'nullable|image|max:2048',
        ]);

        $path = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
        }

        Post::create([
            'title'       => $request->title,
            'content'     => $request->content,
            'category'    => $request->category,
            'image'       => $path,
            'user_id'     => Auth::id(),
            'is_accepted' => false, // IN ATTESA DI REVISIONE
        ]);

        return redirect()->route('posts.index')
            ->with('success', 'Post creato e inviato in revisione!');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title'    => 'required|max:255',
            'content'  => 'required',
            'category' => 'required|max:100',
            'image'    => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->file('image')->store('posts', 'public');
        }

        $post->update([
            'title'    => $request->title,
            'content'  => $request->content,
            'category' => $request->category,
            'is_accepted' => false, // torna in revisione
        ]);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post aggiornato!');
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post eliminato!');
    }
}
