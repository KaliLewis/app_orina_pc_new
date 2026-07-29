<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_services', function (Blueprint $table): void {
            $table->id();
            $table->string('route_name')->unique();
            $table->string('slug')->unique();
            $table->string('practice', 30)->index();
            $table->string('title');
            $table->string('eyebrow')->nullable();
            $table->text('definition')->nullable();
            $table->longText('description')->nullable();
            $table->json('items')->nullable();
            $table->text('notice')->nullable();
            $table->string('primary_image_path')->nullable();
            $table->string('secondary_image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        foreach ([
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
        ] as [$routeName, $practice, $title]) {
            $images = config('service-images.'.$title, []);
            $routeContent = Route::getRoutes()->getByName($routeName)?->defaults['data'] ?? [];

            DB::table('legal_services')->insert([
                'route_name' => $routeName,
                'slug' => Str::slug($title),
                'practice' => $practice,
                'title' => $title,
                'eyebrow' => $practice === 'immigration' ? 'Immigration Law' : 'Privacy & Compliance Law',
                'definition' => $routeContent['definition'] ?? null,
                'description' => $routeContent['description'] ?? null,
                'items' => json_encode($routeContent['items'] ?? []),
                'notice' => $routeContent['note'] ?? null,
                'primary_image_path' => ltrim($images['primary'] ?? '', '/'),
                'secondary_image_path' => ltrim($images['secondary'] ?? '', '/'),
                'is_published' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_services');
    }
};
