<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id' => $this->id,
            'user' => new UserResource($this->whenLoaded('user')),
            'body' => $this->body,
            'parent_id' => $this->parent_id,
            'root_id' => $this->root_id ?? $this->id,
            'reply_to_user' => new UserResource($this->whenLoaded('replyToUser')),
            'depth' => $this->depth,
            'created_at' => $this->created_at->toIso8601String(),
            'replies_count' => $this->when(isset($this->replies_count), $this->replies_count),
            'likes_count' => $this->when(isset($this->likes_count), $this->likes_count),
            'replies' => CommentResource::collection($this->whenLoaded('children')),
        ];

        if ($request->user()) {
            $data['is_liked'] = $this->isLikedBy($request->user());
        }

        return $data;
    }
}