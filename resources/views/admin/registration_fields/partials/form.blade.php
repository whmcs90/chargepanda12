<div class="col-md-8">
    <div class="bgc-white bd bdrs-3 p-20 mB-20">

        @include('admin.layouts.errors')

        <div class="mb-3">
            <label class="mb-1">Field Name <small class="text-muted">(slug key, e.g. <code>company_name</code>)</small></label>
            <input type="text" name="name" class="form-control" placeholder="company_name"
                   value="{{ old('name', $field->name ?? '') }}"
                   {{ isset($field) ? 'readonly' : '' }}>
            @if(isset($field))
                <small class="help-block">Field name cannot be changed after creation.</small>
            @endif
        </div>

        <div class="mb-3">
            <label class="mb-1">Label <small class="text-muted">(shown to users)</small></label>
            <input type="text" name="label" class="form-control" placeholder="Company Name"
                   value="{{ old('label', $field->label ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="mb-1">Field Type</label>
            <select name="type" id="field-type" class="form-control">
                @foreach(['text' => 'Text', 'email' => 'Email', 'tel' => 'Phone', 'number' => 'Number', 'textarea' => 'Textarea', 'select' => 'Dropdown (Select)', 'checkbox' => 'Checkbox'] as $value => $display)
                    <option value="{{ $value }}" {{ old('type', $field->type ?? 'text') == $value ? 'selected' : '' }}>
                        {{ $display }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="mb-1">Placeholder <small class="text-muted">(optional)</small></label>
            <input type="text" name="placeholder" class="form-control" placeholder="e.g. Acme Ltd."
                   value="{{ old('placeholder', $field->placeholder ?? '') }}">
        </div>

        <div class="mb-3" id="options-section" style="{{ old('type', $field->type ?? 'text') === 'select' ? '' : 'display:none' }}">
            <label class="mb-1">Select Options <small class="text-muted">(one per line)</small></label>
            <textarea name="options_raw" class="form-control" rows="5" placeholder="Option A&#10;Option B&#10;Option C">{{ old('options_raw', isset($field) && $field->options ? implode("\n", $field->options) : '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="mb-1">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" min="0"
                   value="{{ old('sort_order', $field->sort_order ?? 0) }}" style="width:120px">
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input type="checkbox" name="is_required" id="is_required" class="form-check-input" value="1"
                       {{ old('is_required', $field->is_required ?? false) ? 'checked' : '' }}>
                <label for="is_required" class="form-check-label">Required field</label>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                       {{ old('is_active', $field->is_active ?? true) ? 'checked' : '' }}>
                <label for="is_active" class="form-check-label">Active</label>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input type="checkbox" name="show_on_registration" id="show_on_registration" class="form-check-input" value="1"
                       {{ old('show_on_registration', $field->show_on_registration ?? true) ? 'checked' : '' }}>
                <label for="show_on_registration" class="form-check-label">Show on registration form</label>
            </div>
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input type="checkbox" name="is_user_editable" id="is_user_editable" class="form-check-input" value="1"
                       {{ old('is_user_editable', $field->is_user_editable ?? true) ? 'checked' : '' }}>
                <label for="is_user_editable" class="form-check-label">User can edit this field in their profile</label>
            </div>
        </div>

        <a href="{{ route('ch-admin.registration-fields.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ $buttonLabel }}</button>
    </div>
</div>

<script>
    document.getElementById('field-type').addEventListener('change', function () {
        document.getElementById('options-section').style.display = this.value === 'select' ? '' : 'none';
    });
</script>
