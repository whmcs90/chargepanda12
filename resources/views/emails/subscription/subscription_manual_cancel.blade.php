@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_manual_cancel.message', [
        'customer_name' => ($subscription->user->first_name ? $subscription->user->first_name . ' ' : '') . ($subscription->user->last_name ?? ''),
        'reference_id' => $subscription->reference_id,
        'next_billing_date' => $subscription->next_billing_date->format('F j, Y'),
        'url' => route('frontend.subscriptions.show', $subscription->id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
