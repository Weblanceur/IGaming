<?php

namespace App\Providers;

use App\Services\Payment\PaymentProcessorFactory;
use App\Services\Payment\Processors\CardPaymentProcessor;
use App\Services\Payment\Processors\CryptoPaymentProcessor;
use Illuminate\Support\ServiceProvider;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Регистрируем процессоры как singleton
        $this->app->singleton(CardPaymentProcessor::class);
        $this->app->singleton(CryptoPaymentProcessor::class);

        // Регистрируем фабрику процессоров (Strategy pattern)
        $this->app->singleton(PaymentProcessorFactory::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

