<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $req, Post $post)
    {
        $req->validate(['body' => 'required|string']);

        $comment = Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $post->id,
            'body' => $req->body
        ]);

        return response()->json($comment->load('user'));
    }
}
