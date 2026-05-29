<?php

namespace App\Observers;

use App\Models\Order;
use App\Notifications\Order\OrderCreatedNotification;
use App\Notifications\Order\OrderStatus;
use App\Notifications\Subscription\SubscriptionRenewalOrderNotification;
use App\Services\SubscriptionService;
use App\Services\WebhookService;
use Spatie\WebhookServer\WebhookCall;

class OrderObserver
{
    protected SubscriptionService $subscriptionService;
    protected WebhookService $webhookService;

    public function __construct(SubscriptionService $subscriptionService, WebhookService $webhookService)
    {
        $this->subscriptionService = $subscriptionService;
        $this->webhookService = $webhookService;
    }

    public function created(Order $order): void
    {
        if ($order->order_type == getConstant('BILLING_ONETIME')) {
            $order->user->notify(new OrderCreatedNotification($order));

            // handle the webhooks
            $webhooks = $this->webhookService->findByEvent('order.created');
            if ($webhooks) {
                $secretKey = config('app.webhook_secret_key');
                $payload = [ 'order' => $order ];
                $signature = hash_hmac('sha256', json_encode($payload) , $secretKey);

                foreach ($webhooks as $webhook) {
                    WebhookCall::create()
                        ->url($webhook->url)
                        ->payload($payload)
                        ->useSecret($signature)
                        ->dispatch();
                }
            }

        } elseif ($order->order_type == getConstant('BILLING_SUBSCRIPTION')) {
            $orders = Order::where('subscription_id', $order->subscription_id)
                ->where('status', getConstant('ORDER_STATUS_PENDING'))
                ->get();

            if ($orders->count() > 0) {
                $firstOrder = $orders->first();
                $subscription = $this->subscriptionService->getById($firstOrder->subscription_id);
                if ($subscription) {
                    $subscription->user->notify(new SubscriptionRenewalOrderNotification($subscription));
                    return;
                }
            }
        }
    }

    public function updated(Order $order): void
    {
        if ($order->isDirty('status')) {
            // handle the webhooks
            $webhooks = $this->webhookService->findByEvent('order.status.change');
            if ($webhooks) {
                $secretKey = config('app.webhook_secret_key');
                $payload = [ 'order' => $order ];
                $signature = hash_hmac('sha256', json_encode($payload) , $secretKey);

                foreach ($webhooks as $webhook) {
                    WebhookCall::create()
                        ->url($webhook->url)
                        ->payload($payload)
                        ->useSecret($signature)
                        ->dispatch();
                }
            }

            $oldStatus = $order->getOriginal('status');
            $newStatus = $order->status;

            if ($newStatus == getConstant('ORDER_STATUS_COMPLETED')) {
                $order->user->notify(new OrderStatus($order, getConstant('ORDER_STATUS_COMPLETED')));
            } elseif ($newStatus == getConstant('ORDER_STATUS_PENDING')) {
                $order->user->notify(new OrderStatus($order, getConstant('ORDER_STATUS_PENDING')));
            }
        }
    }
}
