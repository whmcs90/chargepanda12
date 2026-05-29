@component('mail::message')
    {!! trim(preg_replace('/\h+/', ' ', trans('email.subscription_renewal_order.message', [
        'customer_name' => ($order->user->first_name ? $order->user->first_name . ' ' : '') . ($order->user->last_name ?? ''),
        'reference_id' => $reference_id,
        'order_reference' => $order->order_reference,
        'amount_due' => ch_format_price($order->total, $order->currency),
        'url' => route('frontend.order.pay', $order->encrypted_id),
        'site_name' => setting('app.name'),
    ]))) !!}
@endcomponent
