<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentPage extends Model
{
    protected $fillable = ['title', 'slug', 'route_name', 'category', 'eyebrow', 'summary', 'content', 'image_path', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
