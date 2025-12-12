<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // REVISOR
        Gate::define('revisor', function (User $user) {
            return $user->role === 'revisor';
        });

        // ADMIN (opzionale ma corretto)
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
