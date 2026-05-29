<script setup>
import {onMounted, reactive, ref, watch} from 'vue'

// Import Components
import PricingVariants from '../PricingVariants.vue'
import ProductVersioning from '../ProductVersioning.vue'
import ProductFiles from '../ProductFiles.vue'
import ProductAddons from '../ProductAddons.vue'
import SupportPolicySettings from '../SupportPolicySettings.vue'
import CheckoutFields from '../CheckoutFields.vue'
import {BILLING_CYCLES, BILLING_TYPES, LICENSE_VALIDITY, SUPPORT_DURATION_UNITS} from '../../../constants.js'

// --- Props ---
const props = defineProps(['productType', 'initialData', 'initialCheckoutFields']) 

// --- Component State ---
const activeTab = ref('plans') 
const pricingMode = ref('simple') // Default: Simple Pricing


// Feature Toggles (User Preference)
const features = reactive({
    versioning: false, // Default: Simple File Upload
    support: false,    // Default: No Support Policy
    bundle: false      // Default: Not a bundle
})

const bundleItems = ref([])
const availableProducts = window.ChargePandaConfig?.available_products || []

// Static Tabs (Always Visible)
const tabs = [
    { id: 'plans', label: 'Pricing Plans', icon: 'payments' },
    { id: 'files', label: 'Files & Deliverables', icon: 'folder_zip' },
    { id: 'addons', label: 'Addons', icon: 'extension' },
    { id: 'license', label: 'Support Policy', icon: 'verified_user' },
    { id: 'checkout_fields', label: 'Checkout Fields', icon: 'dynamic_form' },
]

// Checkout Fields
const checkoutFieldsRef = ref(null)

// 1. Single Plan (One-Time)
const plans = ref([
    { 
        id: crypto.randomUUID(), 
        name: 'Standard License', 
        price: '29.00', 
        setupFee: '0.00',
        billing: BILLING_CYCLES.ONE_TIME, 
        trial: false,
        prices: [],
        planAddons: [],
        issueLicense: false, // Default: False
        licenseValidity: LICENSE_VALIDITY.LICENSE_VALIDITY_NO_EXPIRY
    }
])

// 2. Releases (Versioning Mode)
const releases = ref([])

// 3. Simple Files (Non-Versioning Mode)
const simpleFiles = ref([])

// 3. Addons
const addons = ref([])

// 4. Support Policy
const supportPolicy = reactive({
    enabled: true, 
    support_duration: 12, 
    support_duration_unit: SUPPORT_DURATION_UNITS.SUPPORT_DURATION_MONTHS,
    support_description: '',
    discount_type: 1,
    discount_value: ''
})

// --- Logic Handlers ---

const handleTabChange = (tabId) => {
    activeTab.value = tabId
}

// Release Handlers
const handleAddRelease = (release) => {
    const newRelease = { ...release, id: release.id || crypto.randomUUID() }
    releases.value.unshift(newRelease) 
}

const handleUpdateRelease = ({ index, release }) => {
    releases.value[index] = release
}

const handleRemoveRelease = (index) => {
    releases.value.splice(index, 1)
}

// Simple File Handlers
const handleAddSimpleFile = (file) => {
    simpleFiles.value.push(file)
}

const handleUpdateSimpleFile = ({ index, file }) => {
    simpleFiles.value[index] = file
}

const handleRemoveSimpleFile = (index) => {
    simpleFiles.value.splice(index, 1)
}

// Addon Handlers
const handleAddon = (newAddon) => {
    addons.value.push(newAddon)
}

const handleUpdateAddon = ({ index, addon }) => {
    addons.value[index] = addon
}

const handleRemoveAddon = (index) => {
    addons.value.splice(index, 1)
}

// Plan Handlers
const updatePlan = ({ index, plan }) => {
    if (plans.value[index]) {
        plans.value[index] = { ...plan }
    }
}

const addPlan = (newPlan) => {
    if (newPlan) {
        plans.value.push(newPlan)
    } else {
        // Fallback or "Simple Add" without modal (not used currently)
        plans.value.push({ 
            id: crypto.randomUUID(), 
            name: 'New License Type', 
            price: '', 
            billing: BILLING_CYCLES.ONE_TIME, 
            prices: [],
            features: [],
            planAddons: []
        })
    }
}

