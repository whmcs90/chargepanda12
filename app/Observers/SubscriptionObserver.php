<?php

namespace App\Observers;

use App\Models\Subscription;
use App\Services\WebhookService;
use App\Notifications\Subscription\SubscriptionCreated;
use App\Notifications\Subscription\SubscriptionStatusNotification;
use App\Notifications\Subscription\SubscriptionTrialStatusNotification;
use App\Notifications\Subscription\SubscriptionTrialManualCancelNotification;
use App\Notifications\Subscription\SubscriptionManualCancelNotification;
use App\Notifications\Subscription\SubscriptionReactiveNotification;
use App\Notifications\Subscription\ProcessCustomerCancelledSubscriptionsNotification;
use Spatie\WebhookServer\WebhookCall;

class SubscriptionObserver
{
    protected WebhookService $webhookService;

    public function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    /**
     * Handle the Subscription "created" event.
     */
    public function created(Subscription $subscription): void
    {
        $subscription->user->notify(new SubscriptionCreated($subscription));

        // handle the webhooks
        $webhooks = $this->webhookService->findByEvent('subscription.created');
        if ($webhooks) {
            $secretKey = config('app.webhook_secret_key');
            $payload = [ 'subscription' => $subscription, 'last_order' => $subscription->lastOrder() ];
            $signature = hash_hmac('sha256', json_encode($payload) , $secretKey);

            foreach ($webhooks as $webhook) {
                WebhookCall::create()
                    ->url($webhook->url)
                    ->payload($payload)
                    ->useSecret($signature)
                    ->dispatch();
            }
        }
    }

    /**
     * Handle the Subscription "updated" event.
     */
    public function updated(Subscription $subscription): void
    {
        if ($subscription->isDirty('status')) {
            // handle the webhooks
            $webhooks = $this->webhookService->findByEvent('subscription.status.change');
            if ($webhooks) {
                $secretKey = config('app.webhook_secret_key');
                $payload = [ 'subscription' => $subscription, 'last_order' => $subscription->lastOrder() ];
                $signature = hash_hmac('sha256', json_encode($payload) , $secretKey);

                foreach ($webhooks as $webhook) {
                    WebhookCall::create()
                        ->url($webhook->url)
                        ->payload($payload)
                        ->useSecret($signature)
                        ->dispatch();
                }
            }

            $originalStatus = $subscription->getOriginal('status');
            $newStatus = $subscription->status;

            if ($originalStatus === getConstant('SUBSCRIPTION_STATUS_TRIAL') || $newStatus === getConstant('SUBSCRIPTION_STATUS_TRIAL')) {
                if ($newStatus === getConstant('SUBSCRIPTION_STATUS_TRIAL')) {
                    $subscription->user->notify(new SubscriptionTrialStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_TRIAL')));
                    return;
                } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_INACTIVE')) {
                    $subscription->user->notify(new SubscriptionTrialStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_INACTIVE')));
                    return;
                } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_CANCELLED')) {
                    $subscription->user->notify(new SubscriptionTrialStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_CANCELLED')));
                    return;
                } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_SUSPENDED')) {
                    $subscription->user->notify(new SubscriptionTrialStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_SUSPENDED')));
                    return;
                } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_EXPIRED')) {
                    $subscription->user->notify(new SubscriptionTrialStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_EXPIRED')));
                    return;
                }
            }

            if ($originalStatus === getConstant('SUBSCRIPTION_STATUS_ACTIVE') && $newStatus === getConstant('SUBSCRIPTION_STATUS_CANCELLED') && $subscription->cancellation_reason === getConstant('CR_CUSTOMER_REQUESTED') && $subscription->cancelled_at || $originalStatus === getConstant('SUBSCRIPTION_STATUS_TRIAL') && $newStatus === getConstant('SUBSCRIPTION_STATUS_CANCELLED') && $subscription->cancellation_reason === getConstant('CR_CUSTOMER_REQUESTED') && $subscription->cancelled_at) {
                $subscription->user->notify(new ProcessCustomerCancelledSubscriptionsNotification($subscription));
            }

            if ($newStatus === getConstant('SUBSCRIPTION_STATUS_ACTIVE')) {
                $subscription->user->notify(new SubscriptionStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_ACTIVE')));
                return;
            } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_CANCELLED')) {
                $subscription->user->notify(new SubscriptionStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_CANCELLED')));
                return;
            } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_SUSPENDED')) {
                $subscription->user->notify(new SubscriptionStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_SUSPENDED')));
                return;
            } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_PAST_DUE')) {
                $subscription->user->notify(new SubscriptionStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_PAST_DUE')));
                return;
            } elseif ($newStatus === getConstant('SUBSCRIPTION_STATUS_EXPIRED')) {
                $subscription->user->notify(new SubscriptionStatusNotification($subscription, getConstant('SUBSCRIPTION_STATUS_EXPIRED')));
                return;
            }
        }

        if ($subscription->isDirty('cancelled_at') && $subscription->isDirty('cancellation_reason')) {
            $originalStatus = $subscription->getOriginal('status');
            $newStatus = $subscription->status;

            $oldCancelledAt = $subscription->getOriginal('cancelled_at');
            $newCancelledAt = $subscription->cancelled_at;

            $oldCancellationReason = $subscription->getOriginal('cancellation_reason');
            $newCancellationReason = $subscription->cancellation_reason;

            if ($subscription->user_id === auth()->id() && $subscription->cancelled_at) {
                if ($originalStatus === getConstant('SUBSCRIPTION_STATUS_ACTIVE')) {
                    $subscription->user->notify(new SubscriptionManualCancelNotification($subscription));
                    return;
                } elseif ($originalStatus === getConstant('SUBSCRIPTION_STATUS_TRIAL')) {
                    $subscription->user->notify(new SubscriptionTrialManualCancelNotification($subscription));
                    return;
                }
            } elseif ($subscription->user_id === auth()->id() && $newCancelledAt === null && $newCancellationReason === null) {
                $subscription->user->notify(new SubscriptionReactiveNotification($subscription));
                return;
            }
        }
    }

    /**
     * Handle the Subscription "deleted" event.
     */
    public function deleted(Subscription $subscription): void
    {
        //
    }

    /**
     * Handle the Subscription "restored" event.
     */
    public function restored(Subscription $subscription): void
    {
        //
    }

    /**
     * Handle the Subscription "force deleted" event.
     */
    public function forceDeleted(Subscription $subscription): void
    {
        //
    }
}
