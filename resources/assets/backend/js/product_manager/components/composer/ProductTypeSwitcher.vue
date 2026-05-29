<script setup>
import {computed} from 'vue'

const props = defineProps({
    modelValue: {
        type: String,
        required: true
    },
    disabled: {
        type: Boolean,
        default: false
    }
})

const emit = defineEmits(['update:modelValue'])

const isSimple   = computed(() => props.modelValue === 'simple')
const isAdvanced = computed(() => props.modelValue === 'advanced')

const switchType = (type) => {
    if (props.disabled) return
    emit('update:modelValue', type)
}
</script>

<template>
    <div class="card rounded-xl border-0 p-3" :class="{ 'opacity-50 pointer-events-none': disabled }">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h2 class="h6 fw-semibold mb-0">Product Type</h2>
            <span class="badge bg-light text-secondary border" v-if="isSimple">Simple</span>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" v-else>Subscription</span>
        </div>
        <div class="toggle-segment">
            <button class="btn btn-sm" :class="{ active: isSimple }" @click="switchType('simple')" :disabled="disabled">Simple</button>
            <button class="btn btn-sm" :class="{ active: isAdvanced }" @click="switchType('advanced')" :disabled="disabled">
                <span class="material-icons fs-6">layers</span>
                Subscription
            </button>
        </div>
    </div>
</template>
