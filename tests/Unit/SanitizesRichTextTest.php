<?php

namespace Tests\Unit;

use App\Support\SanitizesRichText;
use Tests\TestCase;

class SanitizesRichTextTest extends TestCase
{
    public function test_it_keeps_uploaded_editor_images_and_removes_unsafe_images(): void
    {
        config(['app.url' => 'https://orinalaw.test']);
        $sanitizer = app(SanitizesRichText::class);

        $clean = $sanitizer->sanitize(
            '<p>Useful content.</p>'
            .'<img src="/storage/editor-images/approved.webp" alt="Planning chart" onerror="alert(1)">'
            .'<img src="https://evil.test/storage/editor-images/tracker.png" alt="Unsafe">'
        );

        $this->assertStringContainsString('src="/storage/editor-images/approved.webp"', $clean);
        $this->assertStringContainsString('alt="Planning chart"', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('evil.test', $clean);
    }
}
