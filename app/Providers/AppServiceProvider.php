<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register view namespaces for Volt components
        View::addNamespace('layouts', resource_path('views/components/layouts'));

        // Allow super admin (admin role) to bypass policy checks
        Gate::before(function (User $user, $ability) {
            return $user->isAdmin() ? true : null;
        });
        if (str_contains(request()->fullUrl(), 'ngrok-free.dev') || request()->secure()) {
            URL::forceScheme('https');
        }
    }
}
