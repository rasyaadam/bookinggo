<?php

namespace App\Providers;

use App\Models\Lapangan;
use App\Models\Setting;
use Illuminate\Routing\Router; // Import the Lapangan model
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider; // Import Router for explicit binding

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(\App\Providers\ViewServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (!app()->runningInConsole()) {
            if (Schema::hasTable('settings')) {
                $settings = Setting::all()->pluck('value', 'key')->toArray();
                View::share('settings', $settings);
            } else {
                View::share('settings', []);
            }
        }
    }
}
