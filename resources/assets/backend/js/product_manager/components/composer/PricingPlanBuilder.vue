<script setup>
import {computed, onMounted, ref} from 'vue'
import FeatureComparisonMatrix from './FeatureComparisonMatrix.vue'
import {BILLING_CYCLES, DURATION_UNITS, getConstantLabel, LICENSE_VALIDITY, TRIAL_UNITS} from '../../constants.js'

const props = defineProps({
    plans: {
        type: Array,
        required: true
    },
    // Global Repositories
    files: {
        type: Array,
        default: () => []
    },
    addons: {
        type: Array,
        default: () => []
    },
    // Context to hide/show certain fields 
    isAdvancedMode: {
        type: Boolean,
        default: true
    },
    isEmbedded: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['add-plan', 'update-plan', 'remove-plan'])

// --- Pricing Model Registry (fetched from backend) ---
// Populated on mount; drives the dropdown, field visibility, and plan table display.
const pricingModels = ref([])

// Fast lookup: { 'fixed': { key, admin_label, badge_label, uses_per_unit_amount, ... }, ... }
const pricingModelMap = computed(() => {
    const map = {}
    pricingModels.value.forEach(m => { map[m.key] = m })
    return map
})

const getPricingModelMeta = (key) => pricingModelMap.value[key] ?? pricingModelMap.value['fixed'] ?? null

// --- Module Plan Tabs (fetched from backend) ---
// Populated on mount from plan.tabs singletons registered by modules.
const planTabs = ref([])
const planTabContents = ref({}) // cache: { [tabKey]: htmlString }
const planTabLoading = ref({}) // { [tabKey]: bool }

onMounted(async () => {
    try {
        const res = await axios.get(window.pricingModelsUrl)
        if (res.data.success) {
            pricingModels.value = res.data.pricing_models
        }
    } catch (e) {
        console.error('ChargePanda: failed to load pricing models', e)
        // Fallback: inject fixed so the builder is never completely broken
        pricingModels.value = [{ key: 'fixed', admin_label: 'Fixed Price', badge_label: '', uses_per_unit_amount: false, per_unit_label: '', per_unit_suffix: '', per_unit_help: '' }]
    }

    if (window.planTabsUrl) {
        try {
            const tabsRes = await axios.get(window.planTabsUrl)
            if (tabsRes.data.success) planTabs.value = tabsRes.data.tabs
        } catch (e) {
            console.error('ChargePanda: failed to load plan tabs', e)
        }
    }
})

// --- Computed ---
const currencySymbol = computed(() => {
    const c = window.ChargePandaConfig?.currency
    if (!c) return '$'
    return c.format === '2' ? c.code : c.symbol
})

const anyPlanHasLicense = computed(() => props.plans.some(p => p.issueLicense))

const getLicenseLabel = (plan) => {
    if (!plan.issueLicense) return null
    if (plan.licenseValidity === LICENSE_VALIDITY.LICENSE_VALIDITY_CUSTOM && plan.licenseDuration) {
        const unit = getConstantLabel('DURATION_UNITS', plan.licenseDurationUnit) || ''
        return `${plan.licenseDuration} ${unit}`
    }
    return 'Lifetime'
}

// --- Modal State ---
const showModal = ref(false)
const editingIndex = ref(-1) // -1 = creating new
const localPlan = ref({}) // Buffer for editing
const activeTab = ref('pricing') // pricing, resources, settings

// Initialize local plan buffer
// We now use a 'prices' array for the tiers
const initPlan = () => ({
    id: crypto.randomUUID(),
    name: '',
    description: '',
    // Resource Assignment
    fileIds: [],
    planAddons: [], // Changed from addonIds to planAddons (array of objects {id, price})
    // License Settings
    issueLicense: false,
    licenseValidity: 'lifetime', // lifetime, custom
    licenseDuration: 1,
    licenseDurationUnit: DURATION_UNITS.LICENSE_VALIDITY_YEARS,
    activationLimit: '',
    // Download Limit
    dailyDownloadLimit: null,
    // Entitlements (feature gating + pricing page display)
    entitlements: [],
    // Pricing
    prices: [
        {
            id: crypto.randomUUID(),
            tierName: '',
            price: '0.00',
            setupFee: '0.00',
            billing: BILLING_CYCLES.BILLING_CYCLE_MONTHLY,
            billingCycleCount: '',
            trial: false,
            trialDays: 14,
            trialUnit: TRIAL_UNITS.TRIAL_DURATION_DAYS,
            pricingModel: 'fixed',
            perUnitAmount: '0.00',
            showMore: false
        }
    ]
})

const openModal = (index = -1) => {
    editingIndex.value = index
    let plan

    if (index > -1) {
        // Edit Mode: Clone existing plan
        plan = JSON.parse(JSON.stringify(props.plans[index]))

        // Migration: If plan is old style (root price), convert to prices array
        if (!plan.prices || plan.prices.length === 0) {
            plan.prices = [{
                id: crypto.randomUUID(),
                price: plan.price || '0.00',
                setupFee: plan.setupFee || '0.00',
                billing: plan.billing || BILLING_CYCLES.BILLING_CYCLE_MONTHLY,
                trial: plan.trial || false,
                trialDays: plan.trialDays || 14,
                trialUnit: plan.trialUnit || TRIAL_UNITS.TRIAL_DURATION_DAYS
            }]
        }
    } else {
        // Create Mode
        plan = initPlan()
        
        // If Simple mode (Variable), default to 'one-time'
        if (!props.isAdvancedMode && plan.prices[0]) {
            plan.prices[0].billing = 'one-time'
        }
    }

    if (!plan.features) plan.features = []
    if (!plan.entitlements) plan.entitlements = []

    // Migration: Addons (Strings -> Objects)
    // If we have addonIds but no/empty planAddons, migrate them.
    // Migration: Addons (Strings -> Objects)
    // If we have addonIds but no/empty planAddons, migrate them.
    if (plan.addonIds && plan.addonIds.length > 0 && (!plan.planAddons || plan.planAddons.length === 0)) {
        plan.planAddons = plan.addonIds.map(id => {
            const globalAddon = props.addons.find(a => a.id === id)
            // Default: same price for all tiers
            const pricing = {}
            if (plan.prices) {
                plan.prices.forEach(p => {
                    pricing[p.billing] = globalAddon ? globalAddon.price : '0.00'
                })
            }
            return {
                id: id,
                pricing: pricing
            }
        })
        delete plan.addonIds // Cleanup old ID array
    } 
    // Ensure array exists if not migrated
    if (!plan.planAddons) {
        plan.planAddons = []
    }
    // Also ensure fileIds exist
    if (!plan.fileIds) {
        plan.fileIds = []
    }

    // Migration: Ensure all tier fields exist on loaded plans
    if (plan.prices) {
        plan.prices.forEach(p => {
            if (!p.trialUnit)                      p.trialUnit = TRIAL_UNITS.TRIAL_DURATION_DAYS
            if (p.showMore === undefined)           p.showMore = false
            if (p.tierName === undefined)           p.tierName = ''
            if (p.billingCycleCount === undefined)  p.billingCycleCount = ''
            if (p.pricingModel === undefined)       p.pricingModel = 'fixed'
            if (p.perUnitAmount === undefined)      p.perUnitAmount = '0.00'
        })
    }

    localPlan.value = plan
    activeTab.value = 'pricing'
    planTabContents.value = {} // clear module tab cache when switching plans
    showModal.value = true
}

// --- Addon Logic ---
const isAddonActive = (addonId) => {
    return localPlan.value.planAddons.some(a => a.id === addonId)
}

const toggleAddon = (addonId, defaultPrice) => {
    const index = localPlan.value.planAddons.findIndex(a => a.id === addonId)
    if (index > -1) {
        localPlan.value.planAddons.splice(index, 1)
    } else {
        // Initialize pricing for all current tiers
        const pricing = {}
        localPlan.value.prices.forEach(p => {
             pricing[p.billing] = defaultPrice
        })
        
        localPlan.value.planAddons.push({
            id: addonId,
            pricing: pricing
        })
    }
}

const getAddonPrice = (addonId, billingCycle) => {
    const addon = localPlan.value.planAddons.find(a => a.id === addonId)
    if (!addon || !addon.pricing) return ''
    return addon.pricing[billingCycle] || ''
}

const updateAddonPrice = (addonId, billingCycle, newPrice) => {
    const addon = localPlan.value.planAddons.find(a => a.id === addonId)
    if (addon) {
        if (!addon.pricing) addon.pricing = {}
        addon.pricing[billingCycle] = newPrice
    }
}

const addPriceTier = () => {
    localPlan.value.prices.push({
        id: crypto.randomUUID(),
        tierName: '',
        price: '0.00',
        setupFee: '0.00',
        billing: 'year',
        billingCycleCount: '',
        trial: false,
        trialDays: 14,
        trialUnit: 'day',
        pricingModel: 'fixed',
        perUnitAmount: '0.00',
        showMore: false
    })
}

const removePriceTier = (pIndex) => {
    localPlan.value.prices.splice(pIndex, 1)
}

// --- Entitlement Logic ---
const addEntitlement = () => {
    localPlan.value.entitlements.push({ key: '', value: '', label: '', is_visible: true })
}

const removeEntitlement = (index) => {
    localPlan.value.entitlements.splice(index, 1)
}

// --- Validation ---
const errors = ref({})

const validatePlan = () => {
    const errs = {}
    const plan = localPlan.value

    if (!plan.name || !plan.name.trim()) {
        errs.name = 'Plan name is required.'
    }

    if (plan.prices && plan.prices.length > 0) {
        plan.prices.forEach((price, i) => {
            if (price.price === '' || price.price === null || price.price === undefined) {
                errs[`price_${i}`] = `Price is required for pricing option ${i + 1}.`
            }
            if (price.trial) {
                if (!price.trialDays || Number(price.trialDays) <= 0) {
                    errs[`trial_${i}`] = `Trial duration is required when trial is enabled (option ${i + 1}).`
                }
                if (!price.trialUnit) {
                    errs[`trialUnit_${i}`] = `Trial unit is required (option ${i + 1}).`
                }
            }
        })
    }

    errors.value = errs
    return Object.keys(errs).length === 0
}

const savePlan = () => {
    if (!validatePlan()) return

    if (editingIndex.value > -1) {
        emit('update-plan', { index: editingIndex.value, plan: localPlan.value })
    } else {
        emit('add-plan', localPlan.value)
    }
    showModal.value = false
}

const removePlan = (index) => {
    emit('remove-plan', index)
}

// --- Module Plan Tab Logic ---

// True when the current plan has never been saved (frontend UUID, not a DB integer ID).
const isNewPlan = computed(() => {
    const id = localPlan.value?.id
    return !id || String(id).includes('-')
})

const activateModuleTab = async (tab) => {
    activeTab.value = tab.key
    if (planTabContents.value[tab.key] !== undefined) return // already cached
    if (isNewPlan.value) return // nothing to load — "save first" placeholder is shown

    planTabLoading.value[tab.key] = true
    try {
        const res = await axios.get(tab.contentUrl, { params: { plan_id: localPlan.value.id } })
        planTabContents.value[tab.key] = res.data
    } catch (e) {
        planTabContents.value[tab.key] = '<div class="alert alert-danger m-3 small">Failed to load tab content.</div>'
    } finally {
        planTabLoading.value[tab.key] = false
    }
}

// Event delegation: catches submit events from any <form> inside a module tab's v-html content.
const handleModuleTabSubmit = async (event, tab) => {
    const form = event.target
    const submitBtn = form.querySelector('[type="submit"]')
    if (submitBtn) submitBtn.disabled = true

    try {
        const formData = new FormData(form)
        const response = await axios.post(form.action, Object.fromEntries(formData))
        if (response.data.success) {
            // Bust the cache and reload the tab content
            delete planTabContents.value[tab.key]
            await activateModuleTab(tab)
        }
    } catch (e) {
        console.error('ChargePanda: module tab submit error', e)
    } finally {
        if (submitBtn) submitBtn.disabled = false
    }
}

</script>

<template>
    <!-- Table Layout -->
    <div :class="['card rounded-xl', isEmbedded ? 'border-0 shadow-none' : 'border']">
        <div class="card-header bg-white p-4 d-flex align-items-center justify-content-between" 
             :class="isEmbedded ? 'px-0 pt-0 pb-3 border-bottom-0' : 'border-bottom'">
            <div>
                <h2 v-if="!isEmbedded" class="h6 fw-semibold d-flex align-items-center gap-2 mb-1">
                    <span class="bg-primary-subtle text-primary p-1 rounded-3 d-flex"><span class="material-icons fs-5">monetization_on</span></span>
                    Plan Builder
                </h2>
                <p v-if="!isEmbedded" class="small text-secondary mb-0">Define subscription tiers or variants for your product.</p>
                <p v-else class="small text-secondary mb-0 fw-medium">Variants</p>
            </div>
            <button class="btn btn-primary d-flex align-items-center gap-2 btn-sm px-3 shadow-sm" @click="openModal(-1)">
                <span class="material-icons fs-6">add</span> 
                {{ isAdvancedMode ? 'Add Plan' : 'Add Variant' }}
            </button>
        </div>

        <div class="table-responsive" :class="isEmbedded ? 'border rounded-lg' : ''">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="px-4 py-3" style="width: 40px;"></th>
                        <th class="px-4 py-3">Plan Name</th>
                        <th class="px-4 py-3">Pricing</th>
                        <th class="px-4 py-3" v-if="isAdvancedMode">License</th>
                        <th class="px-4 py-3 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(plan, index) in plans" :key="plan.id">
                        <td class="px-4">
                            <span class="material-icons text-secondary cursor-grab opacity-50">drag_indicator</span>
                        </td>
                        <td class="px-4">
                            <div class="fw-medium">{{ plan.name || 'Untitled Plan' }}</div>
                            <div class="x-small text-secondary" style="font-size: 0.75rem;">
                                ID: {{ String(plan.id).substring(0,8) }}
                                <span v-if="plan.fileIds?.length" class="ms-1 px-1 border rounded bg-light text-nowrap" title="Files Assigned">
                                    <span class="material-icons align-middle" style="font-size:10px;">attach_file</span>
                                    {{ plan.fileIds.length }}
                                </span>
                            </div>
                        </td>
                        <!-- Price + Billing Cycle merged -->
                        <td class="px-4">
                            <div v-if="plan.prices && plan.prices.length > 0">
                                <div v-for="price in plan.prices" :key="price.id" class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-semibold">
                                        <template v-if="getPricingModelMeta(price.pricingModel)?.uses_per_unit_amount">
                                            {{ currencySymbol }}{{ price.perUnitAmount || '0.00' }}{{ getPricingModelMeta(price.pricingModel)?.per_unit_suffix }}
                                        </template>
                                        <template v-else>{{ currencySymbol }}{{ price.price || '0.00' }}</template>
                                    </span>
                                    <span v-if="isAdvancedMode" class="badge bg-light text-secondary border fw-normal text-capitalize" style="font-size: 0.7rem;">{{ getConstantLabel('BILLING_CYCLES', price.billing) || price.billing }}</span>
                                    <span v-if="getPricingModelMeta(price.pricingModel)?.badge_label" class="badge bg-info-subtle text-info border border-info-subtle fw-normal" style="font-size: 0.7rem;">{{ getPricingModelMeta(price.pricingModel).badge_label }}</span>
                                </div>
                            </div>
                            <div v-else class="fw-semibold">{{ currencySymbol }}{{ plan.price || '0.00' }}</div>
                        </td>
                        <!-- License Info (Advanced Only) -->
                        <td class="px-4" v-if="isAdvancedMode">
                            <span v-if="plan.issueLicense" class="badge bg-success-subtle text-success border border-success-subtle d-inline-flex align-items-center gap-1">
                                <span class="material-icons" style="font-size: 12px;">vpn_key</span>
                                {{ getLicenseLabel(plan) }}
                            </span>
                            <span v-else class="text-secondary small">—</span>
                        </td>
                        <td class="px-4 text-end">
                            <button class="btn btn-sm btn-light text-secondary p-1 me-1" @click="openModal(index)">
                                <span class="material-icons fs-6">edit</span>
                            </button>
                            <button class="btn btn-sm btn-light text-secondary p-1 hover-text-danger" @click="removePlan(index)">
                                <span class="material-icons fs-6">delete</span>
                            </button>
                        </td>
                    </tr>
                    <tr v-if="plans.length === 0">
                        <td :colspan="isAdvancedMode ? 5 : 4" class="text-center py-4 text-secondary small">
                            No plans defined. Click "Add Plan" to create one.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Feature Matrix (Variable Mode) -->
        <FeatureComparisonMatrix 
            v-if="(isAdvancedMode || isEmbedded) && plans.length > 0" 
            :plans="plans" 
        />
    </div>

    <!-- Modal (Backdrop + Content) -->
    <div class="modal fade show d-block" v-if="showModal" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"> <!-- modal-lg for more space -->
            <div class="modal-content rounded-xl border-0 shadow-lg">
                <div class="modal-header border-bottom-0 pb-0 d-block">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="modal-title fw-semibold">{{ editingIndex > -1 ? 'Edit Plan' : 'Add New Plan' }}</h5>
                        <button type="button" class="btn-close" @click="showModal = false"></button>
                    </div>
                    
                    <!-- Tabs -->
                    <ul class="nav nav-tabs card-header-tabs mx-0">
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" :class="{ active: activeTab === 'pricing' }" href="#" @click.prevent="activeTab = 'pricing'">
                                Pricing
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" :class="{ active: activeTab === 'features' }" href="#" @click.prevent="activeTab = 'features'">
                                Features
                                <span v-if="localPlan.entitlements?.length" class="badge bg-primary-subtle text-primary ms-1" style="font-size:0.65rem;">{{ localPlan.entitlements.length }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link small fw-medium" :class="{ active: activeTab === 'settings' }" href="#" @click.prevent="activeTab = 'settings'">
                                Settings
                            </a>
                        </li>
                        <!-- Module-injected tabs (registered via registerPlanTab()) -->
                        <li class="nav-item" v-for="tab in planTabs" :key="tab.key">
                            <a class="nav-link small fw-medium" :class="{ active: activeTab === tab.key }"
                               href="#" @click.prevent="activateModuleTab(tab)">
                                {{ tab.label }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="modal-body bg-light bg-opacity-10">
                    <div class="tab-content p-3">
                        
                        <!-- TAB 1: PRICING -->
                        <div v-if="activeTab === 'pricing'" class="d-flex flex-column gap-4">
                            <!-- Validation Errors -->
                            <div v-if="Object.keys(errors).length > 0" class="alert alert-danger border-0 py-2 px-3 small mb-3">
                                <div v-for="(msg, key) in errors" :key="key" class="d-flex align-items-center gap-1">
                                    <span class="material-icons" style="font-size: 14px;">error</span>
                                    {{ msg }}
                                </div>
                            </div>

                            <!-- 1. General Info -->
                            <div>
                                <label class="form-label x-small fw-bold text-secondary text-uppercase mb-1">Plan Name</label>
                                <input type="text" class="form-control mb-3" v-model="localPlan.name" placeholder="e.g. Pro License (Bundle)">
                                
                                <label class="form-label x-small fw-bold text-secondary text-uppercase mb-1">Short Description (Optional)</label>
                                <input type="text" class="form-control" v-model="localPlan.description" placeholder="Brief description of who this plan is for">
                            </div>

                            <!-- 2. Pricing Tiers -->
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label x-small fw-bold text-secondary text-uppercase mb-0">Pricing Options</label>
                                    <button v-if="isAdvancedMode" class="btn btn-link text-primary p-0 small text-decoration-none d-flex align-items-center gap-1" @click="addPriceTier">
                                        <span class="material-icons fs-6">add_circle_outline</span> Add Price
                                    </button>
                                </div>

                                <div class="d-flex flex-column gap-3">
                                    <div v-for="(price, pIndex) in localPlan.prices" :key="price.id" 
                                        class="p-3 bg-white border rounded-lg position-relative shadow-sm">
                                        
                                        <!-- Remove Tier Button (if more than 1) -->
                                        <button v-if="localPlan.prices.length > 1" 
                                                class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 p-1 text-secondary hover-text-danger"
                                                @click="removePriceTier(pIndex)"
                                                style="z-index: 5;">
                                            <span class="material-icons fs-6">close</span>
                                        </button>

                                        <div class="row g-4">

                                            <!-- Pricing Model (Advanced Only) -->
                                            <div class="col-12" v-if="isAdvancedMode">
                                                <label class="form-label small fw-medium text-secondary mb-1">Pricing Model</label>
                                                <select class="form-select py-2" v-model="price.pricingModel">
                                                    <option v-for="model in pricingModels" :key="model.key" :value="model.key">
                                                        {{ model.admin_label }}
                                                    </option>
                                                </select>
                                            </div>

                                            <!-- Price (shown when model does NOT use per_unit_amount) -->
                                            <div :class="isAdvancedMode ? 'col-md-6' : 'col-12'" v-if="!isAdvancedMode || !getPricingModelMeta(price.pricingModel)?.uses_per_unit_amount">
                                                <label class="form-label small fw-medium text-secondary mb-1">Price</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0 text-secondary py-2">$</span>
                                                    <input type="text" class="form-control border-start-0 ps-0 py-2 rounded-0" v-model="price.price" placeholder="0.00">
                                                </div>
                                            </div>

                                            <!-- Per Unit Amount (shown when model uses per_unit_amount) -->
                                            <div class="col-md-6" v-if="isAdvancedMode && getPricingModelMeta(price.pricingModel)?.uses_per_unit_amount">
                                                <label class="form-label small fw-medium text-secondary mb-1">
                                                    {{ getPricingModelMeta(price.pricingModel)?.per_unit_label || 'Price per Unit' }}
                                                </label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0 text-secondary py-2">$</span>
                                                    <input type="text" class="form-control border-start-0 ps-0 py-2" v-model="price.perUnitAmount" placeholder="0.00">
                                                </div>
                                                <div class="form-text x-small mt-1">
                                                    {{ getPricingModelMeta(price.pricingModel)?.per_unit_help }}
                                                </div>
                                            </div>

                                            <!-- Billing Cycle (Advanced Only) -->
                                            <div class="col-md-6" v-if="isAdvancedMode">
                                                <label class="form-label small fw-medium text-secondary mb-1">Billing Cycle</label>
                                                <select class="form-select py-2" v-model="price.billing">
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_DAILY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_DAILY) || 'Daily' }}</option>
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_WEEKLY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_WEEKLY) || 'Weekly' }}</option>
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_MONTHLY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_MONTHLY) || 'Monthly' }}</option>
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_QUARTERLY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_QUARTERLY) || 'Quarterly' }}</option>
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_SEMI_ANNUALLY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_SEMI_ANNUALLY) || 'Semi-Annually' }}</option>
                                                    <option :value="BILLING_CYCLES.BILLING_CYCLE_YEARLY">{{ getConstantLabel('BILLING_CYCLES', BILLING_CYCLES.BILLING_CYCLE_YEARLY) || 'Yearly' }}</option>
                                                </select>
                                            </div>

                                            <!-- Feature Matrix available in main view instead -->

                                            <!-- Additional Options Toggle (Advanced Only) -->
                                            <div class="col-12" v-if="isAdvancedMode">
                                                <a href="#" class="small text-secondary text-decoration-none d-inline-flex align-items-center gap-1 mt-1"
                                                   @click.prevent="price.showMore = !price.showMore">
                                                    <span class="material-icons" style="font-size: 16px;">{{ price.showMore ? 'expand_less' : 'expand_more' }}</span>
                                                    {{ price.showMore ? 'Hide' : 'Show' }} Additional Options
                                                </a>

                                                <div v-if="price.showMore" class="row g-4 pt-3 mt-0 border-top">
                                                    <!-- Setup Fee -->
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-medium text-secondary mb-1">Setup Fee</label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-white border-end-0 text-secondary py-2">$</span>
                                                            <input type="text" class="form-control border-start-0 ps-0 py-2" v-model="price.setupFee" placeholder="0.00">
                                                        </div>
                                                    </div>

                                                    <!-- Limit Billing Cycles -->
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-medium text-secondary mb-1">Limit Billing Cycles</label>
                                                        <div class="form-check form-switch mb-0 py-2">
                                                            <input class="form-check-input" type="checkbox" 
                                                                :checked="price.billingCycleCount !== '' && price.billingCycleCount !== null" 
                                                                @change="price.billingCycleCount = $event.target.checked ? 1 : ''" 
                                                                style="width: 2.5em; height: 1.25em;">
                                                            <label class="form-check-label small fw-medium text-secondary ms-2 pt-1">
                                                                {{ price.billingCycleCount !== '' && price.billingCycleCount !== null ? 'Fixed number of renewals' : 'Renews forever (unlimited)' }}
                                                            </label>
                                                        </div>
                                                        <div v-if="price.billingCycleCount !== '' && price.billingCycleCount !== null" class="input-group mt-3">
                                                            <input type="number" class="form-control py-2" v-model="price.billingCycleCount" 
                                                                placeholder="e.g. 12" min="1">
                                                            <span class="input-group-text bg-white text-secondary py-2 small">cycles</span>
                                                        </div>
                                                    </div>

                                                    <!-- Trial -->
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-medium text-secondary mb-1">Free Trial</label>
                                                        <div class="form-check form-switch mb-0 py-2">
                                                            <input class="form-check-input" type="checkbox" v-model="price.trial" style="width: 2.5em; height: 1.25em;">
                                                            <label class="form-check-label small fw-medium text-secondary ms-2 pt-1">Enable Trial Period</label>
                                                        </div>
                                                        <div v-if="price.trial" class="input-group mt-3">
                                                            <input type="number" class="form-control py-2" v-model="price.trialDays" placeholder="14">
                                                            <select class="form-select py-2" v-model="price.trialUnit" style="max-width: 140px;">
                                                                <option :value="TRIAL_UNITS.TRIAL_DURATION_DAYS">{{ getConstantLabel('TRIAL_UNITS', TRIAL_UNITS.TRIAL_DURATION_DAYS) }}</option>
                                                                <option :value="TRIAL_UNITS.TRIAL_DURATION_WEEKS">{{ getConstantLabel('TRIAL_UNITS', TRIAL_UNITS.TRIAL_DURATION_WEEKS) }}</option>
                                                                <option :value="TRIAL_UNITS.TRIAL_DURATION_MONTHS">{{ getConstantLabel('TRIAL_UNITS', TRIAL_UNITS.TRIAL_DURATION_MONTHS) }}</option>
                                                                <option :value="TRIAL_UNITS.TRIAL_DURATION_YEARS">{{ getConstantLabel('TRIAL_UNITS', TRIAL_UNITS.TRIAL_DURATION_YEARS) }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- TAB 2: FEATURES / ENTITLEMENTS -->
                        <div v-if="activeTab === 'features'" class="d-flex flex-column gap-3">
                            <div>
                                <p class="small text-secondary mb-3">
                                    Define what this plan includes. Each row has a machine-readable key for feature gating in code, a display label shown on the pricing page, and a value (numeric limit, boolean flag, or blank for unlimited).
                                </p>

                                <div class="table-responsive border rounded-3 overflow-hidden">
                                    <table class="table table-sm mb-0 align-middle">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="ps-3 py-2 text-secondary small fw-semibold" style="width:22%">Key</th>
                                                <th class="py-2 text-secondary small fw-semibold" style="width:30%">Label (pricing page)</th>
                                                <th class="py-2 text-secondary small fw-semibold" style="width:22%">Value</th>
                                                <th class="py-2 text-center text-secondary small fw-semibold" style="width:14%">Show on page</th>
                                                <th style="width:12%"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(ent, i) in localPlan.entitlements" :key="i">
                                                <td class="ps-3 pe-2 py-2">
                                                    <input class="form-control form-control-sm font-monospace"
                                                           v-model="ent.key"
                                                           placeholder="max_users">
                                                </td>
                                                <td class="pe-2 py-2">
                                                    <input class="form-control form-control-sm"
                                                           v-model="ent.label"
                                                           placeholder="Up to 5 users">
                                                </td>
                                                <td class="pe-2 py-2">
                                                    <input class="form-control form-control-sm"
                                                           v-model="ent.value"
                                                           placeholder="5  (blank = unlimited)">
                                                </td>
                                                <td class="py-2 text-center">
                                                    <input type="checkbox" class="form-check-input" v-model="ent.is_visible"
                                                           style="width:1.1rem;height:1.1rem;">
                                                </td>
                                                <td class="py-2 text-end pe-3">
                                                    <button class="btn btn-sm btn-light text-secondary hover-text-danger p-1"
                                                            @click="removeEntitlement(i)" title="Remove">
                                                        <span class="material-icons" style="font-size:16px;">close</span>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!localPlan.entitlements?.length">
                                                <td colspan="5" class="text-center py-3 text-secondary small">
                                                    No features defined. Click "Add Feature" to add one.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <button class="btn btn-link text-primary p-0 small text-decoration-none d-inline-flex align-items-center gap-1 mt-3"
                                        @click="addEntitlement">
                                    <span class="material-icons fs-6">add_circle_outline</span> Add Feature
                                </button>

                                <p class="form-text x-small text-secondary mt-2 mb-0">
                                    <strong>Value conventions:</strong>
                                    blank = unlimited &nbsp;·&nbsp;
                                    <code>true</code> / <code>false</code> = boolean flag &nbsp;·&nbsp;
                                    number = numeric cap (e.g. <code>5</code>).
                                </p>
                            </div>
                        </div>

                        <!-- TAB 3: SETTINGS -->
                        <div v-if="activeTab === 'settings'">
                            <div class="d-flex flex-column gap-4">
                                
                                <!-- License Management -->
                                <div>
                                    <h6 class="text-xs fw-bold text-secondary text-uppercase mb-3 px-1">License Management</h6>
                                    
                                    <div class="card rounded-3 border-0 shadow-sm p-4">
                                        <div class="form-check form-switch mb-4">
                                            <input class="form-check-input" type="checkbox" id="issueLicense" v-model="localPlan.issueLicense" style="width: 2.5em; height: 1.25em;">
                                            <label class="form-check-label fw-medium ms-2 pt-1" for="issueLicense">Issue License Key?</label>
                                        </div>

                                        <div v-if="localPlan.issueLicense" class="animate__animated animate__fadeIn border-top pt-4">
                                            
                                            <!-- CASE 1: SUBSCRIPTION / ADVANCED -->
                                            <div v-if="isAdvancedMode" class="alert alert-info border-0 d-flex gap-3 align-items-start small text-primary-emphasis bg-info-subtle mb-0">
                                                <span class="material-icons mt-1 fs-5">info</span>
                                                <div>
                                                    <strong>Subscription License</strong><br>
                                                    The license stays valid only as long as the subscription is active. You can offer a trial, but the license will still expire when the subscription ends.
                                                </div>
                                            </div>

                                            <!-- CASE 2: SIMPLE / ONE-TIME -->
                                            <div v-else class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-medium text-secondary mb-1">License Validity</label>
                                                    <select class="form-select py-2" v-model="localPlan.licenseValidity">
                                                        <option :value="LICENSE_VALIDITY.LICENSE_VALIDITY_NO_EXPIRY">No Expiry (Lifetime)</option>
                                                        <option :value="LICENSE_VALIDITY.LICENSE_VALIDITY_CUSTOM">Custom Duration</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6" v-if="localPlan.licenseValidity == LICENSE_VALIDITY.LICENSE_VALIDITY_CUSTOM">
                                                    <label class="form-label small fw-medium text-secondary mb-1">Duration</label>
                                                    <div class="input-group">
                                                        <input type="number" class="form-control py-2" v-model="localPlan.licenseDuration" placeholder="1">
                                                        <select class="form-select py-2" v-model="localPlan.licenseDurationUnit" style="max-width: 120px;">
                                                            <option :value="DURATION_UNITS.LICENSE_VALIDITY_DAYS">{{ getConstantLabel('DURATION_UNITS', DURATION_UNITS.LICENSE_VALIDITY_DAYS) }}</option>
                                                            <option :value="DURATION_UNITS.LICENSE_VALIDITY_WEEKS">{{ getConstantLabel('DURATION_UNITS', DURATION_UNITS.LICENSE_VALIDITY_WEEKS) }}</option>
                                                            <option :value="DURATION_UNITS.LICENSE_VALIDITY_MONTHS">{{ getConstantLabel('DURATION_UNITS', DURATION_UNITS.LICENSE_VALIDITY_MONTHS) }}</option>
                                                            <option :value="DURATION_UNITS.LICENSE_VALIDITY_YEARS">{{ getConstantLabel('DURATION_UNITS', DURATION_UNITS.LICENSE_VALIDITY_YEARS) }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Common License Settings (Optional, e.g. Activation Limit) -->
                                            <div class="mt-4 pt-4 border-top">
                                                <label class="form-label small fw-medium text-secondary mb-1">Activation Limit</label>
                                                <input type="number" class="form-control py-2" v-model="localPlan.activationLimit" placeholder="Unlimited (Leave empty)">
                                                <div class="form-text x-small mt-1">Max number of sites/devices allowed (leave empty for unlimited).</div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Daily Download Limit -->
                                <div>
                                    <h6 class="text-xs fw-bold text-secondary text-uppercase mb-3 px-1">Download Limit</h6>
                                    <div class="card rounded-3 border-0 shadow-sm p-4">
                                        <label class="form-label small fw-medium text-secondary mb-1">Daily Download Limit</label>
                                        <input
                                            type="number"
                                            class="form-control py-2"
                                            v-model.number="localPlan.dailyDownloadLimit"
                                            placeholder="Unlimited (leave empty)"
                                            min="1"
                                        >
                                        <div class="form-text x-small mt-1">
                                            Max files a subscriber can download per day. Resets at midnight (server timezone). Leave empty for unlimited.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- MODULE TABS — content loaded via AJAX from each module's contentUrl -->
                        <template v-for="tab in planTabs" :key="tab.key">
                            <div v-if="activeTab === tab.key" @submit.prevent="handleModuleTabSubmit($event, tab)">
                                <!-- Unsaved plan: no DB id yet, nothing to load -->
                                <div v-if="isNewPlan" class="text-center py-5 text-secondary">
                                    <span class="material-icons d-block mb-2 opacity-50 fs-3">save</span>
                                    <p class="small mb-0">Save this plan first to configure <strong>{{ tab.label }}</strong>.</p>
                                </div>
                                <!-- Loading spinner -->
                                <div v-else-if="planTabLoading[tab.key]" class="text-center py-5">
                                    <div class="spinner-border spinner-border-sm text-primary" role="status">
                                        <span class="visually-hidden">Loading…</span>
                                    </div>
                                </div>
                                <!-- Server-rendered HTML fragment from the module -->
                                <div v-else v-html="planTabContents[tab.key] ?? ''"></div>
                            </div>
                        </template>

                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0 pb-4 px-4 bg-light bg-opacity-10">
                    <button type="button" class="btn btn-light text-secondary" @click="showModal = false">Cancel</button>
                    <button type="button" class="btn btn-primary" @click="savePlan">Save Plan</button>
                </div>
            </div>
        </div>
    </div>
</template>
