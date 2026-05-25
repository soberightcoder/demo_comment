<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Model;

class CommentService
{
    /**
     * Validate that the parent comment belongs to the same article.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function validateParentCommentBelongsToArticle(Article $article, int $parentId): Comment
    {
        return $article->comments()->findOrFail($parentId);
    }

    /**
     * Create a new comment for an article.
     */
    public function createComment(Article $article, array $data): Comment
    {
        if (! empty($data['parent_id'])) {
            $parent = $this->validateParentCommentBelongsToArticle($article, $data['parent_id']);

            $data['root_id'] = $parent->root_id ?? $parent->id;
            $data['reply_to_user_id'] = $parent->user_id;
        } else {
            $createdComment = $article->comments()->create($data);
            $createdComment->update(['root_id' => $createdComment->id]);

            return $createdComment;
        }

        return $article->comments()->create($data);
    }
}