<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\PaymentProcessorInterface;
use App\Services\Payment\Processors\CardPaymentProcessor;
use App\Services\Payment\Processors\CryptoPaymentProcessor;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

class PaymentProcessorFactory
{
    /**
     * Маппинг методов оплаты на классы процессоров
     *
     * @var array<string, class-string<PaymentProcessorInterface>>
     */
    protected array $processors = [
        'card' => CardPaymentProcessor::class,
        'crypto' => CryptoPaymentProcessor::class,
    ];

    /**
     * @param Container $container
     */
    public function __construct(
        private readonly Container $container
    ) {
    }

    /**
     * Получить процессор для метода оплаты
     *
     * @param string $method
     * @return PaymentProcessorInterface
     * @throws InvalidArgumentException|BindingResolutionException
     */
    public function make(string $method): PaymentProcessorInterface
    {
        if (!isset($this->processors[$method])) {
            throw new InvalidArgumentException("Unknown payment method: {$method}");
        }

        return $this->container->make($this->processors[$method]);
    }

    /**
     * Получить список доступных методов оплаты
     *
     * @return array<string>
     */
    public function getAvailableMethods(): array
    {
        return array_keys($this->processors);
    }

    /**
     * Проверить, поддерживается ли метод оплаты
     *
     * @param string $method
     * @return bool
     */
    public function supports(string $method): bool
    {
        return isset($this->processors[$method]);
    }
}
