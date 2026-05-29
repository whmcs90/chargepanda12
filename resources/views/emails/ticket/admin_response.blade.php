@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.ticket_admin_response.message', [
        'customer_name' => ($ticketMessage->ticket->user->first_name ? $ticketMessage->ticket->user->first_name . ' ' : '') . ($ticketMessage->ticket->user->last_name ?? ''),
        'reference_id' => $ticketMessage->ticket->reference_id,
        'message' => $ticketMessage->message_content,
        'url' => route('helpdesk.tickets.show', $ticketMessage->ticket->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
