<form method="POST" action="{{ route('ch-admin.appearance.colors.update') }}">
    @csrf

    <p class="c-grey-600 mB-20">
        Customise the color palette for the frontend theme. Colors apply after saving and a page reload.
    </p>

    @php
    $colorGroups = [
        'Brand Colors'         => ['primary', 'primary_dark', 'accent'],
        'Background & Surface' => ['background_light', 'background_dark', 'surface_light', 'surface_dark'],
        'Text & Border'        => ['text_main', 'text_muted', 'border_light', 'border_dark'],
    ];
    @endphp

    @foreach($colorGroups as $groupLabel => $keys)
    <div class="mB-25">
        <div class="d-flex ai-c mB-15" style="gap: 10px; flex-wrap: wrap;">
            <h6 class="c-grey-900 mb-0">{{ $groupLabel }}</h6>
            <button type="button" class="btn btn-secondary btn-sm js-reset-group"
                    data-keys="{{ implode(',', $keys) }}">
                Reset to defaults
            </button>
        </div>
        <div class="row">
            @foreach($keys as $key)
            @if(isset($colors[$key]))
            @php
                $current = $colors[$key]['value'] ?? $colors[$key]['default'];
                $default = $colors[$key]['default'];
            @endphp
            <div class="col-md-3 mB-15">
                <label class="c-grey-600 d-block mB-5" style="font-size: 12px;">
                    {{ $colors[$key]['label'] }}
                </label>
                <div class="d-flex ai-c" style="gap: 6px;">
                    <input type="color"
                           id="picker_{{ $key }}"
                           value="{{ $current }}"
                           data-default="{{ $default }}"
                           style="width: 40px; height: 34px; padding: 2px; border: 1px solid #dee2e6; border-radius: 6px; cursor: pointer; background: none;"
                           oninput="document.getElementById('hex_{{ $key }}').value = this.value">
                    <input type="text"
                           id="hex_{{ $key }}"
                           name="colors[{{ $key }}]"
                           value="{{ $current }}"
                           maxlength="7"
                           pattern="#[0-9a-fA-F]{6}"
                           class="form-control form-control-sm"
                           style="font-family: monospace; width: 90px;"
                           oninput="if(/^#[0-9a-fA-F]{6}$/.test(this.value)){document.getElementById('picker_{{ $key }}').value=this.value}">
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
    @if(!$loop->last)
    <hr class="mB-25">
    @endif
    @endforeach

    <div class="mT-20">
        <button type="submit" class="btn btn-primary">Save Colors</button>
    </div>
</form>

<script>
(function () {
    document.querySelectorAll('.js-reset-group').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var keys = btn.dataset.keys.split(',');
            keys.forEach(function (key) {
                var picker = document.getElementById('picker_' + key);
                var hex    = document.getElementById('hex_' + key);
                if (picker && hex) {
                    var def = picker.dataset.default;
                    picker.value = def;
                    hex.value    = def;
                }
            });
        });
    });
}());
</script>
