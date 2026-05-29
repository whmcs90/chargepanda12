<!-- Name -->
<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter name" value="{{ old('name', $webhook->name ?? '') }}">
    @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Url -->
<div class="mb-3">
    <label for="url" class="form-label">Url</label>
    <input type="text" class="form-control @error('url') is-invalid @enderror" id="url" name="url" placeholder="Enter url" value="{{ old('url', $webhook->url ?? '') }}">
    @error('url')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Events -->
<div class="mb-3">
    <label for="events" class="form-label">Events</label>

    @php
        $selectedEvents = old('events', json_decode($webhook->events ?? '[]', true));
    @endphp

    <div class="form-check">
        <input type="checkbox" class="form-check-input @error('events') is-invalid @enderror" id="order_created" name="events[]" value="order.created" {{ in_array('order.created', $selectedEvents) ? 'checked' : '' }}>
        <label class="form-check-label" for="order_created">Order created</label>
        <small>(one-time order)</small>
    </div>

    <div class="form-check">
        <input type="checkbox" class="form-check-input @error('events') is-invalid @enderror" id="order_status_change" name="events[]" value="order.status.change" {{ in_array('order.status.change', $selectedEvents) ? 'checked' : '' }}>
        <label class="form-check-label" for="order_status_change">Order status change</label>
        <small>(one-time order)</small>
    </div>

    <div class="form-check">
        <input type="checkbox" class="form-check-input @error('events') is-invalid @enderror" id="subscription_created" name="events[]" value="subscription.created" {{ in_array('subscription.created', $selectedEvents) ? 'checked' : '' }}>
        <label class="form-check-label" for="subscription_created">Subscription created</label>
    </div>

    <div class="form-check">
        <input type="checkbox" class="form-check-input @error('events') is-invalid @enderror" id="subscription_status_change" name="events[]" value="subscription.status.change" {{ in_array('subscription.status.change', $selectedEvents) ? 'checked' : '' }}>
        <label class="form-check-label" for="subscription_status_change">Subscription status change</label>
    </div>

    @error('events')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Submit Button -->
<div>
    <a href="{{ route('ch-admin.webhooks.index') }}" class="btn btn-secondary me-2">Cancel</a>
    <button class="btn btn-primary">{{$buttonLabel}}</button>
</div>
