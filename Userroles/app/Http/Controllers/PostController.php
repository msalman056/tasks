<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(): View
    {
        if (Auth::user()->role === 'admin') {
            $posts = Post::with('user')->latest()->get();
        } else {
            $posts = Auth::user()->posts()->latest()->get();
        }

        return view('posts.index', compact('posts'));
    }

    public function create(): View
    {
        // dd('Reached Create Method');
        return view('posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'user_id' => Auth::id()
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }

    public function show(Post $post): View
    {
        // Allow viewing if user owns the post or is admin
        if (Auth::id() !== $post->user_id && Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post): View
    {
        // Only allow admin to edit
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only admins can edit posts.');
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        // Only allow admin to update
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only admins can update posts.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string'
        ]);

        $post->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        // Only allow admin to delete
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only admins can delete posts.');
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }
}
