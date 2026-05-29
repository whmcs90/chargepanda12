<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayContract
{
    public function isConfigured(): bool;

    public function processPayment(Order $order);

    public function completePurchase(Order $order);

    public function processIPN();

    public function getToken();

    public function renderForm();

    public function getLabel(): string;

    public function getIdentifier(): string;
}
