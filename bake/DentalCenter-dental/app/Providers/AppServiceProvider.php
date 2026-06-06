<?php

namespace App\Providers;

use App\Models\Language;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Schema::defaultStringLength(191);
        if (Schema::hasTable('languages')) {
            try {
                $locales = Language::getActiveLanguagesCode();
                if (!empty($locales)) {
                    config(['translatable.locales' => $locales]);
                }
            } catch (\Exception $e) {
                // Fallback to hardcoded locales in config/translatable.php
            }
        }

    }
}
