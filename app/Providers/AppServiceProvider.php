<?php

namespace App\Providers;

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
        // Ensure admin middleware alias is registered (protects against middleware alias resolution issues)
        if ($this->app->runningInConsole() === false) {
            $router = $this->app->make('\\Illuminate\\Routing\\Router');
            if ($router) {
                $router->aliasMiddleware('is_admin', \App\Http\Middleware\IsAdmin::class);
            }
        }
    }
}
