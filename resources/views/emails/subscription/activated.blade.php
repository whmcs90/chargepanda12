@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_activated.message', [
    'reference_id' => $subscription->reference_id ,
    'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
    'url' => route('frontend.subscriptions.show', [$subscription->id]),
    'site_name' => setting('app.name', 'ChargePanda')
    ]))) !!}
@endcomponent
