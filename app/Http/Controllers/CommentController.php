<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;


class CommentController extends Controller
{

    public function destroy(Request $request, Comment $comment): \Illuminate\Http\Response
    {
        if ($comment->user_id !== $request->user()->id) {
            abort(403, 'You can only delete your own comments');
        }

        $comment->delete();

        return response()->noContent();
    }
}
