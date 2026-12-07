<?php

namespace App\Providers;

use App\Models\Announcement;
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

        View::composer('components.layouts.app.sidebar', function ($view): void {
            $user = auth()->user();
            $unreadAnnouncementsCount = $user ? Announcement::unreadBy($user)->count() : 0;

            $view->with('unreadAnnouncementsCount', $unreadAnnouncementsCount);
        });

        if (str_contains(request()->url(), 'ngrok-free.dev')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
