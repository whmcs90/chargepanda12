<?php

namespace App\Listeners\Subscription;

use App\Events\Subscription\SubscriptionStatusChanged;
use App\Jobs\Subscription\SendSubscriptionNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SubscriptionStatusChangeListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(SubscriptionStatusChanged $event)
    {
        $subscription = $event->subscription;
        $newStatus = $event->newStatus;

        switch ($newStatus) {
            case getConstant('SUBSCRIPTION_STATUS_ACTIVE'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_ACTIVE'));
                // Additional logic like granting access
                break;

            case getConstant('SUBSCRIPTION_STATUS_TRIAL'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_TRIAL'));
                // Set trial end date, etc.
                break;

            case getConstant('SUBSCRIPTION_STATUS_INACTIVE'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_INACTIVE'));
                // Handle restricted access, etc.
                break;

            case getConstant('SUBSCRIPTION_STATUS_CANCELLED'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_CANCELLED'));
                // Revoke access, etc.
                break;

            case getConstant('SUBSCRIPTION_STATUS_PAUSED'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_PAUSED'));
                // Disable access temporarily, etc.
                break;

            case getConstant('SUBSCRIPTION_STATUS_EXPIRED'):
                SendSubscriptionNotification::dispatch($subscription, getConstant('SUBSCRIPTION_STATUS_EXPIRED'));
                // Revoke access, send renewal prompt, etc.
                break;
        }
    }
}
