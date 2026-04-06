<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
// user Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    // use AuthorizesRequests;

    // public function _construct()
    // {
    //     $this->authorizesResource(Post::class, 'post');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function index()
    {
        $posts = Post::with('user')
            ->latest()
            ->paginate(10);
        
        return view('posts.index', compact('posts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $post->update($request->only('title', 'content'));

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}
