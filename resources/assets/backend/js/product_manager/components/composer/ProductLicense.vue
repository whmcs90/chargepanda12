<script setup>
defineProps({
    license: {
        type: Object,
        required: true
    }
})
</script>

<template>
    <div class="card rounded-xl border-0 p-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="h6 fw-semibold mb-0">License Keys</h2>
                <p class="x-small text-secondary mb-0 mt-1" style="font-size: 0.75rem;">Auto-generate upon purchase</p>
            </div>
            <div>
                <input type="checkbox" id="toggle-license" class="toggle-checkbox" v-model="license.enabled">
                <label for="toggle-license" class="toggle-label"></label>
            </div>
        </div>
    </div>
</template>
