<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use App\Services\InventoryStats;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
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
        Paginator::useBootstrapFive();

        Carbon::setLocale('id');

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Ringkasan statistik di-cache; bersihkan setiap data induk berubah
        // agar angka di beranda dan dashboard tidak pernah basi.
        $lupakanRingkasan = function (): void {
            $this->app->make(InventoryStats::class)->forget();
        };

        foreach ([Item::class, Category::class, Location::class, User::class] as $model) {
            $model::saved($lupakanRingkasan);
            $model::deleted($lupakanRingkasan);
        }
    }
}
