<?php

namespace Tests\Feature;

use App\Enums\Role as RoleEnum;
use App\Models\ContentPage;
use App\Models\LegalService;
use App\Models\Resource;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\LegalServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_super_admin_can_manage_resources_and_services_from_admin_routes(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(RoleEnum::IT->value);

        $this->actingAs($admin)->post(route('admin.resources.store'), [
            'title' => 'Privacy Readiness Guide',
            'category' => 'Data Privacy',
            'summary' => 'A practical readiness guide.',
            'content' => '<p>Review your privacy program.</p>',
            'image' => UploadedFile::fake()->image('privacy-readiness.jpg', 1200, 480),
            'attachment' => UploadedFile::fake()->create('privacy-checklist.pdf', 250, 'application/pdf'),
            'is_published' => '1',
        ])->assertRedirect();

        $resource = Resource::query()->firstOrFail();
        $this->assertTrue($resource->is_published);
        $this->assertSame('privacy-checklist.pdf', $resource->attachment_name);
        Storage::disk('public')->assertExists($resource->image_path);
        Storage::disk('public')->assertExists($resource->attachment_path);
        $this->assertStringStartsWith('/storage/resources/', $resource->image_url);
        $this->actingAs($admin)
            ->get(route('admin.resources.index'))
            ->assertOk()
            ->assertSee($resource->image_url, false);
        $this->get(route('resources.show', $resource))->assertOk()->assertSeeText('Privacy Readiness Guide');

        $this->seed(LegalServiceSeeder::class);
        $service = LegalService::query()->where('route_name', 'immigration.family')->firstOrFail();

        $this->actingAs($admin)->patch(route('admin.services.update', $service), [
            'title' => 'Family Immigration',
            'eyebrow' => 'Immigration Law',
            'definition' => 'Updated definition from the service manager.',
            'description' => 'Updated service content.',
            'items' => "Petition planning\nEvidence review",
            'primary_image' => UploadedFile::fake()->image('family-service.jpg'),
            'is_published' => '1',
        ])->assertRedirect();

        $service->refresh();
        $this->assertTrue($service->is_published);
        $this->assertSame(['Petition planning', 'Evidence review'], $service->items);
        Storage::disk('public')->assertExists($service->primary_image_path);
        $this->assertStringStartsWith('/storage/services/', $service->imageUrl('primary_image_path'));

        $this->withSession(['visitor_audience' => 'individual'])
            ->get(route('immigration.family'))
            ->assertOk()
            ->assertSeeText('Updated definition from the service manager.')
            ->assertSeeText('Evidence review')
            ->assertSee($service->imageUrl('primary_image_path'), false);

        $service->update(['is_published' => false]);
        $this->withSession(['visitor_audience' => 'individual'])
            ->get(route('immigration.family'))
            ->assertOk()
            ->assertSee($service->imageUrl('primary_image_path'), false)
            ->assertDontSeeText('Updated definition from the service manager.');

        $this->withSession(['visitor_audience' => 'individual'])
            ->get(route('immigration.index'))
            ->assertOk()
            ->assertSee($service->imageUrl('primary_image_path'), false);
    }

    public function test_dashboard_displays_resources_users_and_application_health(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(RoleEnum::IT->value);
        Resource::query()->create([
            'title' => 'Dashboard Privacy Guide',
            'slug' => 'dashboard-privacy-guide',
            'category' => 'Data Privacy',
            'summary' => 'Dashboard resource summary.',
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Dashboard Privacy Guide')
            ->assertSeeText('Application health')
            ->assertSeeText('Recent users')
            ->assertDontSeeText('Consultations over six months');
    }

    public function test_resource_management_table_is_paginated_and_preserves_category_filter(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(RoleEnum::IT->value);

        foreach (range(1, 11) as $number) {
            Resource::query()->create([
                'title' => "Privacy resource {$number}",
                'slug' => "privacy-resource-{$number}",
                'category' => 'Data Privacy',
                'summary' => 'A practical privacy resource.',
                'is_published' => true,
            ]);
        }

        $this->actingAs($admin)
            ->withSession([config('site-access.session_key') => true])
            ->get(route('admin.resources.index', ['category' => 'Data Privacy']))
            ->assertOk()
            ->assertSeeText('Showing 1–10 of 11 resources')
            ->assertSee('category=Data%20Privacy', false);
    }

    public function test_service_management_switches_practices_and_paginates_tables(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(RoleEnum::IT->value);

        $this->actingAs($admin)
            ->get(route('admin.services.index', ['practice' => 'privacy-compliance']))
            ->assertOk()
            ->assertSeeText('Privacy & Compliance services')
            ->assertSeeText('Showing 1–5 of 6')
            ->assertSee('practice=privacy-compliance', false)
            ->assertSeeText('Page 1 of 2');

        $this->actingAs($admin)
            ->get(route('admin.services.index', ['practice' => 'immigration']))
            ->assertOk()
            ->assertSeeText('Immigration services')
            ->assertSeeText('Showing 1–4 of 4')
            ->assertSeeText('Family immigration is the legal process');
    }

    public function test_published_managed_page_updates_the_real_public_route(): void
    {
        ContentPage::query()->create([
            'title' => 'Managed Home',
            'slug' => 'managed-home',
            'route_name' => 'home',
            'eyebrow' => 'Updated in the CMS',
            'summary' => 'This content is managed without editing code.',
            'content' => '<p>Published page body.</p>',
            'is_published' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Managed Home')
            ->assertSeeText('Published page body.');
    }
}
