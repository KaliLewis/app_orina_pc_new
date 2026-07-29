<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('resources')) {
            return;
        }

        foreach (config('resource-images', []) as $slug => $imagePath) {
            DB::table('resources')
                ->where('slug', $slug)
                ->update(['image_path' => $imagePath]);
        }
    }

    public function down(): void
    {
        // Earlier category-level covers remain valid fallbacks, but restoring them
        // would reintroduce the duplication this migration removes.
    }
};
