@extends('layouts.app')

@section('title', 'Edit Gambar Galeri - Coffeelink')

@section('content')
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Gambar Galeri</h1>
            <form action="{{ route('admin.gallery.update', $galleryImage->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul</label>
                        <input type="text" name="title" value="{{ $galleryImage->title }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg">{{ $galleryImage->description }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Gambar</label>
                        <img src="{{ asset('storage/' . $galleryImage->path) }}" alt="{{ $galleryImage->title }}" class="w-32 h-32 object-cover mb-2">
                        <input type="file" name="image" class="w-full" accept="image/*">
                    </div>
                    <button type="submit" class="bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
@endsection