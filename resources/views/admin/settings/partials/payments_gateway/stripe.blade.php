<div class="mb-3 row">
    <label for="settings[stripe][enabled]" class="col-sm-2 control-label">Enable Stripe</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[stripe][enabled]" name="settings[stripe][enabled]">
            <option value="yes" @if ( old('settings.stripe.enabled', setting('stripe.enabled')) == 'yes' ) SELECTED @endif>Yes</option>
            <option value="no" @if ( old('settings.stripe.enabled', setting('stripe.enabled')) == 'no' ) SELECTED @endif>No</option>
        </select>
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[stripe][sandbox_mode]" class="col-sm-2 control-label">Enable Test mode</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[stripe][sandbox_mode]" name="settings[stripe][sandbox_mode]">
            <option value="yes" @if ( old('settings.stripe.sandbox_mode', setting('stripe.sandbox_mode')) == 'yes' ) SELECTED @endif>Yes</option>
            <option value="no" @if ( old('settings.stripe.sandbox_mode', setting('stripe.sandbox_mode')) == 'no' ) SELECTED @endif>No</option>
        </select>
        <p class="lh-1 mt-2" style="font-size: 12px;">Please use <strong>Test Account Settings</strong> below if Test mode is enabled.</p>
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[stripe][order_status]" class="col-sm-2 control-label">Default Order Status</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[stripe][order_status]" name="settings[stripe][order_status]">
            @foreach(getConstants('order_status') as $key => $value)
                @if($key != '0')
                    <option value="{{ $key }}" {{ (old('settings.stripe.order_status', setting('stripe.order_status', '0')) == $key ? 'selected' : '') }}>
                        {{ $value }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>
</div>

<h3 class="sub-settings">Stripe Account Settings</h3>

<div class="mb-3 row">
    <label for="settings[stripe][pk]" class="col-sm-2 control-label">Stripe Publishable key</label>
    <div class="col-sm-4">
        <input type="password" class="form-control" id="settings[stripe][pk]" name="settings[stripe][pk]" value="{{ old('settings.stripe.pk', setting('stripe.pk')) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[stripe][sk]" class="col-sm-2 control-label">Stripe Secret key</label>
    <div class="col-sm-4">
        <input type="password" class="form-control" id="settings[stripe][sk]" name="settings[stripe][sk]" value="{{ old('settings.stripe.sk', setting('stripe.sk')) }}">
    </div>
</div>
