<div class="mb-3 row">
    <label for="settings[braintree][enabled]" class="col-sm-2 control-label">Enable Braintree</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[braintree][enabled]" name="settings[braintree][enabled]">
            <option value="no" @if ( old('settings.braintree.enabled', setting('braintree.enabled')) == 'no' ) SELECTED @endif> No </option>
            <option value="yes" @if ( old('settings.braintree.enabled', setting('braintree.enabled')) == 'yes' ) SELECTED @endif> Yes </option>
        </select>
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[braintree][sandbox_mode]" class="col-sm-2 control-label">Enable Sandbox Mode</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[braintree][sandbox_mode]" name="settings[braintree][sandbox_mode]">
            <option value="yes" @if ( old('settings.braintree.sandbox_mode', setting('braintree.sandbox_mode')) == 'yes' ) SELECTED @endif>Yes</option>
            <option value="no" @if ( old('settings.braintree.sandbox_mode', setting('braintree.sandbox_mode')) == 'no' ) SELECTED @endif>No</option>
        </select>
        <p class="lh-1 mt-2" style="font-size: 12px;">Please use <strong>Sandbox Account Settings</strong> below if Sandbox mode is enabled.</p>
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[braintree][order_status]" class="col-sm-2 control-label">Default Order Status</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[braintree][order_status]" name="settings[braintree][order_status]">
            <option value="{{getConstant('ORDER_STATUS_PROCESSING')}}" @if ( old('settings.braintree.order_status', setting('braintree.order_status')) == getConstant('ORDER_STATUS_PROCESSING') ) SELECTED @endif> Processing </option>
            <option value="{{getConstant('ORDER_STATUS_COMPLETED')}}" @if ( old('settings.braintree.order_status', setting('braintree.order_status')) == getConstant('ORDER_STATUS_COMPLETED') ) SELECTED @endif> Completed </option>
        </select>
    </div>
</div>

<h3 class="sub-settings">Braintree Account Settings</h3>

<div class="mb-3 row">
    <label for="settings[braintree][merchant_id]" class="col-sm-2 control-label">Braintree Merchant Id</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[braintree][merchant_id]" name="settings[braintree][merchant_id]" value="{{ old('settings.braintree.merchant_id', setting('braintree.merchant_id')) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[braintree][public_key]" class="col-sm-2 control-label">Braintree Public Key</label>
    <div class="col-sm-4">
        <input type="password" class="form-control" id="settings[braintree][public_key]" name="settings[braintree][public_key]" value="{{ old('settings.braintree.public_key', setting('braintree.public_key')) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[braintree][private_key]" class="col-sm-2 control-label">Braintree Private Key</label>
    <div class="col-sm-4">
        <input type="password" class="form-control" id="settings[braintree][private_key]" name="settings[braintree][private_key]" value="{{ old('settings.braintree.private_key', setting('braintree.private_key')) }}">
    </div>
</div>
