@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.ticket_created.message', [
        'customer_name' => ($ticket->user->first_name ? $ticket->user->first_name . ' ' : '') . ($ticket->user->last_name ?? ''),
        'reference_id' => $ticket->reference_id,
        'message' => $message,
        'url' => route('helpdesk.tickets.show', $ticket->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
