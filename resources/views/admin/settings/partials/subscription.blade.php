<!-- Page Heading -->
<h3 class="sub-settings mt-0">Subscription Settings</h3>

<!-- Subscription ID Prefix -->
<div class="row mb-3">
    <label for="settings[subscription][subscription_id_prefix]" class="col-sm-2 control-label">Subscription ID Prefix</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="settings[subscription][subscription_id_prefix]" name="settings[subscription][subscription_id_prefix]" placeholder="SUB" value="{{ old('settings.subscription.subscription_id_prefix', setting('subscription.subscription_id_prefix', 'SUB')) }}">
        <div class="small">Set a customizable prefix for subscription IDs.</div>
    </div>
</div>

<!-- Renewal Order Creation Delay -->
<div class="row mb-3">
    <label for="settings[subscription][renewal_order_creation_delay]" class="col-sm-2 control-label">Renewal Order Creation Delay (in days)</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[subscription][renewal_order_creation_delay]" name="settings[subscription][renewal_order_creation_delay]" placeholder="0" value="{{ old('settings.subscription.renewal_order_creation_delay', setting('subscription.renewal_order_creation_delay', 0)) }}">
        <div class="small">Enter the number of days after the "Next Billing Date" to create a Renewal Order. Enter 0 for the same day.</div>
    </div>
</div>

<!-- Overdue Status Change Delay -->
<div class="row mb-3">
    <label for="settings[subscription][overdue_status_change_delay]" class="col-sm-2 control-label">Change Status to Overdue After (in days)</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[subscription][overdue_status_change_delay]" name="settings[subscription][overdue_status_change_delay]" placeholder="1" value="{{ old('settings.subscription.overdue_status_change_delay', setting('subscription.overdue_status_change_delay', 1)) }}">
        <div class="small">Enter the number of days after "Renewal Order creation" to change the subscription status to Overdue. Default is 1 day.</div>
    </div>
</div>

<!-- Suspended Status Change Delay -->
<div class="row mb-3">
    <label for="settings[subscription][suspended_status_change_delay]" class="col-sm-2 control-label">Change Status to Suspended After (in days)</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[subscription][suspended_status_change_delay]" name="settings[subscription][suspended_status_change_delay]" placeholder="3" value="{{ old('settings.subscription.suspended_status_change_delay', setting('subscription.suspended_status_change_delay', 3)) }}">
        <div class="small">Enter the number of days after "Renewal Order creation" to change the subscription status to Suspended. Default is 3 days.</div>
    </div>
</div>

<!-- Cancelled Status Change Delay -->
<div class="row mb-3">
    <label for="settings[subscription][cancelled_status_change_delay]" class="col-sm-2 control-label">Change Status to Cancelled After (in days)</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="settings[subscription][cancelled_status_change_delay]" name="settings[subscription][cancelled_status_change_delay]" placeholder="5" value="{{ old('settings.subscription.cancelled_status_change_delay', setting('subscription.cancelled_status_change_delay', 5)) }}">
        <div class="small">Enter the number of days after "Renewal Order creation" to change the subscription status to Cancelled. Default is 5 days.</div>
    </div>
</div>
