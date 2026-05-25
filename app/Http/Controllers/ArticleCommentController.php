<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Article;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ArticleCommentController extends Controller
{
    public function __construct(
        private CommentService $commentService
    ) {}

    public function index(Request $request, Article $article): AnonymousResourceCollection
    {
        $sort = $request->query('sort', 'latest');

        $comments = $article->topLevelComments()
            ->with('user')
            ->selectSub(
                Comment::selectRaw('count(*)')
                    ->whereColumn('root_id', 'comments.id')
                    ->whereNotNull('parent_id'),
                'replies_count'
            )
            ->selectSub(
                Comment::selectRaw('count(*)')
                    ->whereColumn('comment_id', 'comments.id'),
                'likes_count'
            );

        $comments = match ($sort) {
            'oldest' => $comments->oldest(),
            'popular' => $comments->orderByDesc('likes_count')->orderByDesc('replies_count'),
            default => $comments->latest(),
        };

        $comments = $comments->paginate(20);

        $this->loadRepliesForComments($comments, $article);

        return CommentResource::collection($comments);
    }

    private function loadRepliesForComments($comments, Article $article): void
    {
        if ($comments->isEmpty()) {
            return;
        }

        $rootIds = $comments->pluck('id')->toArray();

        // 两级方案：加载所有 root_id 在顶级评论 id 中的回复（扁平化，不递归）
        $allReplies = $article->comments()
            ->with(['user', 'replyToUser'])
            ->whereIn('root_id', $rootIds)
            ->whereNotNull('parent_id')
            ->orderBy('created_at')
            ->get();

        // 按 root_id 分组，每个顶级评论的 replies 只包含自己的楼中楼
        $repliesByRoot = $allReplies->groupBy('root_id');

        $comments->each(function ($comment) use ($repliesByRoot) {
            $comment->setRelation('children', $repliesByRoot->get($comment->id, collect()));
        });
    }

    public function show(Article $article, Comment $root): AnonymousResourceCollection
    {
        $rootId = $root->root_id ?? $root->id;

        $comments = $article->comments()
            ->with(['user', 'replyToUser'])
            ->withCount('likes as likes_count')
            ->where('root_id', $rootId)
            ->orderBy('created_at')
            ->paginate(20);

        return CommentResource::collection($comments);
    }

    public function store(StoreCommentRequest $request, Article $article): CommentResource
    {
        $validated = $request->validated();

        $data = [
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ];

        if (! empty($validated['parent_id'])) {
            $data['parent_id'] = $validated['parent_id'];
        }

        $newComment = $this->commentService->createComment($article, $data);
        $newComment->load(['user', 'replyToUser']);

        return (new CommentResource($newComment))
            ->additional(['meta' => ['root_id' => $newComment->root_id ?? $newComment->id]]);
    }
}