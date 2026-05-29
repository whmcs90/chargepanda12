@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_trial_cancelled.message', [
        'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
        'reference_id' => $subscription->reference_id,
        'url' => route('frontend.subscriptions.show', $subscription->id),
        'site_name' => setting('app.name', 'ChargePanda')
    ]))) !!}
@endcomponent
