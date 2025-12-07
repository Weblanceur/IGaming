<?php

namespace App\Services\Payment\Contracts;

use App\Models\Payment;

interface PaymentProcessorInterface
{
    /**
     * Обработка платежа
     *
     * @param Payment $payment
     * @return Payment
     */
    public function process(Payment $payment): Payment;
}

