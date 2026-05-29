@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_suspended.message', [
        'reference_id' => $subscription->reference_id,
        'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
        'amount_due' => ch_format_price($subscription->price),
        'url' => route('frontend.subscriptions.show', $subscription->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
