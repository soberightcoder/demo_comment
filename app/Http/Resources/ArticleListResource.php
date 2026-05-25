<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author_name' => $this->when($this->relationLoaded('user'), $this->user?->name),
            'comments_count' => $this->when(
                isset($this->comments_count),
                fn () => (int) $this->comments_count
            ),
        ];
    }
}