<?php

namespace Database\Seeders;

use App\Models\LegalService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LegalServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['immigration.family', 'immigration', 'Family Immigration'],
            ['immigration.adjustment', 'immigration', 'Adjustment of Status'],
            ['immigration.naturalization', 'immigration', 'Naturalization'],
            ['immigration.humanitarian', 'immigration', 'Humanitarian Immigration'],
            ['privacy-compliance.data-privacy', 'privacy-compliance', 'Data Privacy'],
            ['privacy-compliance.regulatory', 'privacy-compliance', 'Regulatory Compliance'],
            ['privacy-compliance.healthcare', 'privacy-compliance', 'Healthcare Privacy and Compliance'],
            ['privacy-compliance.ai-governance', 'privacy-compliance', 'Artificial Intelligence Governance'],
            ['privacy-compliance.cybersecurity', 'privacy-compliance', 'Cybersecurity Legal Preparedness'],
            ['privacy-compliance.contracts', 'privacy-compliance', 'Technology and Data Contracts'],
        ];

        foreach ($services as [$routeName, $practice, $title]) {
            $images = config('service-images.'.$title, []);
            $routeContent = Route::getRoutes()->getByName($routeName)?->defaults['data'] ?? [];

            LegalService::query()->firstOrCreate(
                ['route_name' => $routeName],
                [
                    'slug' => Str::slug($title),
                    'practice' => $practice,
                    'title' => $title,
                    'eyebrow' => $practice === 'immigration' ? 'Immigration Law' : 'Privacy & Compliance Law',
                    'definition' => $routeContent['definition'] ?? null,
                    'description' => $routeContent['description'] ?? null,
                    'items' => $routeContent['items'] ?? [],
                    'notice' => $routeContent['note'] ?? null,
                    'primary_image_path' => ltrim($images['primary'] ?? '', '/'),
                    'secondary_image_path' => ltrim($images['secondary'] ?? '', '/'),
                    'is_published' => false,
                ]
            );
        }
    }
}
