<?php

namespace Tests\Feature;

use App\Enums\Role as RoleEnum;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_super_admin_can_view_create_and_update_users(): void
    {
        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole(RoleEnum::IT->value);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSeeText($admin->name)
            ->assertSee('user-create');

        $this->post(route('admin.users.store'), [
            'name' => 'Content Editor',
            'email' => 'editor@example.com',
            'password' => 'Secure-password-2026',
            'password_confirmation' => 'Secure-password-2026',
            'role' => RoleEnum::Admin->value,
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole(RoleEnum::Admin->value));

        $this->get(route('admin.users.show', $user))
            ->assertOk()
            ->assertSeeText('Content Editor');

        $this->patch(route('admin.users.update', $user), [
            'name' => 'Content Lead',
            'email' => 'lead@example.com',
            'password' => '',
            'password_confirmation' => '',
            'role' => RoleEnum::Admin->value,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Content Lead',
            'email' => 'lead@example.com',
        ]);
        $this->assertTrue($user->refresh()->hasRole(RoleEnum::Admin->value));
    }

    public function test_it_user_can_manually_verify_an_email_address(): void
    {
        Event::fake([Verified::class]);

        $itUser = User::factory()->create(['email_verified_at' => now()]);
        $itUser->assignRole(RoleEnum::IT->value);
        $unverifiedUser = User::factory()->unverified()->create();

        $this->actingAs($itUser)
            ->patch(route('admin.users.verify-email', $unverifiedUser))
            ->assertRedirect();

        $this->assertNotNull($unverifiedUser->refresh()->email_verified_at);
        Event::assertDispatched(Verified::class);
    }
}
