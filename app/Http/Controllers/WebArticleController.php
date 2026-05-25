<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WebArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with('user')
            ->withCount('topLevelComments')
            ->latest()
            ->paginate(10);

        return view('articles.index', compact('articles'));
    }

    public function show(Article $article): View
    {
        $article->loadCount('topLevelComments');

        $topLevelComments = $article->topLevelComments()
            ->with([
                'user',
                'children.user',
                'children.replyToUser',
                'children.children.user',
                'children.children.replyToUser',
                'children.children.children.user',
                'children.children.children.replyToUser',
            ])
            ->get();

        return view('articles.show', compact('article', 'topLevelComments'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $request->user()->articles()->create($validated);

        return redirect()->route('articles.index');
    }

    public function storeComment(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $data = [
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ];

        if (! empty($validated['parent_id'])) {
            $parent = $article->comments()->findOrFail($validated['parent_id']);
            $data['parent_id'] = $parent->id;
            $data['root_id'] = $parent->root_id ?? $parent->id;
            $data['reply_to_user_id'] = $parent->user_id;
        } else {
            $createdComment = $article->comments()->create($data);
            $createdComment->update(['root_id' => $createdComment->id]);
            return back();
        }

        $article->comments()->create($data);

        return back();
    }
}