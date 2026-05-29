@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_expired.message', [
        'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
        'reference_id' => $subscription->reference_id,
        'amount_due' => ch_format_price($subscription->price),
        'url' => route('frontend.subscriptions.show', $subscription->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
