<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{

    public function index()
    {$posts = Post::with(['user', 'comments.user'])->get();


        return view('posts.index', compact('posts'));
        // $posts = Post::with(['user', 'comments.user'])->get(); 
    // return view('posts.index', compact('posts'));
    }

public function create()
{
    return view('posts.create');
}

public function store(Request $request)
{

    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
    ]);

    auth()->user()->posts()->create($request->only('title', 'body'));

    return redirect()->route('posts.index')->with('success', 'Post created successfully.');
}

public function edit(Post $post)
{
    return view('posts.edit', compact('post'));
}

public function update(Request $request, Post $post)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
    ]);

    $post->update($request->all());

    return redirect()->route('posts.show', $post);
}

public function show(Post $post)
{
    return view('posts.show', compact('post'));
}

public function destroy(Post $post)
{
    $post->delete();

    return redirect()->route('posts.index');
}

}
