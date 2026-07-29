<?php

namespace Database\Seeders;

use App\Enums\Permission as PermissionEnum;
use App\Enums\Role as RoleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionEnum::cases() as $permission) {
            Permission::findOrCreate($permission->value, $guard);
        }

        $admin = Role::findOrCreate(RoleEnum::Admin->value, $guard);
        $it = Role::findOrCreate(RoleEnum::IT->value, $guard);

        $admin->syncPermissions([
            PermissionEnum::ViewDashboard->value,
            PermissionEnum::ViewUsers->value,
            PermissionEnum::CreateUsers->value,
            PermissionEnum::UpdateUsers->value,
            PermissionEnum::DeleteUsers->value,
            PermissionEnum::ManageRoles->value,
            PermissionEnum::ViewPages->value,
            PermissionEnum::CreatePages->value,
            PermissionEnum::UpdatePages->value,
            PermissionEnum::PublishPages->value,
            PermissionEnum::DeletePages->value,
            PermissionEnum::ViewResources->value,
            PermissionEnum::CreateResources->value,
            PermissionEnum::UpdateResources->value,
            PermissionEnum::PublishResources->value,
            PermissionEnum::DeleteResources->value,
            PermissionEnum::ViewImmigrationIntakes->value,
            PermissionEnum::UpdateImmigrationIntakes->value,
            PermissionEnum::ViewComplianceIntakes->value,
            PermissionEnum::UpdateComplianceIntakes->value,
            PermissionEnum::ViewAnalytics->value,
        ]);

        $it->syncPermissions(Permission::query()->where('guard_name', $guard)->pluck('name'));

        $legacyRoles = Role::query()
            ->where('guard_name', $guard)
            ->whereNotIn('name', [RoleEnum::Admin->value, RoleEnum::IT->value])
            ->get();

        foreach ($legacyRoles as $legacyRole) {
            $replacementId = $legacyRole->name === 'super-admin' ? $it->id : $admin->id;

            DB::table('model_has_roles')
                ->where('role_id', $legacyRole->id)
                ->get()
                ->each(fn ($assignment) => DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $replacementId,
                    'model_type' => $assignment->model_type,
                    'model_id' => $assignment->model_id,
                ]));

            DB::table('model_has_roles')->where('role_id', $legacyRole->id)->delete();

            $legacyRole->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
