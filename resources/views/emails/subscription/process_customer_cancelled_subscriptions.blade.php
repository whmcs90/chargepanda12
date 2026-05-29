@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.process_customer_cancelled_subscriptions.message', [
        'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
        'reference_id' => $subscription->reference_id,
        'url' => route('frontend.subscriptions.show', $subscription->id),
    ]))) !!}
@endcomponent
