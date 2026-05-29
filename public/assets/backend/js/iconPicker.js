document.addEventListener('DOMContentLoaded', function () {
    var iconInput   = document.getElementById('icon');
    if (!iconInput) return;

    var preview     = document.getElementById('icon-preview');
    var prefix      = document.getElementById('icon-prefix');
    var nameDisplay = document.getElementById('icon-name-display');
    var chips       = document.querySelectorAll('.icon-chip');

    function setActive(current) {
        chips.forEach(function (btn) {
            var on = btn.dataset.icon === current;
            btn.style.setProperty('background',   on ? '#eff6ff' : '#fff',    'important');
            btn.style.setProperty('border-color', on ? '#3b82f6' : '#dee2e6', 'important');
            btn.style.setProperty('color',        on ? '#1d4ed8' : '#495057', 'important');
        });
    }

    function update(val) {
        var icon = val.trim() || 'category';
        if (preview)     preview.textContent     = icon;
        if (prefix)      prefix.textContent      = icon;
        if (nameDisplay) nameDisplay.textContent = icon;
        setActive(icon);
    }

    iconInput.addEventListener('input', function () { update(this.value); });

    chips.forEach(function (btn) {
        btn.addEventListener('click', function () {
            iconInput.value = this.dataset.icon;
            update(this.dataset.icon);
        });
    });

    update(iconInput.value);
});
