<script setup>
import {computed, ref, watch} from 'vue'

const props = defineProps({
    seoTitle: { type: String, default: '' },
    seoDescription: { type: String, default: '' },
    productName: { type: String, default: '' }
})

const emit = defineEmits(['update:seoTitle', 'update:seoDescription'])

// Collapse state — collapsed by default
const isExpanded = ref(false)

// Local values with two-way binding
const title = computed({
    get: () => props.seoTitle,
    set: (val) => emit('update:seoTitle', val)
})

const description = computed({
    get: () => props.seoDescription,
    set: (val) => emit('update:seoDescription', val)
})

// Character limits
const TITLE_LIMIT = 60
const DESC_LIMIT = 160

const titleLength = computed(() => title.value.length)
const descLength = computed(() => description.value.length)
const titleOverLimit = computed(() => titleLength.value > TITLE_LIMIT)
const descOverLimit = computed(() => descLength.value > DESC_LIMIT)

// Has any SEO content?
const hasContent = computed(() => title.value.length > 0 || description.value.length > 0)

// Preview values (truncated like Google)
const previewTitle = computed(() => {
    const val = title.value || props.productName || 'Page Title'
    return val.length > 60 ? val.slice(0, 60) + '...' : val
})

const previewDesc = computed(() => {
    const val = description.value || 'Add a meta description to see how your product will appear in search results.'
    return val.length > 160 ? val.slice(0, 160) + '...' : val
})

// Auto-expand if there's existing SEO data (edit mode)
watch(hasContent, (val) => {
    if (val) isExpanded.value = true
}, { immediate: true })
</script>

<template>
    <div class="card rounded-xl border-0">
        <!-- Collapsed Header (always visible) -->
        <div 
            class="card-body p-3 d-flex align-items-center justify-content-between cursor-pointer"
            @click="isExpanded = !isExpanded"
        >
            <div class="d-flex align-items-center gap-2">
                <span class="material-icons fs-5 text-secondary">search</span>
                <span class="fw-medium small">SEO Settings</span>
                <span v-if="hasContent" class="badge bg-success-subtle text-success rounded-pill" style="font-size: 10px;">
                    Configured
                </span>
            </div>
            <span class="material-icons text-secondary transition-transform" :style="{ transform: isExpanded ? 'rotate(180deg)' : 'rotate(0)' }">
                expand_more
            </span>
        </div>

        <!-- Expanded Content -->
        <div v-if="isExpanded" class="px-3 pb-3">
            <hr class="mt-0 mb-3 opacity-10">

            <!-- SEO Title -->
            <div class="mb-3">
                <label class="form-label small fw-medium text-secondary mb-1">SEO Title</label>
                <input 
                    type="text" 
                    class="form-control form-control-sm"
                    v-model="title"
                    placeholder="Enter SEO title..."
                    maxlength="70"
                >
                <div class="d-flex justify-content-between mt-1">
                    <small :class="titleOverLimit ? 'text-danger' : 'text-muted'" style="font-size: 11px;">
                        {{ titleLength }} / {{ TITLE_LIMIT }} characters
                    </small>
                    <small v-if="titleOverLimit" class="text-danger" style="font-size: 11px;">
                        Google may truncate
                    </small>
                </div>
            </div>

            <!-- SEO Description -->
            <div class="mb-3">
                <label class="form-label small fw-medium text-secondary mb-1">Meta Description</label>
                <textarea 
                    class="form-control form-control-sm"
                    v-model="description"
                    placeholder="Enter meta description..."
                    maxlength="170"
                    rows="3"
                ></textarea>
                <div class="d-flex justify-content-between mt-1">
                    <small :class="descOverLimit ? 'text-danger' : 'text-muted'" style="font-size: 11px;">
                        {{ descLength }} / {{ DESC_LIMIT }} characters
                    </small>
                    <small v-if="descOverLimit" class="text-danger" style="font-size: 11px;">
                        Google may truncate
                    </small>
                </div>
            </div>

            <!-- Google Preview -->
            <div class="border rounded p-3 bg-light">
                <p class="text-muted mb-2" style="font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Search Preview</p>
                <div style="font-family: arial, sans-serif;">
                    <div class="mb-0" style="color: #1a0dab; font-size: 16px; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        {{ previewTitle }}
                    </div>
                    <div class="mb-1" style="color: #006621; font-size: 12px;">
                        example.com/products/your-product
                    </div>
                    <div style="color: #545454; font-size: 13px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ previewDesc }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.transition-transform {
    transition: transform 0.2s ease;
}
.cursor-pointer {
    cursor: pointer;
}
</style>
