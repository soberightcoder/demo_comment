<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListArticlesRequest;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Resources\ArticleListResource;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleService
    ) {}

    public function index(ListArticlesRequest $request): AnonymousResourceCollection
    {
        $perPage = $request->validated('per_page', 10);
        $articles = $this->articleService->getArticles($perPage);

        return ArticleListResource::collection($articles);
    }

    public function show(Article $article): ArticleResource
    {
        $article = $this->articleService->getArticle($article);

        return new ArticleResource($article);
    }

    public function store(StoreArticleRequest $request): ArticleResource
    {
        $article = $this->articleService->createArticle($request->user(), $request);

        return new ArticleResource($article);
    }

    public function update(UpdateArticleRequest $request, Article $article): ArticleResource
    {
        $article = $this->articleService->updateArticle($article, $request);

        return new ArticleResource($article);
    }

    public function destroy(Article $article): JsonResponse
    {
        $this->articleService->deleteArticle($article);

        return response()->json(null, 204);
    }
}