<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'article_id' => Article::factory(),
            'user_id' => User::factory(),
            'body' => fake()->paragraph(),
            'parent_id' => null,
            'root_id' => null,
            'reply_to_user_id' => null,
        ];
    }

    public function asReplyTo(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'reply_to_user_id' => $user->id,
        ]);
    }
}