const removePlan = (index) => {
    if (plans.value.length > 1) {
        plans.value.splice(index, 1)
    } else {
        alert('You must have at least one pricing option.')
    }
}

// Trim to single plan (Variable → Simple switch)
const trimPlans = () => {
    if (plans.value.length > 1) {
        plans.value.splice(1) // Keep only the first plan
    }
}

// --- Data Exporter ---
const getPayload = () => {
    // 1. Transform Plans
    const transformedPlans = plans.value.map(plan => {
        let pricingTiers = []

        if (pricingMode.value === 'variable' && plan.prices && plan.prices.length > 0) {
            // Variable Pricing Mode
            pricingTiers = plan.prices.map((tier, index) => {
                const isOneTime = tier.billing === BILLING_CYCLES.ONE_TIME;
                return {
                    tier_name: tier.billing === BILLING_CYCLES.ONE_TIME ? 'One-Time' : (tier.billing === BILLING_CYCLES.BILLING_CYCLE_MONTHLY ? 'Monthly' : (tier.billing === BILLING_CYCLES.BILLING_CYCLE_YEARLY ? 'Yearly' : 'Custom')),
                    price: tier.price,
                    setup_fee: tier.setupFee,
                    billing_type: isOneTime ? BILLING_TYPES.BILLING_ONETIME : BILLING_TYPES.BILLING_SUBSCRIPTION,
                    billing_cycle: isOneTime ? null : tier.billing, 
                    billing_cycle_count: 1, 
                    trial_available: false,
                    is_default: index === 0
                }
            })
        } else {
            // Simple Pricing Mode (Single Tier)
            pricingTiers = [{
                tier_name: null,
                price: plan.price,
                setup_fee: plan.setupFee || '0.00',
                billing_type: BILLING_TYPES.BILLING_ONETIME,
                billing_cycle: null,
                billing_cycle_count: null,
                trial_available: null,
                is_default: true
            }]
        }

        // Determine Plan Name based on Mode
        // Simple: Name is null (redundant)
        // Variable: Name is required/used (e.g. "Commercial License")
        const planName = pricingMode.value === 'simple' ? null : (plan.name || 'Standard License')

        return {
            id: plan.id || null,
            name: planName,
            description: plan.description || null,
            billing_type: BILLING_TYPES.BILLING_ONETIME,
            features: plan.features || [],
            entitlements: plan.entitlements || [],
            is_licensable: plan.issueLicense, 
            license_validity: plan.issueLicense ? (plan.licenseValidity || LICENSE_VALIDITY.LICENSE_VALIDITY_NO_EXPIRY) : null, 
            license_duration: (plan.issueLicense && plan.licenseValidity === LICENSE_VALIDITY.LICENSE_VALIDITY_CUSTOM) ? plan.licenseDuration : null,
            license_duration_unit: (plan.issueLicense && plan.licenseValidity === LICENSE_VALIDITY.LICENSE_VALIDITY_CUSTOM) ? plan.licenseDurationUnit : null, 
            daily_download_limit: plan.dailyDownloadLimit > 0 ? plan.dailyDownloadLimit : null,
            bundle_product_ids: features.bundle
                ? bundleItems.value.filter(bi => bi.plan_ids.includes(plan.id)).map(bi => bi.product_id)
                : [],
            is_default: plan.id === plans.value[0].id,
            pricing_tiers: pricingTiers
        }
    })

    // 2. Transform Addons
    const transformedAddons = addons.value.map(globalAddon => {
        // Map plan_ids to indexes
        const planIndexes = (globalAddon.plan_ids || []).map(pid => {
            return plans.value.findIndex(p => p.id === pid)
        }).filter(i => i > -1)

        return {
            id: globalAddon.id || null,
            name: globalAddon.name,
            description: globalAddon.description,
            billing_type: globalAddon.billing === BILLING_CYCLES.ONE_TIME ? BILLING_TYPES.BILLING_ONETIME : BILLING_TYPES.BILLING_SUBSCRIPTION,
            price: globalAddon.price,
            billing_cycle: globalAddon.billing === BILLING_CYCLES.ONE_TIME ? null : globalAddon.billing,
            product_level: false,
            plan_indexes: planIndexes,
            pricing: []
        }
    })

    // 3. Transform Files or Releases
    let transformedFiles = []
    
    if (features.versioning) {
        // Versioning Mode
        transformedFiles = releases.value.map(release => ({
            version: release.version, 
            changelog: release.changelog,
            is_global: release.is_global !== false,
            released_at: release.date, // Send date to backend
            product_files: release.files.map(f => ({ name: f.name, media_id: f.media_id })), 
            // Map plan_ids to plan indexes
            plan_indexes: (release.plan_ids || []).map(pid => {
                return plans.value.findIndex(p => p.id === pid)
            }).filter(i => i > -1)
        }))
    } else {
        const fileGroups = {}
        
        simpleFiles.value.forEach(file => {
            const signature = (file.plan_ids || []).sort().join(',')
            if (!fileGroups[signature]) fileGroups[signature] = []
            fileGroups[signature].push(file)
        })
        
        Object.keys(fileGroups).forEach(sig => {
            const groupFiles = fileGroups[sig]
            
            const planIds = sig ? sig.split(',') : []
            const planIndexes = planIds.map(pid => plans.value.findIndex(p => p.id == pid)).filter(i => i > -1)
            
            if (groupFiles.length > 0) {
                transformedFiles.push({
                    version: null, 
                    changelog: null,
                    is_global: !sig, 
                    product_files: groupFiles.map(f => ({ name: f.name, media_id: f.media_id })),
                    plan_indexes: planIndexes
                })
            }
        })
    }

    return {
        features: {
            versioning: features.versioning,
            bundle: features.bundle
        },
        plans: transformedPlans,
        addons: transformedAddons,
        files: features.bundle ? [] : transformedFiles,
        support_policy: {
            enabled: features.support,
            support_duration: supportPolicy.support_duration,
            support_duration_unit: supportPolicy.support_duration_unit,
            discount_type: supportPolicy.discount_type,
            discount_value: supportPolicy.discount_value,
            support_description: supportPolicy.support_description
        }
    }
}

