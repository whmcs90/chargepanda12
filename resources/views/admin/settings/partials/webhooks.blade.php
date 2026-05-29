<!-- Page Heading -->
<h3 class="sub-settings mt-0">Webhooks Settings</h3>

<!-- Signature Header Name -->
<div class="row mb-3">
    <label for="settings[webhook][signature]" class="col-sm-2 control-label">Signature Header Name</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[webhook][signature]" name="settings[webhook][signature]" value="{{ old('settings.webhook.signature', setting('webhook.signature', 'Signature')) }}">
        <div class="small">The name of the header where the signature will be added.</div>
    </div>
</div>

<!-- Timeout in Seconds -->
<div class="row mb-3">
    <label for="settings[webhook][timeout_in_seconds]" class="col-sm-2 control-label">Timeout in Seconds</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[webhook][timeout_in_seconds]" name="settings[webhook][timeout_in_seconds]" value="{{ old('settings.webhook.timeout_in_seconds', setting('webhook.timeout_in_seconds', 3)) }}">
        <div class="small">Timeout duration (in seconds) for the webhook request.</div>
    </div>
</div>

<!-- Tries -->
<div class="row mb-3">
    <label for="settings[webhook][tries]" class="col-sm-2 control-label">Tries</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[webhook][tries]" name="settings[webhook][tries]" value="{{ old('settings.webhook.tries', setting('webhook.tries', 3)) }}">
        <div class="small">The number of attempts before failing the webhook request.</div>
    </div>
</div>

<!-- Verify SSL -->
<div class="row mb-3">
    <label for="settings[webhook][verify_ssl]" class="col-sm-2 control-label">Verify SSL</label>
    <div class="col-sm-4">
        <select class="form-control" id="settings[webhook][verify_ssl]" name="settings[webhook][verify_ssl]">
            <option value="1" {{ old('settings.webhook.verify_ssl') === '1' ? 'selected' : (setting('webhook.verify_ssl', 0) == 1 ? 'selected' : '') }}>On</option>
            <option value="0" {{ old('settings.webhook.verify_ssl') === '0' ? 'selected' : (setting('webhook.verify_ssl', 0) == 0 ? 'selected' : '') }}>Off</option>
        </select>
        <div class="small">Whether to verify the SSL certificate of the destination.</div>
    </div>
</div>
