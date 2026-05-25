<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user1 = User::factory()->create(['name' => 'User One', 'email' => 'user1@example.com']);
        $user2 = User::factory()->create(['name' => 'User Two', 'email' => 'user2@example.com']);
        $user3 = User::factory()->create(['name' => 'User Three', 'email' => 'user3@example.com']);

        $article = Article::factory()->create([
            'user_id' => $user1->id,
            'title' => 'First Article',
            'body' => 'This is the body of the first article.',
        ]);

        $root1 = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $user1->id,
            'body' => 'This is a top-level comment',
        ]);
        $root1->update(['root_id' => $root1->id]);

        $reply1 = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $user2->id,
            'parent_id' => $root1->id,
            'root_id' => $root1->id,
            'reply_to_user_id' => $user1->id,
            'body' => 'This is a reply to the top-level comment',
        ]);

        $reply2 = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $user3->id,
            'parent_id' => $reply1->id,
            'root_id' => $root1->id,
            'reply_to_user_id' => $user2->id,
            'body' => 'This is a nested reply',
        ]);

        $root2 = Comment::factory()->create([
            'article_id' => $article->id,
            'user_id' => $user2->id,
            'body' => 'Another top-level comment',
        ]);
        $root2->update(['root_id' => $root2->id]);
    }
}