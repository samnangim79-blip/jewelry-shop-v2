<?php

namespace App\Providers;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fixed Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        // ---------------------------------------------------------------
        // Manual permission / role gate
        // ---------------------------------------------------------------
        Gate::before(function (User $user, string $ability) {
            if ($user->isSuperAdmin()) {
                return true;
            }
            // If the ability matches a permission slug, defer to the user's permissions.
            // The slug convention is "module.action" (e.g. "user.view").
            if (str_contains($ability, '.')) {
                return $user->hasPermission($ability) ? true : null;
            }
            return null;
        });

        // Blade directives
        Blade::if('role', function ($roles) {
            $user = auth()->user();
            return $user && $user->hasRole($roles);
        });

        Blade::if('hasperm', function ($permission) {
            $user = auth()->user();
            return $user && $user->hasPermission($permission);
        });

        Blade::if('anyperm', function (...$perms) {
            $user = auth()->user();
            $list = is_array($perms[0] ?? null) ? $perms[0] : $perms;
            return $user && $user->hasAnyPermission($list);
        });
    }
}
