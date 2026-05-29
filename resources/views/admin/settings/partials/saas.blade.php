{{-- SaaS Settings --}}
<h4 class="mt-0 mB-20">SaaS Settings</h4>

{{-- Product Name --}}
<div class="mb-3 row">
    <label for="settings[saas][product_name]" class="col-sm-3 control-label">Product Name</label>
    <div class="col-sm-5">
        <input type="text"
               class="form-control"
               id="settings[saas][product_name]"
               name="settings[saas][product_name]"
               placeholder="SaaS Platform"
               value="{{ old('settings.saas.product_name', setting('saas.product_name', 'SaaS Platform')) }}">
        <small class="form-text text-muted">Shown to customers on the pricing page and checkout.</small>
    </div>
</div>

{{-- Product Description --}}
<div class="mb-3 row">
    <label for="settings[saas][product_description]" class="col-sm-3 control-label">Product Description</label>
    <div class="col-sm-5">
        <textarea class="form-control"
                  id="settings[saas][product_description]"
                  name="settings[saas][product_description]"
                  rows="3"
                  placeholder="Manage your SaaS subscription.">{{ old('settings.saas.product_description', setting('saas.product_description', '')) }}</textarea>
    </div>
</div>

{{-- Dashboard Redirect URL --}}
<div class="mb-3 row">
    <label for="settings[saas][dashboard_url]" class="col-sm-3 control-label">Dashboard URL</label>
    <div class="col-sm-5">
        <input type="text"
               class="form-control"
               id="settings[saas][dashboard_url]"
               name="settings[saas][dashboard_url]"
               placeholder="/app/dashboard"
               value="{{ old('settings.saas.dashboard_url', setting('saas.dashboard_url', '/app/dashboard')) }}">
        <small class="form-text text-muted">Where subscribers are redirected after a successful subscription.</small>
    </div>
</div>

{{-- Read-only info --}}
<div class="mb-3 row">
    <label class="col-sm-3 control-label">Linked Product</label>
    <div class="col-sm-5">
        @php $pid = setting('saas.linked_product_id'); @endphp
        @if($pid)
            <p class="form-control-static">
                ID #{{ $pid }}
                <a href="{{ route('ch-admin.products.edit', $pid) }}" class="mL-10" target="_blank">
                    <i class="ti-external-link"></i> Edit in Product Manager
                </a>
            </p>
        @else
            <p class="form-control-static c-grey-500">
                Not linked yet. Activate the Saas module to auto-create the product.
            </p>
        @endif
    </div>
</div>

<hr class="mY-20">

<div class="mb-3 row">
    <div class="col-sm-offset-3 col-sm-9">
        @php $pid = setting('saas.linked_product_id'); @endphp
        @if($pid)
            <a href="{{ route('ch-admin.products.edit', $pid) }}" class="btn btn-secondary">
                <i class="ti-pencil mR-5"></i> Edit Plans &amp; Entitlements
            </a>
        @endif
    </div>
</div>
