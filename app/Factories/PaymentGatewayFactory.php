<?php

namespace App\Factories;

use App\Contracts\PaymentGatewayContract;
use App\PaymentGateways\AuthorizeNet\AuthorizeNetGateway;
use App\PaymentGateways\Braintree\BraintreeGateway;
use App\PaymentGateways\OfflinePayments\OfflinePaymentsGateway;
use App\PaymentGateways\PayPal\PayPalGateway;
use App\PaymentGateways\Razorpay\RazorpayGateway;
use App\PaymentGateways\Stripe\StripeGateway;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    /**
     * Create a payment gateway instance by its identifier.
     *
     * @param string $gatewayIdentifier
     * @return PaymentGatewayContract
     *
     * @throws InvalidArgumentException
     */
    public function make(string $gatewayIdentifier): PaymentGatewayContract
    {
        // TODO: move to settings
        $gateways = config('payment_gateways', [
            'offline_payments' => OfflinePaymentsGateway::class,
            'authorize_net' => AuthorizeNetGateway::class,
            'stripe' => StripeGateway::class,
            'paypal' => PayPalGateway::class,
            'braintree' => BraintreeGateway::class,
            'razorpay' => RazorpayGateway::class,
        ]);

        if (!isset($gateways[$gatewayIdentifier])) {
            throw new InvalidArgumentException("Payment gateway [{$gatewayIdentifier}] is not configured.");
        }

        $className = $gateways[$gatewayIdentifier];

        if (!class_exists($className)) {
            throw new InvalidArgumentException("Payment gateway class [{$className}] does not exist.");
        }

        $gateway = app($className);

        if (!$gateway instanceof PaymentGatewayContract) {
            throw new InvalidArgumentException("Payment gateway [{$className}] must implement PaymentGatewayContract.");
        }

        return $gateway;
    }
}
