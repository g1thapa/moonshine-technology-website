<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $settings = Cache::remember('website_settings', 300, function (): array {
                return WebsiteSetting::pluck('value', 'key')->all();
            });

            $view->with('siteSettings', $settings);
            $view->with('showAnalyticsConsent', !in_array(request()->cookie('analytics_consent'), ['yes', 'no'], true));
        });
    }
}
