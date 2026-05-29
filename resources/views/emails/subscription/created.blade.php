@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_created.message', [
    'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
    'plan_name' => $subscription->name,
    'url' => route('frontend.subscriptions.show', [$subscription->id]),
    'site_name' => setting('app.name', 'ChargePanda')
    ]))) !!}
@endcomponent
