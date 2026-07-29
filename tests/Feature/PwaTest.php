<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_manifest_and_offline_assets_are_complete(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertFileExists(public_path('sw.js'));
        $this->assertFileExists(public_path('offline.html'));

        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }

        $serviceWorker = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString("self.addEventListener('install'", $serviceWorker);
        $this->assertStringContainsString("self.addEventListener('fetch'", $serviceWorker);
        $this->assertStringContainsString('networkFirstPage', $serviceWorker);
    }
}
