<script setup>
import {computed, ref} from 'vue'
import {BILLING_CYCLES, getConstantLabel} from '../../constants.js'

const props = defineProps({
    addons: {
        type: Array,
        required: true
    },
    plans: {
        type: Array,
        default: () => []
    },
    pricingMode: {
        type: String,
        default: 'simple'
    },
    lockBillingCycle: {
        type: String,
        default: null // If set (e.g. 'one-time'), it forces this billing efficiency
    }
})

const emit = defineEmits(['add-addon', 'update-addon', 'remove-addon'])

const currencySymbol = computed(() => {
    const c = window.ChargePandaConfig?.currency
    if (!c) return '$'
    return c.format === '2' ? c.code : c.symbol
})

// --- Modal State ---
const showModal = ref(false)
const editingIndex = ref(-1)
const localAddon = ref({})
const errors = ref({})

const initAddon = () => ({
    id: crypto.randomUUID(),
    name: '',
    price: '0.00',
    price: '0.00',
    billing: props.lockBillingCycle || BILLING_CYCLES.BILLING_CYCLE_MONTHLY,
    description: '',
    description: '',
    plan_ids: props.plans.length === 1 ? [props.plans[0].id] : [] // Auto-assign if single plan
})

const openModal = (index = -1) => {
    editingIndex.value = index
    if (index > -1) {
        const addon = JSON.parse(JSON.stringify(props.addons[index]))
        if (!addon.plan_ids) addon.plan_ids = []
        if (!addon.planOverrides) addon.planOverrides = {} // { planId: { billing: price } }
        
        // Sync existing overrides from plans prop if missing in local state
        // (This allows 2-way sync: validation if parent passed correct data)
        // For now, rely on what's passed in 'addon' object, assuming parent constructs it correctly.
        
        localAddon.value = addon
    } else {
        localAddon.value = initAddon()
        localAddon.value.planOverrides = {}
    }
    errors.value = {}
    showModal.value = true
}

// Modal Toggle Plan
const togglePlanInModal = (planId) => {
    const currentResults = localAddon.value.plan_ids || []
    if (currentResults.includes(planId)) {
        localAddon.value.plan_ids = currentResults.filter(id => id !== planId)
        // Clean up overrides
        if (localAddon.value.planOverrides && localAddon.value.planOverrides[planId]) {
            delete localAddon.value.planOverrides[planId]
        }
    } else {
        localAddon.value.plan_ids.push(planId)
    }
}

// Get/Set Overrides
const getPlanPriceOverride = (planId, billing) => {
    if (!localAddon.value.planOverrides) return ''
    if (!localAddon.value.planOverrides[planId]) return ''
    return localAddon.value.planOverrides[planId][billing] || ''
}

const setPlanPriceOverride = (planId, billing, price) => {
    if (!localAddon.value.planOverrides) localAddon.value.planOverrides = {}
    if (!localAddon.value.planOverrides[planId]) localAddon.value.planOverrides[planId] = {}
    localAddon.value.planOverrides[planId][billing] = price
}

// Quick Toggle Plan for List View
const togglePlan = (addonIndex, planId) => {
    const addon = props.addons[addonIndex]
    const currentPlans = addon.plan_ids || []
    
    let newPlans = []
    if (currentPlans.includes(planId)) {
        newPlans = currentPlans.filter(pid => pid !== planId)
    } else {
        newPlans = [...currentPlans, planId]
    }
    
    const updatedAddon = { ...addon, plan_ids: newPlans }
    emit('update-addon', { index: addonIndex, addon: updatedAddon })
}

const validateAddon = () => {
    const errs = {}
    
    // Basic validation
    if (!localAddon.value.name || localAddon.value.name.trim() === '') {
        errs.name = 'Addon name is required.'
    }

    if (props.pricingMode === 'simple') {
        const price = parseFloat(localAddon.value.price)
        if (isNaN(price) || price < 0) {
            errs.price = 'A valid price is required.'
        }
    } else {
        // Variable Mode Validation
        if (!localAddon.value.plan_ids || localAddon.value.plan_ids.length === 0) {
            errs.plan_ids = 'Please assign this addon to at least one plan.'
        } else if (!props.lockBillingCycle) {
            // Validate specific tier prices if not locked to one-time
            localAddon.value.plan_ids.forEach(pid => {
                const plan = props.plans.find(p => p.id === pid)
                if (plan && plan.prices) {
                    plan.prices.forEach(priceTier => {
                        const billingKey = priceTier.billing
                        let overridePrice = null
                        
                        if (localAddon.value.planOverrides && localAddon.value.planOverrides[pid]) {
                            overridePrice = localAddon.value.planOverrides[pid][billingKey]
                        }
                        
                        if (overridePrice === null || overridePrice === undefined || overridePrice === '') {
                             errs[`plan_price_${pid}_${billingKey}`] = `Price is required for ${plan.name} (${getConstantLabel('BILLING_CYCLES', billingKey) || billingKey}).`
                        } else {
                            const parsed = parseFloat(overridePrice)
                            if (isNaN(parsed) || parsed < 0) {
                                errs[`plan_price_${pid}_${billingKey}`] = `Valid numeric price is required for ${plan.name} (${getConstantLabel('BILLING_CYCLES', billingKey) || billingKey}).`
                            }
                        }
                    })
                }
            })
        }
    }
    
    errors.value = errs
    return Object.keys(errs).length === 0
}

