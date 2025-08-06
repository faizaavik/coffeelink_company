<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        GalleryImage::create([
            'title' => 'Pengumpulan Limbah Kopi',
            'description' => 'Kerja sama dengan berbagai kedai kopi',
            'path' => 'gallery/pengumpulan.jpg',
        ]);

        Article::create([
            'title' => 'Manfaat Briket Kopi',
            'content' => 'Briket kopi adalah bahan bakar alternatif yang ramah lingkungan...',
        ]);
    }
}