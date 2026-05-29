@push('ch_header')
    <script>
        window.razorpayConfig = {
            key: @json($key),
            name: @json($name),
            description: @json($description),
            theme: { color: @json($theme_color) },
        };
    </script>
@endpush

<div class="razorpay mt-3" v-show="paymentMethod === '{{ $id }}'">
    <p class="mb-1">{{ __('checkout.Complete your order securely with Razorpay.') }}</p>
    <p class="text-muted" style="font-size: 0.9rem;">
        {{ __('checkout.A secure Razorpay popup will open to verify your payment details.') }}
    </p>
</div>
