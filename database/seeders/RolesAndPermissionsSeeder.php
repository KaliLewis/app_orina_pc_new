<?php

namespace Database\Seeders;

use App\Enums\Permission as PermissionEnum;
use App\Enums\Role as RoleEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $guard = 'web';

        // Clear stale cached permissions before seeding.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (PermissionEnum::cases() as $permission) {
            Permission::findOrCreate(
                $permission->value,
                $guard
            );
        }

        // Required so syncPermissions can resolve newly created permissions.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $roles = [
            RoleEnum::Administrator->value => [
                PermissionEnum::ViewDashboard,
                PermissionEnum::ViewUsers,
                PermissionEnum::CreateUsers,
                PermissionEnum::UpdateUsers,
                PermissionEnum::ManageRoles,
                PermissionEnum::ViewPages,
                PermissionEnum::CreatePages,
                PermissionEnum::UpdatePages,
                PermissionEnum::PublishPages,
                PermissionEnum::DeletePages,
            ],

            RoleEnum::Attorney->value => [
                PermissionEnum::ViewDashboard,
                PermissionEnum::ViewPages,
                PermissionEnum::UpdatePages,
                PermissionEnum::PublishPages,
                PermissionEnum::ApproveLegalContent,
            ],

            RoleEnum::ContentManager->value => [
                PermissionEnum::ViewDashboard,
                PermissionEnum::ViewPages,
                PermissionEnum::CreatePages,
                PermissionEnum::UpdatePages,
            ],

            RoleEnum::IntakeManager->value => [
                PermissionEnum::ViewDashboard,
                PermissionEnum::ViewImmigrationIntakes,
                PermissionEnum::UpdateImmigrationIntakes,
                PermissionEnum::ViewComplianceIntakes,
                PermissionEnum::UpdateComplianceIntakes,
            ],

            RoleEnum::Reviewer->value => [
                PermissionEnum::ViewDashboard,
                PermissionEnum::ViewPages,
                PermissionEnum::ViewResources,
            ],
        ];

        foreach ($roles as $roleName => $permissions) {
            $role = Role::findOrCreate($roleName, $guard);

            $role->syncPermissions(
                array_map(
                    static fn(PermissionEnum $permission): string => $permission->value,
                    $permissions
                )
            );
        }

        Role::findOrCreate(RoleEnum::SuperAdmin->value, $guard);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
