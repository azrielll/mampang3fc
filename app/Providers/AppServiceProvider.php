<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        RedirectIfAuthenticated::redirectUsing(function ($request) {
            $user = auth()->user();

            if ($user && $user->isAdmin()) {
                return route('admin.dashboard');
            }

            if ($user && $user->isPelatih()) {
                return route('pelatih.dashboard');
            }

            return route('home');
        });
    }
}
