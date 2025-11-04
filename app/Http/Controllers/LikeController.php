<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Like;

class LikeController extends Controller
{
    public function toggleLike($postId)
    {
        $userId = auth()->id();

        $like = Like::where('user_id', $userId)->where('post_id', $postId)->first();

        if ($like) {
            $like->delete();
            return response()->json(['liked' => false]);
        } else {
            Like::create(['user_id' => $userId, 'post_id' => $postId]);
            return response()->json(['liked' => true]);
        }
    }
}
