<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalService extends Model
{
    protected $fillable = [
        'route_name', 'slug', 'practice', 'title', 'eyebrow', 'definition',
        'description', 'items', 'notice', 'primary_image_path',
        'secondary_image_path', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function imageUrl(string $field): ?string
    {
        $path = $this->{$field};

        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : '/storage/'.ltrim($path, '/');
    }
}
