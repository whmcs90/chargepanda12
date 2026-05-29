<script setup>
import {computed, ref, watch} from 'vue'

// Sub-components
import PricingPlanBuilder from './PricingPlanBuilder.vue'
import PricingSimpleInput from './PricingSimpleInput.vue'

const props = defineProps({
    plans: {
        type: Array,
        required: true
    },
    files: {
        type: Array,
        default: () => []
    },
    addons: {
        type: Array,
        default: () => []
    },
    productType: {
        type: String,
        required: true
    },
    // Add v-model support for pricingMode
    pricingMode: {
        type: String,
        default: 'simple'
    }
})

const emit = defineEmits(['add-plan', 'update-plan', 'remove-plan', 'update:pricingMode', 'trim-plans']) 

const isSimpleGlobal = computed(() => props.productType === 'simple')
const isAdvancedGlobal = computed(() => props.productType === 'advanced')

// Since we want two-way binding with parent for persistence:
const currentPricingMode = computed({
    get: () => props.pricingMode,
    set: (val) => emit('update:pricingMode', val)
})

watch(() => props.productType, (newType) => {
    if (newType === 'advanced') {
        currentPricingMode.value = 'variable' // Force variable for advanced
    }
}, { immediate: true })

// --- Confirmation Modal for Variable → Simple ---
const showTrimConfirm = ref(false)
const extraPlanCount = computed(() => Math.max(0, props.plans.length - 1))

const switchToSimple = () => {
    if (props.plans.length > 1) {
        showTrimConfirm.value = true
    } else {
        currentPricingMode.value = 'simple'
    }
}

const confirmTrim = () => {
    emit('trim-plans') // Parent will keep only the first plan
    currentPricingMode.value = 'simple'
    showTrimConfirm.value = false
}

const cancelTrim = () => {
    showTrimConfirm.value = false
}

// --- Proxy Methods ---

const handleAddPlan = (newPlan) => {
    emit('add-plan', newPlan) 
}

const handleUpdatePlan = ({ index, plan }) => {
    props.plans[index] = plan
    emit('update-plan', { index, plan })
}

const handleRemovePlan = (index) => emit('remove-plan', index)

const updateSimplePrice = (val) => {
    if (props.plans[0]) {
        props.plans[0].price = val
    }
}

const updateSimpleFeatures = (val) => {
    if (!props.plans[0]) return
    props.plans[0].features = val
    // Keep entitlements in sync so the backend always gets structured data.
    // Preserve any existing entitlement row that matches by label; create display-only
    // rows for new text items (key auto-derived from label, value null = unlimited/included).
    const existing = props.plans[0].entitlements || []
    props.plans[0].entitlements = val.map(label => {
        const found = existing.find(e => e.label === label)
        if (found) return found
        return {
            id: null,
            key: label.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '').substring(0, 100),
            value: null,
            label,
            is_visible: true,
        }
    })
}

</script>

<template>
    <!-- ADVANCED MODE: Render Builder Directly (No Wrapper Card) -->
    <PricingPlanBuilder 
        v-if="isAdvancedGlobal"
        :plans="plans"
        :files="files"
        :addons="addons"
        :isAdvancedMode="true"
        @add-plan="handleAddPlan"
        @update-plan="handleUpdatePlan"
        @remove-plan="handleRemovePlan"
    />

    <!-- SIMPLE MODE: Configuration Card Wrapper -->
    <div v-else class="card rounded-xl border-0 p-4">
        <!-- Header & Toggle -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-2">
                <h2 class="h5 fw-semibold mb-0">Configuration</h2>
                <span class="material-icons text-secondary-subtle">tune</span>
            </div>
        </div>

        <!-- SIMPLE GLOBAL TYPE: Local Toggle logic -->
        <div class="mb-4">
            <label class="form-label fw-medium text-secondary small mb-3">Pricing Mode</label>
            <div class="btn-group-toggle-custom d-flex w-100 bg-light rounded p-1">
                <button class="btn flex-fill d-flex align-items-center justify-content-center gap-2 border-0 rounded"
                    :class="currentPricingMode === 'simple' ? 'bg-white shadow-sm text-primary fw-medium' : 'text-secondary'"
                    @click="switchToSimple">
                    <span class="material-icons fs-6" v-if="currentPricingMode === 'simple'">check_circle</span>
                    Simple
                </button>
                <button class="btn flex-fill border-0 rounded"
                    :class="currentPricingMode === 'variable' ? 'bg-white shadow-sm text-primary fw-medium' : 'text-secondary'"
                    @click="currentPricingMode = 'variable'">
                    Variable
                </button>
            </div>
            <p class="small text-secondary mt-2 mb-0" v-if="currentPricingMode === 'simple'">Simple products have a single price and SKU.</p>
            <p class="small text-secondary mt-2 mb-0" v-else>Variable products allow multiple pricing options (e.g. Standard vs Extended).</p>
        </div>

        <!-- CONTENT: Simple Input -->
        <PricingSimpleInput 
            v-if="currentPricingMode === 'simple'" 
            :price="plans[0]?.price || '0.00'"
            :features="plans[0]?.features || []"
            @update:price="updateSimplePrice"
            @update:features="updateSimpleFeatures"
        />

        <!-- CONTENT: Variable Builder (Embedded) -->
        <PricingPlanBuilder 
            v-else
            :plans="plans"
            :files="files"
            :addons="addons"
            :isAdvancedMode="false"
            :isEmbedded="true"
            @add-plan="handleAddPlan"
            @update-plan="handleUpdatePlan"
            @remove-plan="handleRemovePlan"
        />
    </div>

    <!-- Confirmation Modal: Variable → Simple -->
    <div v-if="showTrimConfirm" class="modal-backdrop bg-dark bg-opacity-50 position-fixed top-0 start-0 w-100 h-100" style="z-index: 1040;"></div>
    <div v-if="showTrimConfirm" class="modal d-block" tabindex="-1" style="z-index: 1050;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content shadow-lg border-0 rounded-xl">
                <div class="modal-body p-4 text-center">
                    <span class="material-icons text-warning mb-3" style="font-size: 48px;">warning</span>
                    <h5 class="fw-semibold mb-2">Switch to Simple Pricing?</h5>
                    <p class="text-secondary small mb-0">
                        You have <strong>{{ extraPlanCount }} extra plan{{ extraPlanCount > 1 ? 's' : '' }}</strong> that will be removed. 
                        Only <strong>{{ plans[0]?.name || 'the first plan' }}</strong> will be kept.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0 d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary p-2" @click="cancelTrim">Cancel</button>
                    <button type="button" class="btn btn-danger d-inline-flex align-items-center p-2" @click="confirmTrim">
                        <span class="material-icons fs-6 me-1">delete_sweep</span>
                        Switch to Simple
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

