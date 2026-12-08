<?php

namespace App\Providers;

use App\Models\HotelSetting;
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
        View::composer('components.site-footer', function ($view): void {
            $view->with(
                'hotelSettings',
                HotelSetting::query()
                    ->whereIn('key', ['name', 'address', 'phone', 'email'])
                    ->pluck('value', 'key'),
            );
        });
    }
}
