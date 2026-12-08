<?php

namespace App\Providers;

use App\Models\Payment;
use Illuminate\Support\Facades\URL;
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
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('admin.layouts.app', function ($view): void {
            $view->with('pendingPaymentsCount', Payment::where('status', 'waiting_verification')->count());
        });
    }
}
