<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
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
        // Root-relative URLs so Vite assets load on 127.0.0.1, localhost, or any host
        // (absolute http://localhost/... scripts fail as ES modules when the page is 127.0.0.1).
        Vite::createAssetPathsUsing(function (string $path, ?bool $secure = null): string {
            return '/'.ltrim($path, '/');
        });
    }
}
