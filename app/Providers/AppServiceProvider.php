<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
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
        // Pagination memakai tampilan Bootstrap 5 (bawaan Laravel memakai Tailwind).
        Paginator::useBootstrapFive();

        // Nama hari & bulan pada tanggal tampil dalam Bahasa Indonesia.
        Carbon::setLocale(config('app.locale'));
    }
}
