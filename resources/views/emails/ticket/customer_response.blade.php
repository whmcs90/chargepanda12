@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.customer_response.message', [
        'customer_name' => ($ticketMessage->user->first_name ? $ticketMessage->user->first_name . ' ' : '') . ($ticketMessage->user->last_name ?? ''),
        'reference_id' => $ticketMessage->ticket->reference_id,
        'message_content' => $ticketMessage->message_content,
        'url' => route('ch-admin.ticket.show', $ticketMessage->ticket->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
