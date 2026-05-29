@component('mail::message')
    # Billing Charge Notification

    We wanted to let you know that a billing charge has been applied to your account.

    @if ($status === 'Inactive')
        Your subscription is currently inactive. Please review and reactivate your subscription to continue enjoying our services.
    @elseif ($status === 'Expired')
        Your subscription has expired. Please renew your subscription to regain access to our services.
    @elseif ($status === 'Paused')
        Your subscription is currently paused. Please check your account to resume or manage your subscription.
    @elseif ($status === 'Cancelled')
        Your subscription has been cancelled. If this was a mistake or if you want to re-subscribe, please contact us.
    @else
        Your subscription status is currently unknown. Please contact support for more details.
    @endif

    Thank you for your attention.

    Thanks,
    {{ config('app.name') }}
@endcomponent
