<?php

namespace App\Providers;

use Illuminate\Foundation\Vite;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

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
    public function boot(Vite $vite): void
    {
        Feature::define('business-experience', fn (mixed $scope): bool => $scope === 'business');
        Feature::define('individual-experience', fn (mixed $scope): bool => $scope === 'individual');

        View::composer(['layouts.public', 'components.public.*'], function ($view): void {
            $audience = session('visitor_audience');

            $view->with([
                'visitorAudience' => $audience,
                'businessExperience' => $audience
                    ? Feature::for($audience)->active('business-experience')
                    : false,
                'individualExperience' => $audience
                    ? Feature::for($audience)->active('individual-experience')
                    : false,
            ]);
        });

        // Keep the development-server marker outside the public directory. A stale
        // public/hot file in production makes browsers probe the visitor's own
        // localhost and can trigger a local-network/device-access permission prompt.
        $vite->useHotFile(storage_path('framework/vite.hot'));
    }
}
