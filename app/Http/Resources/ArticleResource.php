<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'title' => $this->title,
            'body' => $this->body,
            'created_at' => $this->created_at->toIso8601String(),
            'top_level_comments' => CommentResource::collection($this->whenLoaded('topLevelComments')),
            'top_level_comments_count' => $this->when(
                isset($this->top_level_comments_count),
                $this->top_level_comments_count
            ),
        ];
    }
}