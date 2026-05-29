// Product Pricing JavaScript - Handles multi-plan selection and feature toggles
document.addEventListener('DOMContentLoaded', function () {
    // Plan selection handler
    const planRadios = document.querySelectorAll('.plan-radio');
    const totalDueElement = document.getElementById('total-due-price');
    const pricingTierInput = document.getElementById('selected-pricing-tier-id');

    if (planRadios.length > 0) {
        planRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                updateTotalPrice();

                // Update hidden pricing tier input
                if (pricingTierInput) {
                    pricingTierInput.value = this.getAttribute('data-tier-id') || '';
                }
            });
        });
    }

    // Add-on checkbox handler
    const addonCheckboxes = document.querySelectorAll('.addon-checkbox');
    addonCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateTotalPrice);
    });

    // Feature toggle handler
    const featureToggles = document.querySelectorAll('.toggle-features-btn');
    featureToggles.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const card = this.closest('.plan-card');
            const extraFeatures = card.querySelector('.extra-features');
            const icon = this.querySelector('.material-symbols-outlined');
            const text = this.querySelector('span:first-child');

            if (extraFeatures) {
                const isHidden = extraFeatures.classList.contains('hidden');

                if (isHidden) {
                    extraFeatures.classList.remove('hidden');
                    icon.style.transform = 'rotate(180deg)';
                    text.textContent = 'Show less';
                } else {
                    extraFeatures.classList.add('hidden');
                    icon.style.transform = 'rotate(0deg)';
                    text.textContent = 'Show all features';
                }
            }
        });
    });

    function updateTotalPrice() {
        if (!totalDueElement) return;

        // Get selected plan price
        const selectedPlan = document.querySelector('.plan-radio:checked');
        let total = 0;

        if (selectedPlan) {
            const planPrice = parseFloat(selectedPlan.getAttribute('data-price') || 0);
            total += planPrice;
        }

        // Add checked add-ons
        const checkedAddons = document.querySelectorAll('.addon-checkbox:checked');
        checkedAddons.forEach(addon => {
            const addonPrice = parseFloat(addon.getAttribute('data-price') || 0);
            total += addonPrice;
        });

        // Update total display
        renderPrice(totalDueElement, total, 2);
    }

    function renderPrice(element, amount, decimals) {
        const value = Number.isFinite(amount) ? amount : 0;

        if (value <= 0) {
            const currency = window.currency || {};
            element.innerHTML = '<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-bold uppercase tracking-wider">' + escapeHtml(currency.freeLabel || 'Free') + '</span>';
            return;
        }

        element.textContent = formatCurrency(value, decimals);
    }

    function formatCurrency(amount, decimals) {
        const currency = window.currency || {};
        const value = Number.isFinite(amount) ? amount : 0;

        if (value <= 0) {
            return currency.freeLabel || 'Free';
        }

        const symbol = decodeHtml(currency.symbol || window.symbol || '$');
        const position = currency.position || 'left';
        const formatted = value.toFixed(decimals);

        switch (position) {
            case 'right':
                return formatted + symbol;
            case 'left_space':
                return symbol + ' ' + formatted;
            case 'right_space':
                return formatted + ' ' + symbol;
            case 'left':
            default:
                return symbol + formatted;
        }
    }

    function decodeHtml(value) {
        const temp = document.createElement('div');
        temp.innerHTML = value;
        return temp.textContent;
    }

    function escapeHtml(value) {
        const temp = document.createElement('div');
        temp.textContent = value;
        return temp.innerHTML;
    }
});
