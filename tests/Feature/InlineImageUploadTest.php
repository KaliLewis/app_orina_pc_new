<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InlineImageUploadTest extends TestCase
{
    public function test_editor_image_upload_returns_a_public_storage_url(): void
    {
        Storage::fake('public');

        $response = $this->withoutMiddleware()->postJson(route('admin.editor-images.store'), [
            'image' => UploadedFile::fake()->image('article-image.webp', 1200, 800),
        ]);

        $response->assertCreated()->assertJsonStructure(['url']);
        $path = str($response->json('url'))->after('/storage/')->toString();
        Storage::disk('public')->assertExists($path);
    }

    public function test_editor_upload_is_available_during_create_and_update_workflows(): void
    {
        $middleware = app('router')->getRoutes()
            ->getByName('admin.editor-images.store')
            ->gatherMiddleware();

        $this->assertContains(
            'permission:pages.create|pages.update|resources.create|resources.update',
            $middleware
        );
    }
}
