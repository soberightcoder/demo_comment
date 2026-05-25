<?php

namespace App\Services;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ArticleService
{
    public function getArticles(int $perPage = 10): LengthAwarePaginator
    {
        return Article::with('user')
            ->withCount('topLevelComments as comments_count')
            ->latest()
            ->paginate($perPage);
    }

    public function getArticle(Article $article): Article
    {
        $article->load('user');
        $article->loadCount('topLevelComments');

        return $article;
    }

    public function createArticle(User $user, StoreArticleRequest $request): Article
    {
        return $user->articles()->create($request->validated());
    }

    public function updateArticle(Article $article, UpdateArticleRequest $request): Article
    {
        $article->update($request->validated());

        return $article->fresh();
    }

    public function deleteArticle(Article $article): bool
    {
        return $article->delete();
    }
}