<?php

namespace App\Providers;

use Illuminate\Support\Facades\{App, Schema};
use Illuminate\Support\ServiceProvider;
use App\Models\{Brand, Categories, Companies, Payment, PosRegisters, Products, Purchase, Qualitys, Sale, SubCategory, Units, User, Warehouses};
use App\Observers\ActivityObserver;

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
        App::setLocale(session('locale', 'en'));
        Schema::defaultStringLength(191);

        foreach ([Products::class, Sale::class, Purchase::class, User::class, Companies::class, Payment::class, Categories::class, SubCategory::class, Brand::class, Units::class, Warehouses::class, Qualitys::class, PosRegisters::class] as $model) {
            $model::observe(ActivityObserver::class);
        }

    }
}