const getCheckoutFields = () => checkoutFieldsRef.value?.getPayload() ?? []

defineExpose({ getPayload, getCheckoutFields, populateFromData, loadDummyData })

onMounted(() => {
    // Ensure at least one plan exists for simple mode
    if (plans.value.length === 0) {
        plans.value.push({ 
            id: crypto.randomUUID(), 
            name: 'Standard License', 
            description: '',
            price: '', 
            billing: BILLING_CYCLES.ONE_TIME,
            prices: [],
            features: [],
            planAddons: []
        })
    }
})

// --- Hydration (Edit Mode) ---
const populateFromData = (data) => {
    console.log('💧 Hydrating OneTimeMode:', data)

    // 1. Features
    // Determine versioning based on files data? Or backend flag
    // Backend doesn't explicitly flag versioning on product table usually
    // We can infer from files structure or if 'version' column is set on product_files
    // Let's check `data.features` if we saved it!
    if (data.features) {
        if (data.features.versioning !== undefined) features.versioning = data.features.versioning
        if (data.features.support !== undefined) features.support = data.features.support
        if (data.features.bundle !== undefined) features.bundle = data.features.bundle
    } else {
        // Fallback inference
        features.support = !!data.support_policy
    }

    // 2. Plans & Pricing
    if (data.plans && data.plans.length > 0) {
        plans.value = data.plans.map(p => {
            // Determine Plan Mode mapping
            // In One-Time Mode, we usually have 1 plan with multiple prices (Variable) OR 1 plan with 1 price (Simple)
            // But strict One-Time Mode implies NO recurring billing.
            
            // Map Pricing Tiers to 'prices' array
            const mappedPrices = p.pricing_tiers.map(t => ({
                id: t.id,
                price: t.price,
                setupFee: t.setup_fee,
                billing: t.billing_cycle || BILLING_CYCLES.ONE_TIME // Should be ONE_TIME for this mode usually
            }))

            return {
                id: p.id,
                name: p.name,
                description: p.description || '',
                price: p.pricing_tiers[0]?.price || '', // Base price for display
                setupFee: p.pricing_tiers[0]?.setup_fee || '0.00',
                billing: BILLING_CYCLES.ONE_TIME,
                trial: false,
                prices: mappedPrices,
                planAddons: [], // TODO: Hydrate local plan addons if we support them
                issueLicense: p.is_licensable,
                licenseValidity: p.license_validity || LICENSE_VALIDITY.LICENSE_VALIDITY_NO_EXPIRY,
                licenseDuration: p.license_duration,
                licenseDurationUnit: p.license_duration_unit,
                features: p.features || [],
                entitlements: p.entitlements || [],
                dailyDownloadLimit: p.daily_download_limit || null
            }
        })
        
        // Infer Pricing Mode
        // Variable if: multiple plans exist OR any single plan has multiple pricing tiers
        if (plans.value.length > 1 || plans.value.some(p => p.prices.length > 1)) {
            pricingMode.value = 'variable'
        } else {
            pricingMode.value = 'simple'
        }

        // Reconstruct bundleItems if bundle mode is on
        if (features.bundle) {
            const bundleMap = {}
            data.plans.forEach(p => {
                (p.bundle_product_ids || []).forEach(productId => {
                    if (!bundleMap[productId]) {
                        const found = availableProducts.find(ap => ap.id === productId)
                        bundleMap[productId] = {
                            product_id: productId,
                            product_name: found?.name || `Product #${productId}`,
                            plan_ids: []
                        }
                    }
                    bundleMap[productId].plan_ids.push(p.id)
                })
            })
            bundleItems.value = Object.values(bundleMap)
        }
    }

    // 3. Addons
    if (data.addons) {
        addons.value = data.addons.map(a => ({
            id: a.id,
            name: a.name,
            description: a.description,
            price: a.price,
            billing: BILLING_CYCLES.ONE_TIME, // Assumption for OneTimeMode
            plan_ids: a.plan_ids || []
        }))
    }

    // 4. Files
    if (data.files) {
        // Files structure from backend: [{id, version, changelog, is_global, product_files:[{name, media_id}], plan_ids}]
        
        if (features.versioning) {
            releases.value = data.files.map(f => ({
                id: f.id,
                version: f.version,
                changelog: f.changelog,
                is_global: f.is_global,
                date: f.released_at, // Use proper DB date
                files: f.product_files.map(pf => ({ name: pf.name, media_id: pf.id, size: pf.size })),
                plan_ids: f.plan_ids
            }))
        } else {
            // Flatten files for Simple Mode
            simpleFiles.value = []
            data.files.forEach(f => {
                f.product_files.forEach(pf => {
                    simpleFiles.value.push({
                         id: crypto.randomUUID(), // local UI tracking key
                         name: pf.name,
                         media_id: pf.id,
                         size: pf.size,
                         plan_ids: f.plan_ids
                    })
                })
            })
        }
    }

    // 5. Support Policy
    if (data.support_policy) {
        Object.assign(supportPolicy, data.support_policy)
        if (!supportPolicy.discount_type) {
            supportPolicy.discount_type = 1
        }
        features.support = data.support_policy.enabled
    }
}

