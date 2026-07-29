<?php

namespace Tests\Feature;

use App\Models\Resource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoPerformanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_expose_canonical_social_and_structured_metadata(): void
    {
        $response = $this->get(route('immigration.family', ['experience' => 'individual']));

        $response
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('immigration.family').'">', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false)
            ->assertSee('"@type":"LegalService"', false)
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('max-image-preview:large', false);

        $this->assertSame('individual', session('visitor_audience'));
    }

    public function test_resource_articles_are_discoverable_in_metadata_and_sitemap(): void
    {
        $resource = Resource::query()->create([
            'title' => 'AI Governance Control Guide',
            'slug' => 'ai-governance-control-guide',
            'category' => 'AI Governance',
            'summary' => 'A focused guide to legal AI governance controls.',
            'content' => '<p>Substantive guidance.</p>',
            'image_path' => 'images/resource-covers/ai-governance/responsible-governance.svg',
            'is_published' => true,
        ]);

        $this->get(route('resources.show', $resource))
            ->assertOk()
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"articleSection":"AI Governance"', false)
            ->assertSee('property="og:image"', false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('resources.show', $resource), false)
            ->assertSee('<lastmod>', false);
    }

    public function test_search_results_are_not_indexed_as_duplicate_pages(): void
    {
        $this->get(route('resources', ['q' => 'privacy']))
            ->assertOk()
            ->assertSee('name="robots" content="noindex, follow"', false)
            ->assertSee('<link rel="canonical" href="'.route('resources').'">', false);
    }

    public function test_crawler_discovery_files_are_present(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $llms = file_get_contents(public_path('llms.txt'));

        $this->assertStringContainsString('Sitemap: https://orinalaw.com/sitemap.xml', $robots);
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('# Orina Law P.C.', $llms);
        $this->assertStringContainsString('Website materials are general information', $llms);
    }
}
