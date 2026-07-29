<?php

namespace Tests\Feature;

use Illuminate\Foundation\Vite;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->app->make(Vite::class)
            ->useHotFile(storage_path('framework/testing-vite.hot'));

        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('/build/assets/app-', false)
            ->assertDontSee('127.0.0.1:5173', false)
            ->assertDontSee('localhost:5173', false);
    }

    public function test_every_public_page_returns_a_successful_response(): void
    {
        $pages = [
            '/about',
            '/resources',
            '/subscription-plans',
            '/immigration',
            '/immigration/family-immigration',
            '/immigration/adjustment-of-status',
            '/immigration/naturalization',
            '/immigration/humanitarian-immigration',
            '/immigration/consultation',
            '/privacy-compliance',
            '/privacy-compliance/data-privacy',
            '/privacy-compliance/regulatory-compliance',
            '/privacy-compliance/healthcare-compliance',
            '/privacy-compliance/ai-governance',
            '/privacy-compliance/cybersecurity-legal-preparedness',
            '/privacy-compliance/technology-data-contracts',
            '/privacy-compliance/consultation',
            '/privacy-notice',
            '/website-disclaimer',
            '/accessibility',
        ];

        foreach ($pages as $page) {
            $audience = str_starts_with($page, '/privacy-compliance') || $page === '/subscription-plans'
                ? 'business'
                : 'individual';

            $this->withSession(['visitor_audience' => $audience])
                ->get($page)
                ->assertSuccessful();
        }
    }
}
