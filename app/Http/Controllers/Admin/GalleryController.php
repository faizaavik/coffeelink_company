<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:admin-access');
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        GalleryImage::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'path' => $path,
        ]);

        return redirect()->route('home')->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function edit(GalleryImage $galleryImage)
    {
        return view('admin.gallery.edit', compact('galleryImage'));
    }

    public function update(Request $request, GalleryImage $galleryImage)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($galleryImage->path);
            $validated['path'] = $request->file('image')->store('gallery', 'public');
        }

        $galleryImage->update($validated);

        return redirect()->route('home')->with('success', 'Gambar berhasil diperbarui!');
    }

    public function destroy(GalleryImage $galleryImage)
    {
        Storage::disk('public')->delete($galleryImage->path);
        $galleryImage->delete();

        return redirect()->route('home')->with('success', 'Gambar berhasil dihapus!');
    }
}
