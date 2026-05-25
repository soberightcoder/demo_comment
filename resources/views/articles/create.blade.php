@extends('layouts.app')

@section('title', '发布文章')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-6">发布文章</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-medium">标题</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div class="mb-4">
            <label class="block mb-1 font-medium">内容</label>
            <textarea name="body" rows="6" required class="w-full border rounded px-3 py-2">{{ old('body') }}</textarea>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">发布</button>
        <a href="{{ route('articles.index') }}" class="ml-4 text-gray-600">取消</a>
    </form>
</div>
@endsection