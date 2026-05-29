<script setup>
import {ref, watch} from 'vue'

const props = defineProps({
    modelValue: {
        type: Array,
        default: () => []
    },
    placeholder: {
        type: String,
        default: 'Add a feature (e.g. "24/7 Support")...'
    }
})

const emit = defineEmits(['update:modelValue'])

const newFeature = ref('')
const features = ref([...props.modelValue])

watch(() => props.modelValue, (val) => {
    features.value = [...val]
}, { deep: true })

const updateModel = () => {
    emit('update:modelValue', features.value)
}

const addFeature = () => {
    const val = newFeature.value.trim()
    if (val) {
        features.value.push(val)
        newFeature.value = ''
        updateModel()
    }
}

const removeFeature = (index) => {
    features.value.splice(index, 1)
    updateModel()
}

const handlePaste = (e) => {
    e.preventDefault()
    const text = (e.clipboardData || window.clipboardData).getData('text')
    if (text) {
        const lines = text.split(/\r?\n/).map(l => l.trim()).filter(l => l)
        if (lines.length > 0) {
            features.value.push(...lines)
            updateModel()
        }
    }
}
</script>

<template>
    <div class="product-features">
        <label class="form-label fw-medium text-secondary small mb-2">Features & Inclusions</label>
        
        <!-- Feature List -->
        <div v-if="features.length > 0" class="mb-3 d-flex flex-column gap-2">
            <div v-for="(feature, index) in features" :key="index" class="d-flex align-items-center bg-light rounded px-3 py-2 group-action">
                <span class="material-icons text-success fs-6 me-2">check</span>
                <span class="flex-grow-1 small fw-medium">{{ feature }}</span>
                <button class="btn btn-link p-0 text-secondary hover-text-danger" @click="removeFeature(index)">
                    <span class="material-icons fs-6">close</span>
                </button>
            </div>
        </div>

        <!-- Input -->
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-secondary"><span class="material-icons fs-6">add</span></span>
            <input type="text" 
                   class="form-control border-start-0 ps-0 rounded-0"
                   v-model="newFeature" 
                   @keydown.enter.prevent="addFeature"
                   @paste="handlePaste"
                   :placeholder="placeholder">
            <button class="btn btn-secondary" type="button" @click="addFeature" :disabled="!newFeature.trim()">Add</button>
        </div>
        <div class="form-text x-small text-secondary mt-1">
            Type and press Enter. Paste a list to add multiple features at once.
        </div>
    </div>
</template>

<style scoped>
.group-action .group-hover-opacity-100 {
    opacity: 0;
}
.group-action:hover .group-hover-opacity-100 {
    opacity: 1;
}
</style>
