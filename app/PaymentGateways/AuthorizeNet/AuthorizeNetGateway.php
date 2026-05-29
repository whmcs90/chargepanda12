<?php

namespace App\PaymentGateways\AuthorizeNet;

use AllowDynamicProperties;
use App\Contracts\PaymentGatewayContract;
use App\Models\Order;

#[AllowDynamicProperties]
class AuthorizeNetGateway implements PaymentGatewayContract
{
    public function processPayment(Order $order)
    {
    }

    public function completePurchase(Order $order)
    {
        // TODO: Implement completePurchase() method.
    }

    public function processIPN()
    {
        // TODO: Implement processIPN() method.
    }

    public function isConfigured(): bool
    {
        return setting('authorize_net.enabled') == 'yes' &&
            !empty(\setting('authorize_net.title')) &&
            !empty(\setting('authorize_net.description'));
    }

    public function getToken()
    {
        // TODO: Implement getToken() method.
    }

    public function renderForm(): string
    {
        // TODO: Implement renderForm() method.
    }

    public function getLabel(): string
    {
        return setting('authorize_net.title', 'Authorize.Net');
    }

    public function getIdentifier(): string
    {
        return 'authorize_net';
    }
}
