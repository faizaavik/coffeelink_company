<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'content'];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($article) {
            $article->slug = Str::slug($article->title);
        });
    }
}
