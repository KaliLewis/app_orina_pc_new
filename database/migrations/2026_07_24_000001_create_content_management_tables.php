<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->default('Privacy & Compliance');
            $table->text('summary');
            $table->longText('content')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('content_pages', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('eyebrow')->nullable();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('consultation_submissions', function (Blueprint $table): void {
            $table->id();
            $table->string('practice', 30)->index();
            $table->string('name');
            $table->string('email');
            $table->string('telephone', 50);
            $table->string('company')->nullable();
            $table->string('job_title')->nullable();
            $table->string('website')->nullable();
            $table->string('industry')->nullable();
            $table->string('employee_count')->nullable();
            $table->text('operating_regions')->nullable();
            $table->text('data_types')->nullable();
            $table->string('preferred_plan')->nullable();
            $table->date('desired_start_date')->nullable();
            $table->boolean('active_matter')->default(false);
            $table->longText('matter_summary');
            $table->string('status')->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_submissions');
        Schema::dropIfExists('content_pages');
        Schema::dropIfExists('resources');
    }
};
