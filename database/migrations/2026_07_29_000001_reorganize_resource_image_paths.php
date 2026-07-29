<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PATHS = [
        'images/immigration-documents.jpg' => 'images/practices/immigration/immigration-documents.jpg',
        'images/immigration-family.jpg' => 'images/practices/immigration/immigration-family.jpg',
        'images/privacy-executive-counsel.jpg' => 'images/practices/privacy-compliance/privacy-executive-counsel.jpg',
        'images/regulatory-governance.jpg' => 'images/practices/privacy-compliance/regulatory-governance.jpg',
        'images/healthcare-compliance.jpg' => 'images/practices/privacy-compliance/healthcare-compliance.jpg',
        'images/ai-governance.jpg' => 'images/practices/privacy-compliance/ai-governance.jpg',
        'images/cyber-legal-readiness.jpg' => 'images/practices/privacy-compliance/cyber-legal-readiness.jpg',
        'images/technology-contracts.jpg' => 'images/practices/privacy-compliance/technology-contracts.jpg',
    ];

    public function up(): void
    {
        $this->replacePaths(self::PATHS);
    }

    public function down(): void
    {
        $this->replacePaths(array_flip(self::PATHS));
    }

    private function replacePaths(array $paths): void
    {
        if (! Schema::hasTable('resources')) {
            return;
        }

        foreach ($paths as $from => $to) {
            DB::table('resources')
                ->where('image_path', $from)
                ->update(['image_path' => $to]);
        }
    }
};
