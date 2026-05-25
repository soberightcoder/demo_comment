@extends('layouts.app')

@section('title', '文章列表')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">文章列表</h1>
        @auth
            <a href="{{ route('articles.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">发布文章</a>
        @endauth
    </div>

    @forelse ($articles as $article)
        <div class="bg-white rounded shadow p-6 mb-4">
            <h2 class="text-xl font-semibold mb-2">
                <a href="{{ route('articles.show', $article) }}" class="text-blue-600 hover:underline">{{ $article->title }}</a>
            </h2>
            <p class="text-gray-600 mb-2">作者：{{ $article->user->name }}</p>
            <p class="text-gray-500 text-sm">评论：{{ $article->top_level_comments_count ?? 0 }}</p>
        </div>
    @empty
        <p class="text-gray-500">暂无文章</p>
    @endforelse

    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection