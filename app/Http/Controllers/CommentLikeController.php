<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\JsonResponse;

class CommentLikeController extends Controller
{
    public function store(Comment $comment): JsonResponse
    {
        $user = request()->user();

        if ($comment->isLikedBy($user)) {
            return response()->json(['message' => 'Already liked'], 422);
        }

        $comment->likes()->create(['user_id' => $user->id]);

        return response()->json([
            'message' => 'Liked',
            'likes_count' => $comment->likes()->count(),
        ]);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $user = request()->user();

        $comment->likes()->where('user_id', $user->id)->delete();

        return response()->json([
            'message' => 'Unliked',
            'likes_count' => $comment->likes()->count(),
        ]);
    }
}