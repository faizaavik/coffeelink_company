@extends('layouts.app')

@section('title', '{{ $article->title }} - Coffeelink')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $article->title }}</h1>
            <div class="bg-white rounded-lg shadow-lg p-6">
                {!! nl2br(e($article->content)) !!}
            </div>
            @can('admin-access')
                <div class="mt-4 flex space-x-2">
                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary">Edit Artikel</a>
                    <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Hapus Artikel</button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
@endsection