const saveAddon = () => {
    if (!validateAddon()) return

    if (props.pricingMode === 'simple') {
        // Auto-assign to the single plan in simple mode
        if (props.plans.length === 1 && (!localAddon.value.plan_ids || localAddon.value.plan_ids.length === 0)) {
            localAddon.value.plan_ids = [props.plans[0].id]
        }
    }

    if (editingIndex.value > -1) {
        emit('update-addon', { index: editingIndex.value, addon: localAddon.value })
    } else {
        emit('add-addon', localAddon.value)
    }
    showModal.value = false
}

const removeAddon = (index) => {
    let message = 'Delete this addon?';
    if (props.pricingMode === 'variable') {
        message = 'Delete this addon? It will be removed from all plans.';
    }
    
    if(confirm(message)) {
        emit('remove-addon', index)
    }
}

// Helper: Calculate Price Display
const getPriceDisplay = (addon) => {
    // Collect all prices from overrides
    const prices = []
    if (addon.planOverrides) {
        Object.values(addon.planOverrides).forEach(planPricing => {
            Object.values(planPricing).forEach(price => {
                const num = parseFloat(price)
                if (!isNaN(num)) prices.push(num)
            })
        })
    }
    
    // Also include global price if set (though we are hiding input, old data might have it)
    if (addon.price && parseFloat(addon.price) > 0) prices.push(parseFloat(addon.price))
    
    if (prices.length === 0) return 'Free'
    
    // Find min/max
    const min = Math.min(...prices)
    const max = Math.max(...prices)
    
    const sym = currencySymbol.value
    if (min === max) return `${sym}${min.toFixed(2)}`
    return `From ${sym}${min.toFixed(2)}`
}
</script>

