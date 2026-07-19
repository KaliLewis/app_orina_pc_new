<?php

namespace App\Providers;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthorizationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(
            static function (User $user, string $ability): ?bool {
                return $user->hasRole(Role::SuperAdmin->value)
                    ? true
                    : null;
            }
        );
    }
}
