<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\GalleryImage;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $galleryImages = GalleryImage::all(); // Fetch all gallery images
        $articles = Article::all(); // Fetch all articles
        return view('home', compact('galleryImages', 'articles'));
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }
}