<template>
    <div class="card rounded-xl border-0 p-4">
        <!-- Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h6 fw-semibold d-flex align-items-center gap-2 mb-1">
                    <span class="bg-info-subtle text-info p-1 rounded-3 d-flex"><span class="material-icons fs-5">extension</span></span>
                    Global Addons & Extras
                </h2>
                <p class="small text-secondary mb-0">Define optional extras available for your product.</p>
            </div>
            <button class="btn btn-primary d-flex align-items-center gap-2 btn-sm px-3 shadow-sm" @click="openModal(-1)">
                <span class="material-icons fs-6">add</span> 
                Create Addon
            </button>
        </div>

        <!-- Empty State -->
        <div v-if="addons.length === 0" class="text-center py-5 border border-dashed rounded bg-light">
            <span class="material-icons fs-1 text-secondary opacity-25 mb-2">extension_off</span>
            <p class="small text-secondary mb-0">No addons defined used.</p>
            <button class="btn btn-secondary text-decoration-none small fw-medium" @click="openModal(-1)">Create your first addon</button>
        </div>

        <!-- Addon List -->
        <div v-else class="row g-3">
            <div class="col-md-6" v-for="(addon, index) in addons" :key="addon.id">
                <div class="card h-100 border rounded-lg shadow-sm hover-border-primary transition group-action">
                    <div class="card-body p-3 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-icons text-info fs-5">extension</span>
                                <h6 class="fw-medium mb-0 text-sm">{{ addon.name }}</h6>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link p-0 text-secondary" type="button" @click="openModal(index)">
                                    <span class="material-icons fs-6">edit</span>
                                </button>
                                <button class="btn btn-link p-0 text-secondary ms-2 hover-text-danger" type="button" @click="removeAddon(index)">
                                    <span class="material-icons fs-6">delete</span>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mt-auto d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-light text-secondary border fw-medium px-2 py-1 text-xs">
                                {{ getPriceDisplay(addon) }}
                            </span>
                        </div>

                        <!-- Plan Availability (Only if multiple plans exist or variable mode) -->
                        <div v-if="plans.length > 1 || pricingMode === 'variable'" class="mt-2 pt-2 border-top">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="x-small fw-bold text-uppercase text-secondary">Availability:</span>
                                    
                                    <!-- Unassigned Warning -->
                                    <span v-if="!addon.plan_ids || addon.plan_ids.length === 0" 
                                          class="badge bg-danger-subtle text-danger d-flex align-items-center p-1 gap-1">
                                        <span class="material-icons fs-6" style="font-size: 14px !important;">warning</span>
                                        Unassigned
                                    </span>

                                    <!-- Assigned Plans -->
                                    <div v-else class="d-flex flex-wrap gap-1">
                                        <span v-for="planId in addon.plan_ids" :key="planId" 
                                              class="badge bg-success-subtle text-success border border-success-subtle p-1">
                                            {{ plans.find(p => p.id === planId)?.name || 'Unknown Plan' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <div class="modal fade show d-block" v-if="showModal" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-xl border-0 shadow-lg">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-semibold">{{ editingIndex > -1 ? 'Edit Addon' : 'New Addon' }}</h5>
                        <button type="button" class="btn-close" @click="showModal = false"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <!-- Validation Errors -->
                            <div v-if="Object.keys(errors).length > 0" class="alert alert-danger border-0 py-2 px-3 small mb-0">
                                <div v-for="(msg, key) in errors" :key="key" class="d-flex align-items-center gap-1">
                                    <span class="material-icons" style="font-size: 14px;">error</span>
                                    {{ msg }}
                                </div>
                            </div>

                            <div>
                                <label class="form-label small fw-medium text-secondary mb-1">Addon Name</label>
                                <input type="text" class="form-control py-2" v-model="localAddon.name" placeholder="e.g. Priority Support">
                            </div>

                            <!-- Global Price (One-Time Mode Only) -->
                            <div v-if="lockBillingCycle" class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-medium text-secondary mb-1">Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 text-secondary py-2">$</span>
                                        <input type="text" class="form-control border-start-0 ps-0 py-2" v-model="localAddon.price" placeholder="0.00">
                                    </div>
                                </div>
                                <!-- No Billing Dropdown needed if locked to one-time -->
                            </div>
                            
                            <!-- Description -->
                            <div>
                                <label class="form-label small fw-medium text-secondary mb-1">Description (Optional)</label>
                                <textarea class="form-control py-2" rows="2" v-model="localAddon.description" placeholder="Briefly describe what this addon provides..."></textarea>
                            </div>

                            <!-- Plan Pricing Overrides -->
                            <div v-if="plans.length > 0 && (!pricingMode || pricingMode === 'variable')" class="pt-3 border-top mt-2">
                                <label class="form-label small fw-bold text-uppercase text-secondary mb-3">Plan Availability & Pricing</label>
                                
                                <div class="d-flex flex-column gap-3">
                                    <div v-for="plan in plans" :key="plan.id" class="card border rounded-lg p-3 bg-light bg-opacity-10">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" :id="'pchk_' + plan.id" 
                                                       :checked="localAddon.plan_ids?.includes(plan.id)"
                                                       @change="togglePlanInModal(plan.id)">
                                                <label class="form-check-label fw-medium small" :for="'pchk_' + plan.id">{{ plan.name }}</label>
                                            </div>
                                        </div>

                                        <!-- Pricing Inputs (Only if enabled AND not forced one-time) -->
                                        <div v-if="localAddon.plan_ids?.includes(plan.id) && !lockBillingCycle" class="ps-4 ms-1 border-start">
                                            <div class="row g-2">
                                                <div v-for="price in plan.prices" :key="price.id" class="col-md-6">
                                                    <label class="form-label x-small text-secondary mb-1">{{ getConstantLabel('BILLING_CYCLES', price.billing) }} Price</label>
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text bg-white border-end-0 text-secondary">$</span>
                                                        <input type="text" class="form-control border-start-0 ps-0" 
                                                               :value="getPlanPriceOverride(plan.id, price.billing)"
                                                               @input="e => setPlanPriceOverride(plan.id, price.billing, e.target.value)"
                                                               :placeholder="localAddon.price || '0.00'">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0 pb-4 px-4">
                        <button type="button" class="btn btn-light text-secondary" @click="showModal = false">Cancel</button>
                        <button type="button" class="btn btn-primary px-4" @click="saveAddon">Save Addon</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
