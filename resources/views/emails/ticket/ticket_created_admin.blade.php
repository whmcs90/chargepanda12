@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.ticket_created_admin.message', [
        'reference_id' => $ticket->reference_id,
        'customer_name' => ($ticket->user->first_name ? $ticket->user->first_name . ' ' : '') . ($ticket->user->last_name ?? ''),
        'message' => $message,
        'url' => route('ch-admin.ticket.show', $ticket->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
