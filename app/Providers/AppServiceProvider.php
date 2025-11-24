<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::define('admin-access', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('create-task', function (User $user) {
            return in_array($user->role, ['admin', 'editor', 'creator']);
        });

        Gate::define('manage-task', function (User $user) {
            return in_array($user->role, ['admin', 'editor']);
        });
    }
}