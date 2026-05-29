<?php

namespace App\Notifications\Ticket;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Ticket;

class TicketCreatedAdminNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Ticket $ticket;

    /**
     * Create a new notification instance.
     */
    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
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
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(trans('email.ticket_created_admin.subject', [
                'reference_id' => $this->ticket->reference_id,
                'subject' => $this->ticket->subject,
            ]))
            ->markdown('emails.ticket.ticket_created_admin', [
                'ticket' => $this->ticket,
                'message' => $this->ticket->messages->first()->message_content,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id' => $this->ticket->id,
            'reference_id' => $this->ticket->reference_id,
        ];
    }

    public function getMessageDetails($data)
    {
        return [
            'icon' => 'ti-headphone-alt',
            'text' => "A new Ticket [{$data['reference_id']}] is created.",
            'link' => route('ch-admin.ticket.show', [$data['id']]),
        ];
    }
}
