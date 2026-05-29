<script setup>
import { computed } from 'vue'

const props = defineProps({
    plans: {
        type: Array,
        required: true
    }
})

/**
 * Collect all unique labels from visible entitlements across all plans,
 * preserving first-seen order.
 */
const distinctLabels = computed(() => {
    const seen = new Set()
    const labels = []
    props.plans.forEach(plan => {
        (plan.entitlements ?? []).forEach(ent => {
            if (ent.is_visible && ent.label && !seen.has(ent.label)) {
                seen.add(ent.label)
                labels.push(ent.label)
            }
        })
    })
    return labels
})

/**
 * Find the entitlement on a plan that matches a given display label.
 */
const entitlementForLabel = (plan, label) => {
    return (plan.entitlements ?? []).find(e => e.label === label && e.is_visible) ?? null
}

/**
 * Render the cell value for a plan + label.
 * NULL value  → unlimited / included  → ✓
 * 'true'      → enabled               → ✓
 * 'false'/'0' → disabled              → —  (hidden, not shown)
 * numeric     → the number
 */
const cellDisplay = (plan, label) => {
    const ent = entitlementForLabel(plan, label)
    if (!ent) return null
    if (ent.value === null || ent.value === '') return { type: 'check' }
    if (ent.value === 'true' || ent.value === '1') return { type: 'check' }
    if (ent.value === 'false' || ent.value === '0') return { type: 'none' }
    return { type: 'value', text: ent.value }
}
</script>

<template>
    <div v-if="distinctLabels.length > 0" class="card border rounded-lg overflow-hidden mt-4 animate__animated animate__fadeIn">
        <div class="card-header bg-white py-3 border-bottom">
            <h6 class="mb-0 fw-semibold">Feature Comparison</h6>
            <p class="small text-secondary mb-0">Visible entitlements across all plans (set per-plan in the Features tab).</p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-secondary text-uppercase x-small fw-bold" style="width: 40%">Feature</th>
                        <th v-for="plan in plans" :key="plan.id"
                            class="text-center py-3 border-start" style="min-width: 100px;">
                            <div class="fw-bold small text-dark text-truncate px-2" style="max-width: 150px;">{{ plan.name }}</div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="label in distinctLabels" :key="label">
                        <td class="ps-4 py-2 small fw-medium">{{ label }}</td>
                        <td v-for="plan in plans" :key="plan.id" class="text-center border-start py-2">
                            <template v-if="cellDisplay(plan, label)">
                                <span v-if="cellDisplay(plan, label).type === 'check'"
                                      class="material-icons text-success" style="font-size:18px;">check_circle</span>
                                <span v-else-if="cellDisplay(plan, label).type === 'value'"
                                      class="small fw-semibold text-dark">{{ cellDisplay(plan, label).text }}</span>
                                <span v-else class="text-secondary">—</span>
                            </template>
                            <span v-else class="text-secondary">—</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-top small text-secondary">
            Edit features per plan using the <strong>Features</strong> tab in each plan's editor.
        </div>
    </div>
</template>

<style scoped>
.hover-opacity-100:hover { opacity: 1 !important; }
</style>
