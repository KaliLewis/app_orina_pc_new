<?php

namespace Tests\Feature;

use App\Models\Resource;
use Database\Seeders\ResourceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceLibraryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['site-access.password' => null]);
    }

    public function test_resource_library_filters_published_articles_by_real_category(): void
    {
        $privacy = Resource::query()->create([
            'title' => 'Privacy Operations Guide',
            'slug' => 'privacy-operations-guide',
            'category' => 'Data Privacy',
            'summary' => 'Privacy guidance.',
            'content' => '<p>Article content.</p>',
            'is_published' => true,
        ]);

        Resource::query()->create([
            'title' => 'Immigration Planning Guide',
            'slug' => 'immigration-planning-guide',
            'category' => 'Immigration',
            'summary' => 'Immigration guidance.',
            'is_published' => true,
        ]);

        $this->withSession(['visitor_audience' => 'business'])
            ->get(route('resources', ['category' => 'data-privacy']))
            ->assertOk()
            ->assertSeeText($privacy->title)
            ->assertDontSeeText('Immigration Planning Guide')
            ->assertSee(route('resources', ['category' => 'data-privacy']), false);
    }

    public function test_unpublished_resources_are_not_listed(): void
    {
        Resource::query()->create([
            'title' => 'Internal Draft',
            'slug' => 'internal-draft',
            'category' => 'Legal Updates',
            'summary' => 'Not ready for publication.',
            'is_published' => false,
        ]);

        $this->get(route('resources'))
            ->assertOk()
            ->assertDontSeeText('Internal Draft');
    }

    public function test_seeded_library_has_five_formatted_illustrated_resources_per_category(): void
    {
        $this->seed(ResourceSeeder::class);

        $this->assertCount(
            5,
            collect(config('legal-resources.categories'))->where('navigation', true)
        );

        foreach (config('legal-resources.categories') as $category) {
            $resources = Resource::query()
                ->where('category', $category['label'])
                ->where('is_published', true)
                ->get();

            $this->assertCount(5, $resources, $category['label']);

            foreach ($resources as $resource) {
                $this->assertNotNull($resource->image_path);
                $this->assertFileExists(public_path($resource->image_path));
                $this->assertStringContainsString('<h2>', $resource->content);
                $this->assertStringContainsString('<ul>', $resource->content);
                $this->assertStringContainsString('does not constitute legal advice', $resource->content);
                $this->assertGreaterThan(
                    250,
                    str_word_count(strip_tags($resource->content)),
                    $resource->title.' should contain substantive guidance.'
                );
                $this->assertStringNotContainsString('placeholder', strtolower($resource->content));
            }
        }

        $covers = Resource::query()->where('is_published', true)->get(['title', 'image_path']);
        $this->assertCount(
            $covers->count(),
            $covers->pluck('image_path')->unique(),
            'Every resource must use a unique cover image path.'
        );

        foreach ($covers as $resource) {
            $cover = file_get_contents(public_path($resource->image_path));
            $this->assertStringContainsString(
                $resource->title.' cover illustration',
                $cover,
                $resource->title.' should have a context-specific accessible cover description.'
            );
            $this->assertMatchesRegularExpression(
                '/data-cover-signature="[a-f0-9]{12}"/',
                $cover,
                $resource->title.' should have a unique generated-cover signature.'
            );
        }

        $response = $this->get(route('resources'))->assertOk();
        $firstResource = Resource::query()
            ->where('is_published', true)
            ->orderBy('category')
            ->orderBy('title')
            ->firstOrFail();
        $response
            ->assertSee(route('resources.show', $firstResource), false)
            ->assertDontSeeText('Read resource');

        $this->assertSame(
            6,
            substr_count($response->getContent(), 'orina-card-hover'),
            'The initial server-rendered response should contain exactly six resource cards.'
        );
        $response->assertSeeText('Page 1 of 6');

        $lastPage = $this->get(route('resources', ['page' => 6]))->assertOk();
        $this->assertSame(5, substr_count($lastPage->getContent(), 'orina-card-hover'));

        $searchResponse = $this->withHeader('X-Resource-Search', '1')
            ->get(route('resources', ['q' => 'Naturalization']))
            ->assertOk()
            ->assertSeeText('Naturalization Preparation Guide')
            ->assertDontSee('<html', false);
        $this->assertSame(1, substr_count($searchResponse->getContent(), 'orina-card-hover'));

        $this->assertSame(
            0,
            Resource::query()->where('content', 'like', '%—%')->count(),
            'Resource content should not contain em dashes.'
        );
        $this->assertSame(
            7,
            Resource::query()->where('content', 'like', '%<img %')->count(),
            'Selected resources should include an inline editorial image.'
        );

        $resource = Resource::query()->where('is_published', true)->firstOrFail();
        $article = $this->get(route('resources.show', $resource))->assertOk()->getContent();

        $this->assertLessThan(
            strpos($article, '<h1'),
            strpos($article, $resource->image_url),
            'The featured image should render before the resource title.'
        );
        $this->assertStringContainsString('max-w-6xl', $article);
        $this->assertStringContainsString('Back to Resources', $article);
    }
}
