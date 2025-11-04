<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        return Post::with(['user', 'likes', 'comments.user'])->latest()->paginate(10);
    }

    public function store(Request $req)
    {
        $req->validate([
            'body' => 'nullable|string',
            'image' => 'nullable|image|max:5120',
            'visibility' => 'in:public,private'
        ]);

        $path = $req->hasFile('image')
            ? $req->file('image')->store('posts', 'public')
            : null;

        $post = Post::create([
            'user_id' => auth()->id(),
            'body' => $req->body,
            'image_url' => $path,
            'visibility' => $req->visibility ?? 'public'
        ]);

        return response()->json($post->load('user'));
    }

    public function show(Post $post)
    {
        return $post->load(['user', 'likes.user', 'comments.user']);
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($post->image_url) Storage::disk('public')->delete($post->image_url);
        $post->delete();

        return response()->json(['message' => 'Post deleted']);
    }
}
