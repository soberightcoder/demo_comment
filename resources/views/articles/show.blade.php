@extends('layouts.app')

@section('title', $article->title)

@section('content')
<style>
.comment-item { border-bottom: 1px solid #eee; }
.comment-level { margin-left: 0; }
.comment-level-2 { margin-left: 48px; }
.comment-level-3 { margin-left: 96px; }
.reply-btn { color: #00a1d6; cursor: pointer; }
.reply-btn:hover { color: #00b5e9; }
.user-name { color: #00a1d6; font-weight: 500; }
.reply-to { color: #999; }
</style>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6 mb-4">
        <h1 class="text-2xl font-bold mb-2">{{ $article->title }}</h1>
        <p class="text-gray-500 text-sm mb-4">
            <span class="user-name">{{ $article->user->name }}</span> ·
            {{ $article->created_at->diffForHumans() }}
        </p>
        <div class="prose">
            <p class="whitespace-pre-wrap">{{ $article->body }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-lg font-bold mb-4 border-b pb-2">
            评论 ({{ $article->top_level_comments_count ?? 0 }})
        </h2>

        <div class="mb-6">
            @auth
                <form action="{{ route('comments.store', $article) }}" method="POST">
                    @csrf
                    <textarea name="body" rows="3" placeholder="发一条友善的评论..." required
                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-400 focus:outline-none resize-none"></textarea>
                    <div class="text-right mt-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-medium">
                            发布评论
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-4 text-gray-500">
                    <a href="{{ route('login') }}" class="text-blue-500 hover:underline">登录</a>后参与评论
                </div>
            @endauth
        </div>

        <div class="space-y-4" id="comments-list">
            @forelse($topLevelComments as $comment)
                <div class="comment-item py-3">
                    <div class="flex">
                        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold mr-3">
                            {{ substr($comment->user->name, 0, 1) }}
                        </div>
                        <div class="flex-1">
                            <div class="text-sm">
                                <span class="user-name">{{ $comment->user->name }}</span>
                                <span class="text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-gray-800">{{ $comment->body }}</p>
                            <div class="mt-1">
                                @auth
                                    <button onclick="toggleReply({{ $comment->id }})" class="reply-btn text-sm">
                                        回复
                                    </button>
                                @endauth
                            </div>

                            <div id="reply-box-{{ $comment->id }}" class="hidden mt-3">
                                <form action="{{ route('comments.store', $article) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <textarea name="body" rows="2" placeholder="回复 {{ $comment->user->name }}..." required
                                              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:border-blue-400 focus:outline-none resize-none"></textarea>
                                    <div class="text-right mt-1">
                                        <button type="button" onclick="toggleReply({{ $comment->id }})" class="text-gray-400 text-sm px-3 py-1">取消</button>
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white text-sm px-4 py-1 rounded-lg">回复</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @if($comment->children->count() > 0)
                        <div class="comment-level-2 mt-3 bg-gray-50 rounded-lg p-3">
                            @foreach($comment->children as $child)
                                <div class="py-2 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                                    <div class="flex">
                                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold mr-2 text-sm">
                                            {{ substr($child->user->name, 0, 1) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm">
                                                <span class="user-name">{{ $child->user->name }}</span>
                                                @if($child->reply_to_user_id)
                                                    <span class="reply-to"> 回复 </span>
                                                    <span class="user-name">{{ $child->replyToUser->name ?? '' }}</span>
                                                @endif
                                                <span class="text-gray-400 ml-2">{{ $child->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="mt-1 text-gray-800 text-sm">{{ $child->body }}</p>
                                            <div class="mt-1">
                                                @auth
                                                    <button onclick="toggleReply({{ $child->id }})" class="reply-btn text-xs">
                                                        回复
                                                    </button>
                                                @endauth
                                            </div>

                                            <div id="reply-box-{{ $child->id }}" class="hidden mt-2">
                                                <form action="{{ route('comments.store', $article) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="parent_id" value="{{ $child->id }}">
                                                    <textarea name="body" rows="2" placeholder="回复 {{ $child->user->name }}..." required
                                                              class="w-full border border-gray-300 rounded px-2 py-1 text-sm focus:border-blue-400 focus:outline-none resize-none"></textarea>
                                                    <div class="text-right mt-1">
                                                        <button type="button" onclick="toggleReply({{ $child->id }})" class="text-gray-400 text-xs px-2 py-1">取消</button>
                                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1 rounded">回复</button>
                                                    </div>
                                                </form>
                                            </div>

                                            @if($child->children->count() > 0)
                                                <div class="comment-level-3 mt-2">
                                                    @foreach($child->children as $grandchild)
                                                        <div class="py-2 {{ !$loop->last ? 'border-t border-gray-200' : '' }}">
                                                            <div class="flex">
                                                                <div class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 font-bold mr-2 text-xs">
                                                                    {{ substr($grandchild->user->name, 0, 1) }}
                                                                </div>
                                                                <div class="flex-1">
                                                                    <div class="text-xs">
                                                                        <span class="user-name">{{ $grandchild->user->name }}</span>
                                                                        @if($grandchild->reply_to_user_id)
                                                                            <span class="reply-to"> 回复 </span>
                                                                            <span class="user-name">{{ $grandchild->replyToUser->name ?? '' }}</span>
                                                                        @endif
                                                                        <span class="text-gray-400 ml-2">{{ $grandchild->created_at->diffForHumans() }}</span>
                                                                    </div>
                                                                    <p class="mt-1 text-gray-800 text-xs">{{ $grandchild->body }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-center text-gray-500 py-8">还没有评论，快来抢沙发吧~</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleReply(id) {
    const box = document.getElementById('reply-box-' + id);
    if (box.classList.contains('hidden')) {
        box.classList.remove('hidden');
        box.querySelector('textarea').focus();
    } else {
        box.classList.add('hidden');
    }
}
</script>
@endpush
@endsection