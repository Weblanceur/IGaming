<?php

namespace App\Services\Payment\Processors;

use App\Events\PaymentProcessed;
use App\Models\Payment;
use App\Services\Payment\Contracts\PaymentProcessorInterface;
use Illuminate\Support\Facades\Log;

class CryptoPaymentProcessor implements PaymentProcessorInterface
{
    /**
     * Обработка платежей в криптовалюте
     *
     * @param Payment $payment
     * @return Payment
     */
    public function process(Payment $payment): Payment
    {
        Log::info("Processing crypto payment for user {$payment->user_id}");

        // Криптоплатежи обычно требуют подтверждения
        $payment->status = 'processing';
        $payment->save();

        event(new PaymentProcessed($payment, 'crypto'));

        Log::info("Crypto payment set to processing for user {$payment->user_id}");

        return $payment;
    }
}

