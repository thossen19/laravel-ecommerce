<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        Schema::defaultStringLength(191);
        
        // Share settings globally with all views
        $this->shareSettings();
    }
    
    private function shareSettings(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function (\Illuminate\View\View $view) {
            $headerLogo = \App\Models\Setting::getValue('header_logo');
            $footerLogo = \App\Models\Setting::getValue('footer_logo');
            
            $view->with(['headerLogo' => $headerLogo, 'footerLogo' => $footerLogo]);
        });
    }
}
