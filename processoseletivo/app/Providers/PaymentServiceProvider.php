<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Payments\Gateway1;
use App\Services\Payments\Gateway2;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Gateway1::class, fn() => new Gateway1());
        $this->app->singleton(Gateway2::class, fn() => new Gateway2());
    }
}
