<div class="mb-3 row">
    <label for="settings[offline_payments][enabled]" class="col-sm-2 control-label">Enable Offline Payments</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[offline_payments][enabled]" name="settings[offline_payments][enabled]">
            <option value="no" @if ( old('settings.offline_payments.enabled', setting('offline_payments.enabled')) == 'no' ) SELECTED @endif>No</option>
            <option value="yes" @if ( old('settings.offline_payments.enabled', setting('offline_payments.enabled')) == 'yes' ) SELECTED @endif>Yes</option>
        </select>
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[offline_payments][order_status]" class="col-sm-2 control-label">Default Order Status</label>
    <div class="col-sm-3">
        <select class="form-control" id="settings[offline_payments][order_status]" name="settings[offline_payments][order_status]">
            @foreach(getConstants('order_status') as $key => $value)
                @if($key != '0')
                    <option value="{{ $key }}" {{ (old('settings.offline_payments.order_status', setting('offline_payments.order_status', '0')) == $key ? 'selected' : '') }}>
                        {{ $value }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>
</div>

<h3 class="sub-settings">Offline Account Settings</h3>

<div class="mb-3 row">
    <label for="settings[offline_payments][title]" class="col-sm-2 control-label">Payment Method Title</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[offline_payments][title]" name="settings[offline_payments][title]" value="{{ old('settings.offline_payments.title', setting('offline_payments.title')) }}">
    </div>
</div>

<div class="mb-3 row">
    <label for="settings[offline_payments][description]" class="col-sm-2 control-label">Payment Method Description</label>
    <div class="col-sm-4">
        <textarea name="settings[offline_payments][description]" id="settings[offline_payments][description]" class="form-control">{{ old('settings.offline_payments.description', setting('offline_payments.description')) }}</textarea>
    </div>
</div>
