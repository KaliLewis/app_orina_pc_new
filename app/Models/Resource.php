<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'summary', 'content', 'image_path',
        'attachment_path', 'attachment_name', 'attachment_mime', 'attachment_size',
        'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'images/resources/')) {
            $category = collect(config('legal-resources.categories', []))
                ->first(fn (array $category) => $category['label'] === $this->category);

            if ($category['image'] ?? null) {
                return asset(ltrim($category['image'], '/'));
            }
        }

        return str_starts_with($this->image_path, 'images/')
            ? asset($this->image_path)
            : '/storage/'.ltrim($this->image_path, '/');
    }
}
