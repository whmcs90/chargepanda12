/**
 * ChargePanda Product Core SDK
 * 
 * A headless, data-driven library for handling product page logic.
 * Decouples business logic from theme presentation using data attributes.
 * 
 * @version 1.0.1
 */

(function () {
    'use strict';

    const CP = {
        // Registry of pricing model handlers registered by core and modules.
        // Key = pricing_model string (e.g. 'fixed', 'per_seat').
        // Value = { onActivate(elements), calculateTotal(basePrice, state), getPayload(state) }
        _pricingModels: {},

        /**
         * Register a pricing model JS handler.
         * Call this from your module's script BEFORE CP.init() runs.
         *
         * @param {string} key    The pricing_model string key (matches the PHP PricingModelContract::key()).
         * @param {object} handler
         *   handler.onActivate(elements)           — show/hide UI elements when this model is selected.
         *   handler.calculateTotal(basePrice, state) — return the total price (number).
         *   handler.getPayload(state)              — return extra fields to merge into the cart POST payload.
         *
         * Available elements passed to onActivate:
         *   elements.seatContainer  — the seat count input wrapper
         *   elements.meteredNote    — the "billed based on usage" note
         *   elements.renewalText    — the "Renews automatically" line
         */
        registerPricingModel: function (key, handler) {
            this._pricingModels[key] = handler;
        },

        _resolveModel: function (key) {
            return this._pricingModels[key] || this._pricingModels['fixed'];
        },

        state: {
            currentPlan: null,
            currentCycle: null,
            currentPricingModel: 'fixed',
            seatCount: 1,
            selectedAddons: {}, // { planSlug: { addonId: price } }
            pricingData: null
        },

        config: {
            selectors: {
                container: '[data-cp-container="product"]',
                plan: '[data-cp-plan]',
                actionSelectPlan: '[data-cp-action="select-plan"]',
                actionSelectCycle: '[data-cp-action="select-cycle"]',
                actionToggleAddon: '[data-cp-action="toggle-addon"]',
                actionToggleFeatures: '[data-cp-action="toggle-features"]',
                actionSubmitCart: '[data-cp-action="submit-cart"]',
                targetPrice: '[data-cp-target="price"]',
                targetAddonPrice: '[data-cp-target="addon-price"]',
                targetTotal: '[data-cp-target="total"]',
                targetAddonList: '[data-cp-target="addon-list"]',
                targetFeatureList: '[data-cp-target="feature-list"]',
                targetRenewalText: '[data-cp-target="renewal-text"]',
                targetCtaText: '[data-cp-target="cta-text"]',
                seatCountContainer: '[data-cp-target="seat-count-container"]',
                seatCountInput: '[data-cp-target="seat-count"]',
                meteredNote: '[data-cp-target="metered-note"]'
            }
        },

        init: function () {
            // Ensure pricingData is available
            if (typeof window.pricingData === 'undefined') {
                console.error('ChargePanda SDK: pricingData is missing.');
                return;
            }
            this.state.pricingData = window.pricingData;

            // Load Configuration
            this.config.productConfig = window.ProductConfig || {
                labels: { buyNow: 'Buy Now', subscribe: 'Subscribe Now' },
                constants: { CYCLE_ONETIME: 'onetime' }
            };

            // Decode Symbol
            const temp = document.createElement('div');
            const currencyConfig = window.currency || {};
            temp.innerHTML = currencyConfig.symbol || window.symbol || '$';
            this.state.symbol = temp.textContent;
            this.state.currencyPosition = currencyConfig.position || 'left';
            this.state.freeLabel = currencyConfig.freeLabel || 'Free';

            // Initialize State from DOM (what's currently active?)
            this.initializeState();

            // Bind Events
            this.bindEvents();

            console.log('ChargePanda SDK Initialized');
        },

        initializeState: function () {
            // Find active cycle
            const activeCycleBtn = document.querySelector(`${this.config.selectors.actionSelectCycle}.active`);
            if (activeCycleBtn) {
                this.state.currentCycle = activeCycleBtn.getAttribute('data-value');
            } else {
                // Check if there are any cycle buttons at all
                const firstCycle = document.querySelector(this.config.selectors.actionSelectCycle);
                if (firstCycle) {
                    this.state.currentCycle = firstCycle.getAttribute('data-value');
                } else {
                    // No cycle buttons - this is a one-time product
                    this.state.currentCycle = this.config.productConfig.constants.CYCLE_ONETIME || 'onetime';
                }
            }

            // For one-time products, find and select the first/default plan
            const selectedPlan = document.querySelector('input[name="plan_id"]:checked, input[name="_plan_selector"]:checked') || document.querySelector('input[type="hidden"][name="plan_id"]');
            if (selectedPlan) {
                const planEl = selectedPlan.closest(this.config.selectors.plan);
                if (planEl) {
                    this.state.currentPlan = planEl.getAttribute('data-cp-plan');
                }
            } else {
                // No plan selected, select the first one
                const firstPlan = document.querySelector(this.config.selectors.plan);
                if (firstPlan) {
                    this.state.currentPlan = firstPlan.getAttribute('data-cp-plan');
                    const radio = firstPlan.querySelector('input[type="radio"]');
                    if (radio) radio.checked = true;
                }
            }

            // Trigger initial UI update
            this.selectCycle(this.state.currentCycle);

            if (this.state.currentPlan) {
                this.selectPlan(this.state.currentPlan);
            }
        },

        bindEvents: function () {
            const self = this;

            // 1. Cycle Selection
            document.addEventListener('click', function (e) {
                const btn = e.target.closest(self.config.selectors.actionSelectCycle);
                if (btn) {
                    const val = btn.getAttribute('data-value');
                    // Ensure we don't treat 0 as null if that ever happens, though unlikely for cycles
                    if (val) {
                        e.preventDefault();
                        self.selectCycle(val);
                    }
                }
            });

            // 2. Plan Selection
            document.addEventListener('click', function (e) {
                const trigger = e.target.closest(self.config.selectors.actionSelectPlan);
                if (trigger) {
                    if (trigger.tagName === 'INPUT' && trigger.type === 'radio') {
                        return; // Let change handler grab it
                    }
                    e.preventDefault();
                    self.selectPlan(trigger.getAttribute('data-value'));
                }
            });

            document.addEventListener('change', function (e) {
                const trigger = e.target.closest(self.config.selectors.actionSelectPlan);
                if (trigger && trigger.tagName === 'INPUT') {
                    const val = trigger.getAttribute('data-value') || trigger.value;
                    self.selectPlan(val);
                }
            });

            // 3. Add-on Toggle
            document.addEventListener('change', function (e) {
                const checkbox = e.target.closest(self.config.selectors.actionToggleAddon);
                if (checkbox) {
                    let planSlug;
                    const planContainer = checkbox.closest('[data-cp-plan]');
                    if (planContainer) {
                        planSlug = planContainer.getAttribute('data-cp-plan');
                    } else {
                        // Fallback to active plan if addon is outside (Global Addon List)
                        planSlug = self.state.currentPlan;
                    }

                    if (planSlug) {
                        const addonId = checkbox.getAttribute('data-id');
                        const price = parseFloat(checkbox.getAttribute('data-price'));
                        self.toggleAddon(planSlug, addonId, price, checkbox.checked);
                    } else {
                        console.warn('ChargePanda SDK: Could not determine plan for addon toggle.');
                    }
                }
            });

            // 4. Feature Toggle (Show More/Less)
            document.addEventListener('click', function (e) {
                const btn = e.target.closest(self.config.selectors.actionToggleFeatures);
                if (btn) {
                    console.log('Toggle Features Clicked', btn);
                    e.preventDefault();
                    e.stopPropagation();
                    self.toggleFeatures(btn);
                }
            });

            // 5. Submit Cart
            document.addEventListener('click', function (e) {
                const btn = e.target.closest(self.config.selectors.actionSubmitCart);
                if (btn) {
                    e.preventDefault();
                    self.submitCart();
                }
            });

            // 6. Seat Count Input
            document.addEventListener('input', function (e) {
                const input = e.target.closest(self.config.selectors.seatCountInput);
                if (input) {
                    self.state.seatCount = Math.max(1, parseInt(input.value) || 1);
                    self.calculateTotal(self.state.currentPlan);
                }
            });
        },

        selectCycle: function (cycle) {
            this.state.currentCycle = cycle;

            // Update UI: Cycle Buttons
            document.querySelectorAll(this.config.selectors.actionSelectCycle).forEach(btn => {
                if (btn.getAttribute('data-value') === String(cycle)) {
                    btn.classList.add('active', 'text-primary', 'border-primary', 'font-semibold');
                    btn.classList.remove('text-text-muted', 'border-transparent', 'font-medium');
                } else {
                    btn.classList.remove('active', 'text-primary', 'border-primary', 'font-semibold');
                    btn.classList.add('text-text-muted', 'border-transparent', 'font-medium');
                }
            });

            // Update UI: CTA & Renewal Text
            const renewalText = document.querySelector(this.config.selectors.targetRenewalText);
            const ctaText = document.querySelector(this.config.selectors.targetCtaText);

            const labels = this.config.productConfig.labels;
            const constants = this.config.productConfig.constants;
            const isOneTime = (String(cycle) === constants.CYCLE_ONETIME);

            if (renewalText) {
                renewalText.style.display = isOneTime ? 'none' : 'block';
            }

            if (ctaText) {
                ctaText.textContent = isOneTime ? labels.buyNow : labels.subscribe;
            }

            // Update UI: Plans Visibility & Pricing
            const plans = document.querySelectorAll(this.config.selectors.plan);
            let firstVisiblePlan = null;
            let currentlyActivePlanVisible = false;

            plans.forEach(planEl => {
                const planSlug = planEl.getAttribute('data-cp-plan');
                // FIX: Use 'data-plan-cycles' as rendered by Blade
                const planCycles = planEl.getAttribute('data-plan-cycles') || '';

                const normalize = s => s.toLowerCase().replace(/[^a-z0-9]/g, '');
                const currentNormalized = normalize(cycle);
                const planCyclesList = planCycles.split(',').map(c => normalize(c));

                const supportsCycle = planCyclesList.includes(currentNormalized);

                // console.log(`Plan: ${planSlug} | Cycles: ${planCycles} | Normal: ${planCyclesList} | Current: ${currentNormalized} | Supports: ${supportsCycle}`);

                if (supportsCycle) {
                    planEl.classList.remove('hidden');
                    planEl.style.display = ''; // Ensure display is reset
                    if (!firstVisiblePlan) firstVisiblePlan = planEl;

                    // Check if this plan is currently selected
                    const isSelected = planEl.querySelector('input[type="radio"]:checked');
                    if (isSelected) {
                        currentlyActivePlanVisible = true;
                        this.state.currentPlan = planSlug;
                    }

                    // Update Price Display
                    const priceTarget = planEl.querySelector(this.config.selectors.targetPrice);
                    if (priceTarget) {
                        const newPrice = planEl.getAttribute(`data-price-${cycle}`);
                        if (newPrice) {
                            this.renderPrice(priceTarget, parseFloat(newPrice), 2);
                        }
                    }

                    // Update Total just in case
                    this.calculateTotal(planSlug);
                } else {
                    planEl.classList.add('hidden');
                    planEl.style.display = 'none'; // Force hide
                    const input = planEl.querySelector('input[type="radio"]');
                    if (input) input.checked = false;
                }
            });

            // Update Global Addons Visibility
            const activePlan = currentlyActivePlanVisible ?
                document.querySelector(`[data-cp-plan="${this.state.currentPlan}"]`) : firstVisiblePlan;

            if (activePlan) {
                const planSlug = activePlan.getAttribute('data-cp-plan');
                // Select this plan if current was invalid
                if (!currentlyActivePlanVisible) {
                    this.state.currentPlan = planSlug;
                    const input = activePlan.querySelector(this.config.selectors.actionSelectPlan);
                    if (input) input.checked = true;
                }
                // Re-detect pricing model for the active plan in the new cycle
                const pricingModel = activePlan.getAttribute(`data-pricing-model-${cycle}`) || 'fixed';
                this.state.currentPricingModel = pricingModel;
                this.updatePricingModelUI(pricingModel);

                this.updateAddonsVisibility(planSlug, cycle);
            }
        },

        selectPlan: function (planSlug) {
            this.state.currentPlan = planSlug;

            // Update hidden pricing_tier_id input
            const planEl = document.querySelector(`[data-cp-plan="${planSlug}"]`);
            if (planEl) {
                const cycle = this.state.currentCycle;
                let tierId = planEl.getAttribute(`data-tier-${cycle}`);
                if (!tierId) tierId = planEl.getAttribute('data-tier-id');

                const tierInput = document.getElementById('selected-pricing-tier-id');
                if (tierInput && tierId) {
                    tierInput.value = tierId;
                }

                // Detect pricing model for the selected plan+cycle
                const pricingModel = planEl.getAttribute(`data-pricing-model-${cycle}`) || 'fixed';
                this.state.currentPricingModel = pricingModel;
                this.updatePricingModelUI(pricingModel);

                // Update visual state for plan cards
                document.querySelectorAll(this.config.selectors.plan).forEach(el => {
                    const card = el.querySelector('.plan-card');
                    const checkCircle = el.querySelector('.check-circle');

                    if (el.getAttribute('data-cp-plan') === planSlug) {
                        if (card) {
                            card.classList.add('border-primary', 'bg-primary/5');
                            card.classList.remove('border-gray-200', 'dark:border-gray-700');
                        }
                        if (checkCircle) {
                            checkCircle.classList.add('bg-primary', 'border-primary', 'text-white');
                            checkCircle.classList.remove('border-gray-300', 'text-transparent');
                        }
                    } else {
                        if (card) {
                            card.classList.remove('border-primary', 'bg-primary/5');
                            card.classList.add('border-gray-200', 'dark:border-gray-700');
                        }
                        if (checkCircle) {
                            checkCircle.classList.remove('bg-primary', 'border-primary', 'text-white');
                            checkCircle.classList.add('border-gray-300', 'text-transparent');
                        }
                    }
                });
            }

            this.calculateTotal(planSlug);

            // Update Addons for this plan's tier in the current cycle
            if (this.state.currentCycle) {
                this.updateAddonsVisibility(planSlug, this.state.currentCycle);
            }
        },

        toggleAddon: function (planSlug, addonId, price, isChecked) {
            if (!this.state.selectedAddons[planSlug]) {
                this.state.selectedAddons[planSlug] = {};
            }

            if (isChecked) {
                this.state.selectedAddons[planSlug][addonId] = price;
            } else {
                delete this.state.selectedAddons[planSlug][addonId];
            }

            this.calculateTotal(planSlug);
        },

        updatePricingModelUI: function (pricingModel) {
            const elements = {
                seatContainer: document.querySelector(this.config.selectors.seatCountContainer),
                meteredNote:   document.querySelector(this.config.selectors.meteredNote),
                renewalText:   document.querySelector(this.config.selectors.targetRenewalText),
            };
            const handler = this._resolveModel(pricingModel);
            if (handler && typeof handler.onActivate === 'function') {
                handler.onActivate(elements);
            }
        },

        toggleFeatures: function (btn) {
            const card = btn.closest(this.config.selectors.plan);
            const extraFeatures = card ? card.querySelector(this.config.selectors.targetFeatureList) : null;

            const icon = btn.querySelector('.material-symbols-outlined');
            const text = btn.querySelector('span:first-child');

            if (extraFeatures) {
                // Robust check: Use data attribute to track state
                // This decouples logic from UI text and ensures reliable toggling
                // If attribute is missing, assume it is collapsed (false)
                const isExpanded = btn.getAttribute('data-expanded') === 'true';

                // If currently expanded, we want to COLLAPSE (shouldExpand = false)
                // If currently collapsed, we want to EXPAND (shouldExpand = true)
                const shouldExpand = !isExpanded;

                if (shouldExpand) {
                    extraFeatures.classList.remove('hidden');
                    extraFeatures.style.display = 'block'; // Force show
                    if (icon) icon.style.transform = 'rotate(180deg)';
                    if (text) text.textContent = 'Show less';
                    btn.setAttribute('data-expanded', 'true');
                } else {
                    extraFeatures.classList.add('hidden');
                    extraFeatures.style.display = 'none'; // Force hide
                    if (icon) icon.style.transform = 'rotate(0deg)';
                    if (text) text.textContent = 'Show all features';
                    btn.setAttribute('data-expanded', 'false');
                }
            }
        },
        calculateTotal: function (planSlug) {
            const planEl = document.querySelector(`[data-cp-plan="${planSlug}"]`);
            if (!planEl) return;

            const pricingModel = this.state.currentPricingModel;

            // Read the raw unit price from data attributes
            const cyclePrice   = planEl.getAttribute(`data-price-${this.state.currentCycle}`);
            const genericPrice = planEl.getAttribute('data-price');
            const rawPrice     = cyclePrice ? parseFloat(cyclePrice) : (genericPrice ? parseFloat(genericPrice) : 0);

            // Delegate total calculation to the registered model handler
            const handler  = this._resolveModel(pricingModel);
            let basePrice  = (handler && typeof handler.calculateTotal === 'function')
                ? handler.calculateTotal(rawPrice, this.state)
                : rawPrice;

            // Sum Add-ons
            let addonsTotal = 0;
            if (this.state.selectedAddons[planSlug]) {
                addonsTotal = Object.values(this.state.selectedAddons[planSlug]).reduce((a, b) => a + b, 0);
            }

            const total = basePrice + addonsTotal;

            // Update Total Display
            const totalTargets = document.querySelectorAll(this.config.selectors.targetTotal);
            totalTargets.forEach(el => {
                this.renderPrice(el, total, 2);
            });
        },

        renderPrice: function (element, amount, decimals) {
            const value = Number.isFinite(amount) ? amount : 0;

            if (value <= 0) {
                element.innerHTML = '<span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-bold uppercase tracking-wider">' + this.escapeHtml(this.state.freeLabel || 'Free') + '</span>';
                return;
            }

            element.textContent = this.formatCurrency(value, decimals);
        },

        formatCurrency: function (amount, decimals) {
            const value = Number.isFinite(amount) ? amount : 0;
            if (value <= 0) {
                return this.state.freeLabel || 'Free';
            }
            const formatted = value.toFixed(decimals);
            const symbol = this.state.symbol || '$';

            switch (this.state.currencyPosition) {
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
        },

        escapeHtml: function (value) {
            const div = document.createElement('div');
            div.textContent = value;
            return div.innerHTML;
        },

        updateAddonsVisibility: function (planSlug, cycle) {
            const planEl = document.querySelector(`[data-cp-plan="${planSlug}"]`);
            if (!planEl) return;

            let tierId = planEl.getAttribute(`data-tier-${cycle}`);
            if (!tierId) tierId = planEl.getAttribute('data-tier-id');

            if (!tierId) return;

            const addonContainer = document.querySelector(this.config.selectors.targetAddonList);
            if (!addonContainer) return;

            const addonItems = addonContainer.querySelectorAll('.addon-item');
            if (addonItems.length === 0) return;

            let visibleCount = 0;
            const self = this;

            addonItems.forEach(item => {
                const pricingJson = item.getAttribute('data-tier-pricing');
                if (!pricingJson) return;

                try {
                    const pricing = JSON.parse(pricingJson);
                    const checkbox = item.querySelector('input[type="checkbox"]');
                    const priceDisplay = item.querySelector(self.config.selectors.targetAddonPrice);

                    if (pricing[tierId]) {
                        // Available
                        item.style.display = 'block';
                        visibleCount++;

                        const price = parseFloat(pricing[tierId].price);
                        if (checkbox) checkbox.setAttribute('data-price', price);

                        if (priceDisplay) {
                            self.renderPrice(priceDisplay, price, 0);
                        }
                    } else {
                        // Unavailable
                        item.style.display = 'none';
                        if (checkbox) {
                            checkbox.checked = false;
                            if (self.state.selectedAddons[planSlug] && self.state.selectedAddons[planSlug][checkbox.getAttribute('data-id')]) {
                                delete self.state.selectedAddons[planSlug][checkbox.getAttribute('data-id')];
                            }
                        }
                    }
                } catch (e) {
                    console.error('Error parsing addon pricing', e);
                }
            });

            if (visibleCount > 0) {
                addonContainer.style.display = 'block';
            } else {
                addonContainer.style.display = 'none';
            }

            this.calculateTotal(planSlug);
        },

        submitCart: function () {
            // Check for checked radio OR hidden plan_id input (for single-plan products)
            let selectedPlanInput = document.querySelector('input[name="plan_id"]:checked') || document.querySelector('input[type="hidden"][name="plan_id"]');
            let planSlug = null;
            let planEl = null;

            if (selectedPlanInput) {
                planEl = selectedPlanInput.closest('[data-cp-plan]');
                if (planEl) {
                    planSlug = planEl.getAttribute('data-cp-plan');
                }
            }

            // Fallback: check for hidden _plan_selector (single-plan products)
            if (planSlug === null || planSlug === undefined) {
                const hiddenSelector = document.querySelector('input[name="_plan_selector"]:checked');
                if (hiddenSelector) {
                    planEl = hiddenSelector.closest('[data-cp-plan]');
                    if (planEl) {
                        planSlug = planEl.getAttribute('data-cp-plan');
                    }
                }
            }

            // Final fallback: use stored currentPlan
            if ((planSlug === null || planSlug === undefined) && this.state.currentPlan !== null && this.state.currentPlan !== undefined) {
                planSlug = this.state.currentPlan;
                planEl = document.querySelector(`[data-cp-plan="${planSlug}"]`);
            }

            if (planSlug === null || planSlug === undefined || !planEl) {
                alert('Please select a plan.');
                return;
            }


            const cycle = this.state.currentCycle;

            let tierId = planEl.getAttribute(`data-tier-${cycle}`);

            if (!tierId) {
                tierId = planEl.getAttribute('data-tier-id');
            }

            if (!tierId) {
                console.error('ChargePanda SDK: Could not resolve Tier ID for selected plan/cycle.');
                alert('Configuration Error: Tier ID missing.');
                return;
            }

            const addonIds = this.state.selectedAddons[planSlug]
                ? Object.keys(this.state.selectedAddons[planSlug])
                : [];

            const handler       = this._resolveModel(this.state.currentPricingModel);
            const modelPayload  = (handler && typeof handler.getPayload === 'function')
                ? handler.getPayload(this.state)
                : {};

            const payload = Object.assign({
                pricing_tier_id: tierId,
                addons: addonIds
            }, modelPayload);

            if (typeof window.axios !== 'undefined') {
                axios.post(window.cartUrl, payload)
                    .then(response => {
                        if (response.data.success) {
                            window.location.href = window.checkoutUrl;
                        } else {
                            alert(response.data.message || 'Error adding to cart');
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert('Failed to add to cart.');
                    });
            } else {
                console.error('Axios not found.');
            }
        }
    };

    // Register core 'fixed' pricing model handler.
    // Other models (per_seat, metered, etc.) are registered by modules
    // via their own scripts loaded after this file.
    CP.registerPricingModel('fixed', {
        onActivate: function (elements) {
            if (elements.seatContainer) elements.seatContainer.classList.add('hidden');
            if (elements.meteredNote)   elements.meteredNote.classList.add('hidden');
            if (elements.renewalText)   elements.renewalText.classList.remove('hidden');
        },
        calculateTotal: function (basePrice, state) {
            return basePrice;
        },
        getPayload: function (state) {
            return {};
        }
    });

    // Expose globally so modules can call CP.registerPricingModel() from their own scripts.
    window.CP = CP;

    // Initialize after all scripts (including module scripts) have loaded.
    document.addEventListener('DOMContentLoaded', function () {
        CP.init();
    });

})();
