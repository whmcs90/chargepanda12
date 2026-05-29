<!-- Name -->
<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter menu name" value="{{ old('name', $menu->name ?? '') }}">
    @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Menu Location Dropdown -->
<div class="mb-3">
    <label for="location" class="form-label">Menu Location</label>
    <select name="location" id="location" class="form-control @error('location') is-invalid @enderror">
        <option value="" disabled {{ old('location', $menu->location ?? '') == '' ? 'selected' : '' }}>Select Menu Location</option>
        @foreach(theme_menu_locations() as $key => $label)
            <option value="{{ $key }}" {{ (old('location', $menu->location ?? '') == $key) ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @error('location')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Submit Button -->
<a href="{{ route('ch-admin.menus.index') }}" class="btn btn-secondary me-2">Cancel</a>
<button class="btn btn-primary">{{$buttonLabel}}</button>
