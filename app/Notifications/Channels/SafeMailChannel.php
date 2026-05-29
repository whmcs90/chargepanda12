<?php

namespace App\Notifications\Channels;

use App\Models\NotificationFailure;
use Illuminate\Notifications\Channels\MailChannel;
use Illuminate\Notifications\Notification;
use Throwable;

class SafeMailChannel extends MailChannel
{
    public function send($notifiable, Notification $notification)
    {
        try {
            parent::send($notifiable, $notification);
        } catch (Throwable $e) {
            NotificationFailure::create([
                'notification_type' => get_class($notification),
                'notifiable_type' => get_class($notifiable),
                'notifiable_id' => $notifiable->getKey(),
                'channel' => 'mail',
                'exception' => $e->getMessage(),
                'data' => method_exists($notification, 'toArray')
                    ? $notification->toArray($notifiable)
                    : [],
            ]);
        }
    }
}

