<?php

namespace App\Services\Payment\Processors;

use App\Events\PaymentFailed;
use App\Events\PaymentProcessed;
use App\Models\Payment;
use App\Services\Payment\Contracts\PaymentProcessorInterface;
use Illuminate\Support\Facades\Log;

class CardPaymentProcessor implements PaymentProcessorInterface
{
    /**
     * Обработать карточный платеж
     *
     * @param Payment $payment
     * @return Payment
     */
    public function process(Payment $payment): Payment
    {
        Log::info("Processing card payment for user {$payment->user_id}");

        try {
            // Имитация запроса к платежному шлюзу
            $response = file_get_contents("https://example.com/pay?uid={$payment->user_id}&sum={$payment->amount}");

            if ($response === "OK") {
                $payment->status = 'success';
                $payment->save();

                event(new PaymentProcessed($payment, 'card'));

                Log::info("Card payment successful for user {$payment->user_id}");
            } else {
                $payment->status = 'fail';
                $payment->save();

                event(new PaymentFailed($payment, 'card', 'Payment gateway returned error'));

                Log::warning("Card payment failed for user {$payment->user_id}");
            }
        } catch (\Exception $e) {
            $payment->status = 'fail';
            $payment->save();

            event(new PaymentFailed($payment, 'card', $e->getMessage()));

            Log::error("Card payment error for user {$payment->user_id}: {$e->getMessage()}");
        }

        return $payment;
    }
}

