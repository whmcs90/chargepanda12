<?php

namespace App\Notifications\Subscription;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Subscription $subscription;
    public $type;
    protected array $templateMap = [];

    public function __construct($subscription, $type)
    {
        $this->subscription = $subscription;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $this->templateMap = [
            getConstant('SUBSCRIPTION_STATUS_ACTIVE') => 'activated',
            getConstant('SUBSCRIPTION_STATUS_TRIAL') => 'emails.subscription.trial_started',
            getConstant('SUBSCRIPTION_STATUS_INACTIVE') => 'emails.subscription.inactive',
            getConstant('SUBSCRIPTION_STATUS_CANCELLED') => 'cancelled',
            getConstant('SUBSCRIPTION_STATUS_PAUSED') => 'emails.subscription.paused',
            getConstant('SUBSCRIPTION_STATUS_EXPIRED') => 'expired',
            getConstant('SUBSCRIPTION_STATUS_PAST_DUE') => 'past_due',
            getConstant('SUBSCRIPTION_STATUS_SUSPENDED') => 'suspended',
        ];

        if (isset($this->templateMap[$this->type])) {
            return (new MailMessage)
                ->subject(trans('email.subscription_'.$this->templateMap[$this->type].'.subject', [
                    'reference_id' => $this->subscription->reference_id,
                    'status' => getConstantLabel('subscription_status', $this->subscription->status),
                ]))
                ->markdown('emails.subscription.'.$this->templateMap[$this->type], ['subscription' => $this->subscription]);
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Subscription #' . $this->subscription->reference_id . ' is '.getConstantLabel('subscription_status', $this->subscription->status),
            'reference_id' => $this->subscription->reference_id,
        ];
    }
}
