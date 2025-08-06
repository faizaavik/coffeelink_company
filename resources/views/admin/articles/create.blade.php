@extends('layouts.app')

@section('title', 'Tambah Artikel - Coffeelink')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Artikel</h1>
            <form action="{{ route('admin.articles.store') }}" method="POST">
                @csrf
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul</label>
                        <input type="text" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Konten</label>
                        <textarea name="content" rows="10" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required></textarea>
                    </div>
                    <button type="submit" class="bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection