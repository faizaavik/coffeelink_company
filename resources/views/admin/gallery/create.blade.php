@extends('layouts.app')

@section('title', 'Tambah Gambar Galeri - Coffeelink')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Gambar Galeri</h1>
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul</label>
                        <input type="text" name="title" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Gambar</label>
                        <input type="file" name="image" class="w-full" accept="image/*" required>
                    </div>
                    <button type="submit" class="bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection