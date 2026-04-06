<?php

namespace App\Providers;

use App\Modules\Empresa\Models\Empresa;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        if ($this->app->environment('production')) {
            $this->app->bind('path.public', function () {
                return base_path('../public_html/gestion_inventario');
            });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request): Limit {
            return Limit::perMinute(120)->by((string) ($request->user()?->id ?? $request->ip()));
        });

        View::composer('*', function ($view): void {
            if (! Schema::hasTable('empresa')) {
                $view->with('empresa', null);

                return;
            }

            $view->with('empresa', Cache::rememberForever('empresa.config', static fn () => Empresa::query()->first()));
        });
    }
}
