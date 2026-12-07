<?php

namespace App\Providers;

use App\Models\Book;
use App\Models\Coffee;
use App\Observers\StockObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Book::observe(StockObserver::class);
        Coffee::observe(StockObserver::class);
    }
}