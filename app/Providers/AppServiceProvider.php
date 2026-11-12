<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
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
        View::composer('*', function ($view) {

            // =========================
            // DATA KERANJANG
            // =========================
            $cartItems = collect();

            if (auth()->check()) {

                $cart = Cart::with('items.product')
                    ->where('user_id', auth()->id())
                    ->first();

                $cartItems = $cart?->items ?? collect();
            }

            // =========================
            // DATA KATEGORI
            // =========================
            $categories = Category::all();

            // =========================
            // KIRIM KE SEMUA VIEW
            // =========================
            $view->with([
                'cartItems' => $cartItems,
                'categories' => $categories,
            ]);
        });
    }
}
