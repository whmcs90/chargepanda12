<?php

namespace App\Notifications\Order;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatus extends Notification
{
    use Queueable;

    public Order $order;

    public $status;

    /**
     * Create a new notification instance.
     *
     * @param Order $order
     */
    public function __construct(Order $order, $status = null)
    {
        $this->order = $order;
        $this->status = $status ?? $order->status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        if ($this->order->user_id == 0) {
            return ['mail'];
        }

        if ($notifiable->hasRole('customer')) {
            return ['mail', 'database'];
        } else {
            return ['database'];
        }
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail(mixed $notifiable)
    {
        if ($this->status == getConstant('ORDER_STATUS_PROCESSING')) {
            return (new MailMessage)
                ->subject(trans('email.order_processing.subject', [
                    'site_name' => setting('app.name'),
                    'order_date' => $this->order->created_at->format('F d, Y')
                ]))->markdown('emails.order.updated', [
                    'url' => route('ch_order_view', $this->order->encrypted_id),
                    'status' => 'Processing'
                ]);
        } else {
            return (new MailMessage)
                ->subject(trans('email.order_completed.subject', [
                    'site_name' => setting('site_name'),
                    'order_date' => $this->order->created_at->format('F d, Y')
                ]))->markdown('emails.order.updated', [
                    'url' => route('ch_order_view', $this->order->encrypted_id),
                    'status' => 'Completed'
                ]);
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray(mixed $notifiable)
    {
        return [
            'id' => $this->order->encrypted_id,
            'status' => $this->order->status
        ];
    }
}
