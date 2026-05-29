@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.ticket_status_update.message', [
        'reference_id' => $ticket->reference_id,
        'status' => $ticket->status,
        'customer_name' => ($ticket->user->first_name ? $ticket->user->first_name . ' ' : '') . ($ticket->user->last_name ?? ''),
        'category_name' => $ticket->category->name,
        'updated_date' => $ticket->updated_at->format('M d, Y'),
        'url' => route('helpdesk.tickets.show', $ticket->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
