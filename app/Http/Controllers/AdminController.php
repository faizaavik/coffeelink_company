<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Gallery;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,png,pdf|max:2048',
            'category' => 'required|in:article,gallery,product',
        ]);

        $file = $request->file('file');
        $path = $file->store('uploads/' . $request->category, 'public');

        return back()->with('success', 'File uploaded successfully: ' . $path);
    }
}
?>