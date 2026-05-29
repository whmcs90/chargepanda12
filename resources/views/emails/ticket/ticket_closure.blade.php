@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.ticket_closure.message', [
        'reference_id' => $ticket->reference_id,
        'customer_name' => ($ticket->user->first_name ? $ticket->user->first_name . ' ' : '') . ($ticket->user->last_name ?? ''),
        'category_name' => $ticket->category->name,
        'resolved_date' => now(),
        'status' => $ticket->status,
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
