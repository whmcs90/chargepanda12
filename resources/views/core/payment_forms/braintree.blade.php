@push('ch_header')
    <script src="https://js.braintreegateway.com/web/dropin/1.43.0/js/dropin.js"></script>
@endpush

<div class="form-row mb-3" v-show="paymentMethod === '{{$id}}'">
    <div id="dropin-container"></div>
    <input type="hidden" id="nonce-input" name="payment_method_nonce">
</div>
