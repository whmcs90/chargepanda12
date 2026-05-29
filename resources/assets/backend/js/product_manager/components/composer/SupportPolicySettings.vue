<script setup>
import {computed, onMounted} from 'vue'
import {getConstantLabel, SUPPORT_DURATION_UNITS} from '../../constants.js'

const props = defineProps({
    policy: {
        type: Object,
        required: true
    },
    productType: {
        type: String,
        required: true
    }
})

// Set default support_description if empty
onMounted(() => {
    if (!props.policy.support_description) {
        props.policy.support_description = 'Receive all updates and new versions released during the support period.'
    }
})

const currencySymbol = computed(() => {
    const c = window.ChargePandaConfig?.currency
    if (!c) return '$'
    return c.format === '2' ? c.code : c.symbol
})

// Helper to reset defects if disabled
</script>

<template>
    <div class="card rounded-xl border-0 p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h6 fw-semibold d-flex align-items-center gap-2 mb-1">
                    <span class="bg-warning-subtle text-warning p-1 rounded-3 d-flex"><span class="material-icons fs-5">verified_user</span></span>
                    Support & Updates Policy
                </h2>
                <p class="small text-secondary mb-0">Define how long customers receive updates and support.</p>
            </div>
        </div>

        <!-- Info Alert for Subscriptions -->
        <div v-if="productType === 'advanced'" class="alert alert-info border-0 bg-info-subtle text-info small d-flex align-items-center gap-2 mb-4">
            <span class="material-icons fs-5">info</span>
            <div>
                <strong>Note:</strong> Subscription products always receive the latest updates while their subscription is active. 
                These settings primarily affect one-time purchases if you offer them as well.
            </div>
        </div>

        <div class="animate__animated animate__fadeIn">
            
            <!-- Duration -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium w-100">Support Duration</label>
                    <div class="input-group">
                        <input type="number" class="form-control" v-model="policy.support_duration" placeholder="12">
                        <select class="form-select bg-light" v-model="policy.support_duration_unit" style="max-width: 120px;">
                            <option v-for="(value, key) in SUPPORT_DURATION_UNITS" :key="key" :value="value">
                                {{ getConstantLabel('SUPPORT_DURATION_UNITS', value) }}
                            </option>
                        </select>
                    </div>
                    <div class="form-text x-small">Period during which buyers receive free updates.</div>
                </div>
                
                <div class="col-md-6">
                     <label class="form-label fw-medium w-100">Support Starts From</label>
                     <select class="form-select" disabled>
                        <option selected>Purchase Date</option>
                     </select>
                     <div class="form-text x-small">Currently fixed to purchase date.</div>
                </div>
            </div>

             <!-- Description -->
            <div class="mb-4">
                <label class="form-label fw-medium">Support Policy Description</label>
                <textarea class="form-control" v-model="policy.support_description" rows="2" placeholder="e.g. Receive all updates and new versions released during the support period."></textarea>
            </div>

            <hr class="border-light-subtle my-4">

            <!-- Post-Support Pricing -->
            <h6 class="text-xs fw-bold text-secondary text-uppercase mb-3">Post-Support Renewal</h6>
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium w-100">Discount Type</label>
                    <select class="form-select" v-model.number="policy.discount_type">
                        <option :value="1">Percentage of Current Price</option>
                        <option :value="2">Fixed Amount</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium w-100">Discount Value</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-secondary border-end-0">{{ policy.discount_type === 2 ? currencySymbol : '%' }}</span>
                        <input type="number" class="form-control border-start-0 ps-1" v-model="policy.discount_value" placeholder="50">
                    </div>
                </div>
            </div>

        </div>
        
    </div>
</template>
