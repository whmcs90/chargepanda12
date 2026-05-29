<?php

namespace App\PaymentGateways\Stripe;

use App\Contracts\PaymentGatewayContract;
use App\Models\Order;
use App\Services\OrderService;
use Omnipay\Omnipay;

class StripeGateway implements PaymentGatewayContract
{
    public function __construct(protected OrderService $orderService)
    {
    }

    public function processPayment(Order $order)
    {
        $purchased_items = [];

        foreach ($order->items as $item) {
            $purchased_items[] = [
                'name' => $item->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ];
        }

        $gateway = Omnipay::create('Stripe');

        $response = $gateway->purchase([
            'amount' => $order->total,
            'currency' => setting('currency', 'USD'),
            'apiKey' => setting("stripe.sk"),
            'token' => request('stripe_token'),
            'description' => 'Order#' . $order->id,
            'level3' => [
                'merchant_reference' => $order->id,
                'line_items' => $purchased_items,
            ],
        ])->send();

        if ($response->isSuccessful()) {
            $status = setting('stripe.order_status', getConstant('ORDER_STATUS_PROCESSING'));
            $tx_id = $response->getTransactionReference();
            $order->update(['transaction_id' => $tx_id]);
            $this->orderService->handlePostPaymentFlow($order, $status);
            return response()->json(['redirect_url' => route('ch_order_submitted', [$order->encrypted_id])]);
        } else {
            $order->update(['status' => getConstant('ORDER_STATUS_FAILED')]);
            return response()->json(['redirect_url' => route('ch_order_failed', [$order->encrypted_id])]);
        }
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
        return setting('stripe.enabled', 'yes') == 'yes' && (setting('stripe.pk') != '' && setting('stripe.sk') != '');
    }

    public function getToken()
    {
        // TODO: Implement getToken() method.
    }

    public function renderForm(): array
    {
        return [
            'id' => $this->getIdentifier(),
        ];
    }

    public function getLabel(): string
    {
        return setting('stripe.title', 'Stripe');
    }

    public function getIdentifier(): string
    {
        return 'stripe';
    }
}
