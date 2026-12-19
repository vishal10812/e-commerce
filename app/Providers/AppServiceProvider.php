<?php

namespace App\Providers;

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
        View::composer('layouts.customer', function ($view): void {
            $user = auth()->user();
            $cartCount = 0;

            if ($user) {
                $cartCount = (int) $user->cart()
                    ->withSum('items', 'quantity')
                    ->first()
                    ?->items_sum_quantity;
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
