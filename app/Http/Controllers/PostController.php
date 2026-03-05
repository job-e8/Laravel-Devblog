<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();

        return view('posts.index', ['posts' => $posts]);
    }

    public function blogs(Request $request)
    {
        $order = $request->query('order', 'desc');

        $posts = Post::orderBy('id', $order)->get();

        return view('blogs', ['posts' => $posts, 'order' => $order]);
    }

    public function create()
    {
        return view('posts.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'image' => 'required | image|max:10000',
        ]);

        $post = new Post();
        $post->title = $request->get(key: 'title');
        $post->body = $request->get(key: 'body');

        $path = $request->file('image')->store('posts', 'public');

        $post->image = $path;
        $post->save();

        return redirect()->route('posts.index')->with('success', 'Post aangemaakt!');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);

        return view('posts.edit', ['post' => $post]);
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', ['post' => $post]);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'image' => 'image|max:10000',
        ]);

        $post = Post::findOrFail($id);
        $post->title = $request->get(key: 'title');
        $post->body = $request->get(key: 'body');

        if ($request->file('image')) {
            $path = $request->file('image')->store('posts', 'public');

            $post->image = $path;
        }

        $post->save();

        return redirect()->route('posts.index')->with('success', 'Post bewerkt!');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post verwijderd!');
    }

    public function like(Post $post)
    {
        // Increment likes
        $post->increment('likes');

        // Return JSON met nieuwe like count
        return response()->json([
            'likes' => $post->likes
        ]);
    }

}