// Watch initialData
watch(() => props.initialData, (newData) => {
    if (newData) {
        populateFromData(newData)
    }
}, { immediate: true })

function loadDummyData() {
    activeTab.value = 'plans'
    plans.value = [{ 
        id: crypto.randomUUID(), name: 'Standard License', price: '49.00', setupFee: '0.00', billing: BILLING_CYCLES.ONE_TIME, trial: false,
        prices: [{ id: 'p1', price: '49.00', billing: BILLING_CYCLES.ONE_TIME }], planAddons: []
    }]
    
    // Default to "Software Mode" for demo
    features.versioning = true
    features.support = true

    releases.value = [{ 
        id: 'r1', version: 'v1.0', changeLog: 'Initial release', 
        files: [{name: 'script.zip', size: '2MB'}], is_global: true 
    }]
}
</script>

<template>
    <div>
        <!-- Tab Navigation -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-2">
                <ul class="nav nav-pills nav-fill gap-2">
                    <li class="nav-item" v-for="tab in tabs" :key="tab.id">
                        <button 
                            class="nav-link"
                            :class="{ active: activeTab === tab.id }"
                            @click="handleTabChange(tab.id)"
                        >
                            <span class="material-icons fs-6">{{ tab.icon }}</span>
                            {{ tab.label }}
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column gap-4">
            
            <!-- TAB 1: PLANS -->
            <div v-if="activeTab === 'plans'" class="animate__animated animate__fadeIn">
                


                <PricingVariants 
                    :plans="plans" 
                    :files="features.versioning ? releases : simpleFiles" 
                    :addons="addons"
                    productType="simple"
                    v-model:pricingMode="pricingMode" 
                    @add-plan="addPlan" 
                    @update-plan="updatePlan"
                    @remove-plan="removePlan"
                    @trim-plans="trimPlans" 
                />
            </div>

            <!-- TAB 2: FILES & DELIVERABLES -->
            <div v-if="activeTab === 'files'" class="animate__animated animate__fadeIn">

                <!-- Toggles row -->
                <div class="d-flex align-items-center justify-content-between mb-3 px-1 gap-3 flex-wrap">
                    <div>
                        <h6 class="mb-0 fw-semibold">Deliverables</h6>
                        <p class="small text-secondary mb-0">Manage files for your customers.</p>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <div class="form-check form-switch mb-0" :style="{ opacity: features.versioning ? 0.45 : 1 }">
                            <input class="form-check-input" type="checkbox" id="featBundle" v-model="features.bundle" :disabled="features.versioning">
                            <label class="form-check-label small" for="featBundle">Bundle Mode</label>
                        </div>
                        <div class="form-check form-switch mb-0" :style="{ opacity: features.bundle ? 0.45 : 1 }">
                            <input class="form-check-input" type="checkbox" id="featVersioning" v-model="features.versioning" :disabled="features.bundle">
                            <label class="form-check-label small" for="featVersioning">Enable Release Management (Versioning)</label>
                        </div>
                    </div>
                </div>

                <!-- Bundle Mode -->
                <div v-if="features.bundle" class="animate__animated animate__fadeIn">
                    <ProductFiles
                        :bundleMode="true"
                        :bundleItems="bundleItems"
                        :availableProducts="availableProducts"
                        :plans="plans"
                        :pricingMode="pricingMode"
                        @update-bundle-items="bundleItems = $event"
                    />
                </div>

                <!-- Versioning Mode -->
                <div v-else-if="features.versioning" class="animate__animated animate__fadeIn">
                    <ProductVersioning
                        :releases="releases"
                        :plans="plans"
                        :pricingMode="pricingMode"
                        @add-release="handleAddRelease"
                        @update-release="handleUpdateRelease"
                        @remove-release="handleRemoveRelease"
                    />
                </div>

                <!-- Simple Files Mode -->
                <div v-else class="animate__animated animate__fadeIn">
                    <ProductFiles
                        :files="simpleFiles"
                        :plans="plans"
                        :pricingMode="pricingMode"
                        @add-file="handleAddSimpleFile"
                        @update-file="handleUpdateSimpleFile"
                        @remove-file="handleRemoveSimpleFile"
                    />
                </div>
            </div>

            <div v-if="activeTab === 'addons'" class="animate__animated animate__fadeIn">
                <ProductAddons 
                    :addons="addons" 
                    :plans="plans"
                    :pricingMode="pricingMode"
                    lockBillingCycle="one-time"
                    @add-addon="handleAddon"
                    @update-addon="handleUpdateAddon"
                    @remove-addon="handleRemoveAddon"
                />
            </div>

            <!-- TAB 5: CHECKOUT FIELDS -->
            <div v-if="activeTab === 'checkout_fields'" class="animate__animated animate__fadeIn">
                <CheckoutFields ref="checkoutFieldsRef" :initial-fields="props.initialCheckoutFields || []" />
            </div>

            <!-- TAB 4: SUPPORT POLICY (Visible but Toggleable) -->
            <div v-if="activeTab === 'license'" class="animate__animated animate__fadeIn">
                
                <!-- Toggle: Support Policy -->
                <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                    <div>
                        <h6 class="mb-0 fw-semibold">Support Policy</h6>
                        <p class="small text-secondary mb-0">Define how long you provide updates & support.</p>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" id="featSupport" v-model="features.support">
                        <label class="form-check-label small" for="featSupport">Enable Policy</label>
                    </div>
                </div>

                <div v-if="features.support">
                    <SupportPolicySettings :policy="supportPolicy" product-type="simple" />
                </div>
                
                <div v-else class="alert alert-light text-center border-0 py-5">
                    <span class="material-icons fs-1 text-secondary opacity-25 mb-3">verified_user</span>
                    <h6 class="text-secondary">No Support Policy Configured</h6>
                    <p class="small text-secondary mb-0 w-75 mx-auto">Customers will purchase the item "as-is" without guaranteed updates or support window.</p>
                </div>
            </div>
        </div>
    </div>
</template>
