<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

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
        Model::preventLazyLoading(! app()->isProduction());

        ViewFacade::composer('layouts.app', function (View $view): void {
            $cartCount = auth()->check()
                ? (int) Cart::query()->where('user_id', auth()->id())->sum('quantity')
                : 0;

            $view->with('navCartCount', $cartCount);
        });
    }
}
