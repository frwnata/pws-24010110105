<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate lama dari Tugas 1 dan 2
        Gate::define('admin', function (User $user) {
            return $user->isAdmin();
        });

        // Gate Tugas 3: hanya admin yang mengelola Province
        Gate::define('manage-provinces', function (User $user) {
            return $user->isAdmin();
        });

        // Gate Tugas 3: admin dan operator mengelola City dan District
        Gate::define('manage-regions', function (User $user) {
            return $user->isAdmin() || $user->isOperator();
        });

        // Gate Tugas 3: hanya admin yang boleh restore
        Gate::define('restore-regions', function (User $user) {
            return $user->isAdmin();
        });
    }
}
