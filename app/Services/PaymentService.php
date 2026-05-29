<?php

namespace App\Services;

use App\Contracts\PaymentGatewayContract;
use Illuminate\Contracts\Container\BindingResolutionException;

class PaymentService
{
    protected PaymentGatewayContract $paymentGateway;

    public function __construct(PaymentGatewayContract $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    /**
     * @throws BindingResolutionException
     */
    public static function setGateway($provider)
    {
        return app()->make('paymentGateway', ['provider' => $provider]);
    }

    public function processPayment(OrderService $orderService)
    {
        return $this->paymentGateway->processPayment($orderService);
    }

    public function completePurchase(OrderService $orderService): void
    {
        $this->paymentGateway->completePurchase($orderService);
    }

    public function processIPN(): void
    {
        $this->paymentGateway->processIPN();
    }
}
