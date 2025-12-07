<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * @param PaymentService $paymentService
     */
    public function __construct(
        private readonly PaymentService $paymentService
    ) {
    }

    /**
     * Обработать платеж
     *
     * @param PaymentRequest $request
     * @return JsonResponse
     */
    public function pay(PaymentRequest $request): JsonResponse
    {
        try {
            $payment = $this->paymentService->processPayment(
                $request->input('uid'),
                $request->input('sum'),
                $request->input('method')
            );

            $statusMessages = [
                'success' => 'Платеж успешно обработан',
                'processing' => 'Платеж обрабатывается, ожидайте подтверждения',
                'fail' => 'Ошибка при обработке платежа',
            ];

            $message = $statusMessages[$payment->status] ?? 'Платеж создан';

            return response()->json([
                'success' => $payment->status !== 'fail',
                'data' => [
                    'payment_id' => $payment->id,
                    'status' => $payment->status,
                    'amount' => $payment->amount,
                    'method' => $payment->method,
                ],
                'message' => $message,
            ], $payment->status === 'success' ? 200 : 202);

        } catch (\InvalidArgumentException $e) {
            Log::error("Payment processing error: {$e->getMessage()}");

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);

        } catch (\Exception $e) {
            Log::error("Unexpected payment error: {$e->getMessage()}");

            return response()->json([
                'success' => false,
                'message' => 'Произошла ошибка при обработке платежа',
            ], 500);
        }
    }
}
