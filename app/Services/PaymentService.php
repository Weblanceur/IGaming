<?php

namespace App\Services;

use App\Models\Payment;
use App\Services\Payment\PaymentProcessorFactory;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * @param PaymentProcessorFactory $processorFactory
     */
    public function __construct(
        private readonly PaymentProcessorFactory $processorFactory
    ) {
    }

    /**
     * Обработать платеж
     *
     * @param int $userId
     * @param float $amount
     * @param string $method
     * @return Payment
     * @throws \InvalidArgumentException
     */
    public function processPayment(int $userId, float $amount, string $method): Payment
    {
        Log::info("Processing {$method} payment for user {$userId}, amount: {$amount}");

        // Создаем платеж
        $payment = Payment::create([
            'user_id' => $userId,
            'amount' => $amount,
            'method' => $method,
            'status' => 'pending',
        ]);

        // Получаем нужный процессор
        $processor = $this->processorFactory->make($method);

        // Обрабатываем платеж
        return $processor->process($payment);
    }
}
