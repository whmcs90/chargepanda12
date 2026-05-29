"use strict";
/**
 * Checkout Vue App for Tailwind Theme
 * Improved version of the default theme's checkout.js with:
 * - Better error handling
 * - Cleaner async/await patterns
 * - Integration with Tailwind theme config structure
 */
import {paymentGateways} from '@paymentMethods/index';

// Set axios defaults
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Initial billing structure
const initialBilling = {
    first_name: '',
    last_name: '',
    email: '',
    company_name: '',
    address: '',
    city: '',
    zip: '',
    phone_number: '',
    state_name: '',
    country_name: '',
    country_id: 0,
    state_id: 0,
    password: '',
    password_confirmation: '',
};

// Get config from window (injected by Blade)
const config = window.checkoutConfig || {};
const urls = config.urls || {};
const data = config.data || {};
const messages = config.messages || {};

const app = Vue.createApp({
    data() {
        return {
            // State
            isLoggedIn: config.isLoggedIn || false,
            loading: false,
            submitting: false,

            // Data
            countries: data.countries || [],
            states: data.states || [],
            orderSummary: {},
            billing: { ...initialBilling },
            tempBilling: { ...initialBilling },

            // Payment
            paymentMethod: '',
            gatewayConfig: {},

            // UI State
            showBillingForm: true, // Start with form visible for guests

            // Coupon
            couponData: {
                code: data.couponCode || '',
                applied: !!data.couponCode,
                error: '',
                success: false,
            },

            // Custom checkout fields
            customFieldDefs: data.customFields || {},
            customFields: JSON.parse(JSON.stringify(data.customFieldsInit || {})),

            // Errors
            errors: {},
            errorMessage: '',
        };
    },

    computed: {
        /**
         * Check if billing info is complete for display
         */
        hasBillingInfo() {
            return this.billing.first_name && this.billing.address;
        },

        /**
         * Format billing display string
         */
        billingDisplayAddress() {
            const parts = [
                this.billing.address,
                this.billing.city,
                this.billing.state_name,
                this.billing.country_name,
                this.billing.zip
            ].filter(Boolean);
            return parts.join(', ');
        },

        isFreeOrder() {
            if (this.orderSummary.isFree === true) {
                return true;
            }

            if (typeof this.orderSummary.totalValue === 'undefined' && typeof this.orderSummary.total === 'undefined') {
                return false;
            }

            return this.parseAmount(this.orderSummary.totalValue ?? this.orderSummary.total) <= 0;
        },

        /**
         * Check if form can be submitted
         */
        canSubmit() {
            return !this.submitting && (this.isFreeOrder || this.paymentMethod);
        }
    },

    async created() {
        await this.initialize();
    },

    methods: {
        parseAmount(value) {
            if (typeof value === 'number') {
                return Number.isFinite(value) ? value : 0;
            }

            return parseFloat(String(value || '0').replace(/<[^>]*>/g, '').replace(/[^0-9.-]/g, '')) || 0;
        },

        /**
         * Initialize checkout page
         */
        async initialize() {
            this.loading = true;

            try {
                // Fetch billing and order summary in parallel
                const [billingResult, orderSummaryResult] = await Promise.allSettled([
                    this.isLoggedIn ? axios.get(urls.billingDetails) : Promise.resolve(null),
                    axios.get(urls.orderSummary)
                ]);

                // Handle billing response
                if (billingResult.status === 'fulfilled' && billingResult.value?.data?.billing_address) {
                    this.billing = {
                        ...initialBilling,
                        ...billingResult.value.data.billing_address,
                    };
                    // If logged in and has billing, show display view
                    if (this.isLoggedIn && this.hasBillingInfo) {
                        this.showBillingForm = false;
                    }
                }

                // Handle order summary response
                if (orderSummaryResult.status === 'fulfilled') {
                    this.orderSummary = orderSummaryResult.value.data;
                }

            } catch (error) {
                console.error('Initialization error:', error);
                this.errorMessage = 'Failed to load checkout data. Please refresh the page.';
            } finally {
                this.loading = false;
            }
        },

        /**
         * Edit billing info (switch to form view)
         */
        editBilling() {
            this.tempBilling = { ...initialBilling, ...this.billing };
            this.showBillingForm = true;
        },

        /**
         * Save billing information
         */
        async saveBillingInfo() {
            this.errors = {};
            this.loading = true;

            try {
                if (!this.isLoggedIn) {
                    // For guests, validate only
                    const isValid = await this.validateBillingInfo();
                    if (isValid) {
                        this.showBillingForm = false;
                    }
                } else {
                    // For logged-in users, save to backend
                    const response = await axios.put(urls.updateBilling, this.tempBilling);
                    if (response.data.success) {
                        this.billing = response.data.billing_address;
                        this.showBillingForm = false;
                    }
                }
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading = false;
            }
        },

        /**
         * Validate billing info for guests
         */
        async validateBillingInfo() {
            try {
                const response = await axios.post(urls.validateBilling, this.tempBilling);

                if (response.data.success) {
                    const sanitizedBilling = response.data.billing_address || {};
                    this.tempBilling = { ...this.tempBilling, ...sanitizedBilling };
                    this.billing = { ...initialBilling, ...this.tempBilling };
                    return true;
                }
            } catch (error) {
                if (error.response?.status === 422) {
                    this.errors = error.response.data.errors || {};
                } else {
                    this.errorMessage = 'An error occurred while validating billing information.';
                }
            }
            return false;
        },

        /**
         * Update states when country changes
         */
        async updateStates(event) {
            const countryId = event.target.value;
            if (!countryId) {
                this.states = [];
                return;
            }

            this.loading = true;
            try {
                const response = await axios.post(urls.getStates, {
                    country_id: countryId,
                    action: 'cart_get_states',
                });
                this.states = response.data || [];
                this.tempBilling.country_id = countryId;
                this.tempBilling.state_id = 0;
            } catch (error) {
                console.error('Failed to load states:', error);
            } finally {
                this.loading = false;
            }
        },

        /**
         * Apply coupon code
         */
        async applyCoupon() {
            if (!this.couponData.code.trim()) return;

            this.couponData.error = '';
            this.couponData.success = false;
            this.loading = true;

            try {
                const response = await axios.put(urls.updateCart, {
                    code: this.couponData.code,
                    apply_coupon: 1,
                });
                this.orderSummary = response.data;
                this.couponData.applied = true;
                this.couponData.success = true;
            } catch (error) {
                this.couponData.error = error.response?.data?.error || 'Invalid coupon code';
            } finally {
                this.loading = false;
            }
        },

        /**
         * Remove applied coupon
         */
        async removeCoupon() {
            this.loading = true;
            try {
                const response = await axios.put(urls.updateCart, {
                    remove_coupon: '1',
                });
                this.orderSummary = response.data;
                this.couponData.applied = false;
                this.couponData.code = '';
                this.couponData.success = false;
            } catch (error) {
                this.couponData.error = error.response?.data?.error || 'Failed to remove coupon';
            } finally {
                this.loading = false;
            }
        },

        /**
         * Initialize selected payment method
         */
        async initializePaymentMethod() {
            if (!this.paymentMethod) return;

            const gateway = paymentGateways[this.paymentMethod];
            if (!gateway) {
                this.errorMessage = 'Unsupported payment method.';
                return;
            }

            this.loading = true;
            this.errorMessage = '';

            try {
                await this.$nextTick();

                const context = {
                    billing: this.billing,
                    orderSummary: this.orderSummary,
                    paymentMethod: this.paymentMethod,
                };

                const baseConfig = typeof gateway.config === 'function'
                    ? gateway.config(context)
                    : (gateway.config || {});

                this.gatewayConfig = await gateway.module.init({
                    containerId: `#payment-form-${this.paymentMethod}`,
                    ...baseConfig,
                });
            } catch (error) {
                console.error('Payment gateway init error:', error);
                this.errorMessage = error.message || 'Failed to initialize payment method.';
            } finally {
                this.loading = false;
            }
        },

        /**
         * Append reCAPTCHA token to payload
         */
        async appendRecaptcha(payload, action) {
            if (typeof window.chRecaptchaExecute !== 'function') return;

            payload.recaptcha_action = action;

            try {
                const token = await window.chRecaptchaExecute(action);
                payload['g-recaptcha-response'] = token;
            } catch (error) {
                console.error('reCAPTCHA error:', error);
                payload['g-recaptcha-response'] = '';
            }
        },

        /**
         * Submit the checkout form
         */
        async submitOrder(event) {
            event.preventDefault();

            // Reset errors
            this.errors = {};
            this.errorMessage = '';

            // Validate payment method
            if (!this.isFreeOrder && !this.paymentMethod) {
                this.errorMessage = messages.paymentMethodRequired || 'Please select a payment method.';
                this.scrollToTop();
                return;
            }

            // Determine which billing data to use
            // If form is visible, use tempBilling (for guests or editing)
            // Otherwise use saved billing
            const billingData = this.showBillingForm
                ? { ...this.tempBilling }
                : { ...this.billing };

            // For guests, validate billing first
            if (!this.isLoggedIn && this.showBillingForm) {
                const isValid = await this.validateBillingInfo();
                if (!isValid) {
                    return;
                }
                // After validation, update billing from tempBilling
                Object.assign(billingData, this.billing);
            }

            this.loading = true;
            this.submitting = true;

            try {
                // Prepare payload
                const payload = {
                    billing: billingData,
                    payment_method: this.isFreeOrder ? 'free' : this.paymentMethod,
                };

                // Attach custom field values if any products in the cart require them
                if (this.customFields && Object.keys(this.customFields).length > 0) {
                    payload.custom_fields = this.customFields;
                }

                // Append reCAPTCHA
                await this.appendRecaptcha(payload, 'checkout_order');

                if (!this.isFreeOrder) {
                    // Get payment gateway
                    const gateway = paymentGateways[this.paymentMethod];
                    if (!gateway) {
                        throw new Error('Unsupported payment method.');
                    }

                    // Generate payment token
                    if (gateway.module.createToken) {
                        const tokenData = await gateway.module.createToken({
                            ...this.gatewayConfig,
                            billing: billingData,
                            orderSummary: this.orderSummary,
                        });
                        Object.assign(payload, tokenData);
                    }
                }

                // Submit order
                const response = await axios.post(urls.saveOrder, payload);

                // Handle redirect
                if (response.data.redirect_url) {
                    if (response.data.external) {
                        const redirectUrl = encodeURIComponent(response.data.redirect_url);
                        window.location.href = `${urls.safeRedirect}?url=${redirectUrl}`;
                    } else {
                        window.location.href = response.data.redirect_url;
                    }
                    return;
                }

            } catch (error) {
                this.handleError(error);
                this.scrollToTop();
            } finally {
                this.loading = false;
                this.submitting = false;
            }
        },

        /**
         * Handle API errors
         */
        handleError(error) {
            if (error.response?.status === 422) {
                this.errors = error.response.data.errors || {};
                if (error.response.data.message) {
                    this.errorMessage = error.response.data.message;
                }
                // Handle recaptcha errors
                if (this.errors.recaptcha?.length) {
                    this.errorMessage = this.errors.recaptcha[0];
                }
            } else {
                this.errorMessage = error.response?.data?.message || error.message || 'An unexpected error occurred.';
            }
        },

        /**
         * Scroll to top of page
         */
        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        /**
         * Cancel billing edit
         */
        cancelBillingEdit() {
            this.showBillingForm = false;
            this.errors = {};
        }
    },

    watch: {
        /**
         * Initialize payment gateway when method changes
         */
        paymentMethod(newVal) {
            if (newVal) {
                this.initializePaymentMethod();
            }
        },

        /**
         * Clear coupon error when code changes
         */
        'couponData.code'(val) {
            if (this.couponData.error) {
                this.couponData.error = '';
            }
        }
    },
});

// Mount the Vue app
app.mount('#checkout-app');
