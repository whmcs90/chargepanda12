<div class="accordion accordion-flush" id="payment-gateways">
    @foreach(config('payments_gateway') as $key => $paymentGateway)
        @if(!$paymentGateway['enabled'])
            @continue
        @endif
        <div class="accordion-item">
            <h2 class="accordion-header" id="paypal-heading">
                <button class="accordion-button {{session('active_tab') == $key ? '' : 'collapsed'}}"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#{{$key}}"
                        aria-expanded="false"
                        aria-controls="{{$key}}">
                    {{$paymentGateway['name']}}
                </button>
            </h2>
            <div id="{{$key}}" class="accordion-collapse collapse {{session('active_tab') == $key ? 'show' : ''}}" aria-labelledby="paypal-heading" data-bs-parent="#payment-gateways">
                <div class="accordion-body">
                    @include('admin.settings.partials.payments_gateway.' . $key)
                </div>
            </div>
        </div>
    @endforeach
</div>

<input type="hidden" id="active_tab" name="active_tab" value="{{session('active_tab') == 'paypal' || is_null(session('active_tab')) ? 'paypal' : session('active_tab')}}">

@push('scripts')
    <script>
        $('.accordion-collapse').on('shown.bs.collapse', function (e) {
            let target = $(e.target).attr("id"); // activated tab
            $('#active_tab').val(target);
        });
    </script>
@endpush
