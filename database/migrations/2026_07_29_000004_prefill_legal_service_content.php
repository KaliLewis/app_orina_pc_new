<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('legal_services')) {
            return;
        }

        DB::table('legal_services')->orderBy('id')->get()->each(function ($service): void {
            $content = Route::getRoutes()->getByName($service->route_name)?->defaults['data'] ?? [];

            DB::table('legal_services')
                ->where('id', $service->id)
                ->update([
                    'definition' => filled($service->definition) ? $service->definition : ($content['definition'] ?? null),
                    'description' => filled($service->description) ? $service->description : ($content['description'] ?? null),
                    'items' => filled($service->items) && $service->items !== '[]'
                        ? $service->items
                        : json_encode($content['items'] ?? []),
                    'notice' => filled($service->notice) ? $service->notice : ($content['note'] ?? null),
                    'updated_at' => now(),
                ]);
        });
    }

    public function down(): void
    {
        // Preserve editorial content if the migration is rolled back.
    }
};
