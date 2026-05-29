<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
    initialFields: {
        type: Array,
        default: () => []
    }
})

const emit = defineEmits(['update:fields'])

const FIELD_TYPES = [
    { value: 'text',     label: 'Text' },
    { value: 'email',    label: 'Email' },
    { value: 'url',      label: 'URL / Domain' },
    { value: 'number',   label: 'Number' },
    { value: 'textarea', label: 'Textarea' },
    { value: 'select',   label: 'Dropdown (Select)' },
    { value: 'radio',    label: 'Radio Buttons' },
    { value: 'checkbox', label: 'Checkbox (Yes/No)' },
]

const HAS_OPTIONS = ['select', 'radio']

const fields = ref([])
const editingIndex = ref(null)
const editingField = ref(null)
const showPanel = ref(false)

// Hydrate from parent on mount
if (props.initialFields && props.initialFields.length) {
    fields.value = JSON.parse(JSON.stringify(props.initialFields))
}

watch(() => props.initialFields, (val) => {
    if (val && val.length) {
        fields.value = JSON.parse(JSON.stringify(val))
    }
}, { deep: true })

function emptyField() {
    return {
        id: crypto.randomUUID(),
        name: '',
        label: '',
        type: 'text',
        placeholder: '',
        help_text: '',
        required: false,
        validation: {
            min_length: '',
            max_length: '',
            regex: '',
            regex_message: '',
        },
        options: [],
    }
}

function addField() {
    editingIndex.value = null
    editingField.value = emptyField()
    showPanel.value = true
}

function editField(index) {
    editingIndex.value = index
    editingField.value = JSON.parse(JSON.stringify(fields.value[index]))
    showPanel.value = true
}

function removeField(index) {
    fields.value.splice(index, 1)
    notifyParent()
}

function saveField() {
    if (!editingField.value.label) {
        alert('Label is required.')
        return
    }

    // Auto-generate name from label if empty
    if (!editingField.value.name) {
        editingField.value.name = editingField.value.label
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/^_|_$/g, '')
    }

    // Strip validation sub-fields for types that don't use them
    if (!['text', 'textarea'].includes(editingField.value.type)) {
        editingField.value.validation.min_length = ''
        editingField.value.validation.max_length = ''
        editingField.value.validation.regex = ''
        editingField.value.validation.regex_message = ''
    }

    if (!HAS_OPTIONS.includes(editingField.value.type)) {
        editingField.value.options = []
    }

    if (editingIndex.value !== null) {
        fields.value[editingIndex.value] = editingField.value
    } else {
        fields.value.push(editingField.value)
    }

    closePanel()
    notifyParent()
}

function closePanel() {
    showPanel.value = false
    editingField.value = null
    editingIndex.value = null
}

function addOption() {
    editingField.value.options.push({ value: '', label: '' })
}

function removeOption(index) {
    editingField.value.options.splice(index, 1)
}

function moveUp(index) {
    if (index === 0) return
    const tmp = fields.value[index - 1]
    fields.value[index - 1] = fields.value[index]
    fields.value[index] = tmp
    notifyParent()
}

function moveDown(index) {
    if (index === fields.value.length - 1) return
    const tmp = fields.value[index + 1]
    fields.value[index + 1] = fields.value[index]
    fields.value[index] = tmp
    notifyParent()
}

function notifyParent() {
    emit('update:fields', JSON.parse(JSON.stringify(fields.value)))
}

// Exposed for parent to call getPayload()
function getPayload() {
    return JSON.parse(JSON.stringify(fields.value))
}

defineExpose({ getPayload })
</script>

<template>
    <div class="card rounded-xl border-0 p-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-semibold mb-0">Checkout Fields</h5>
                <p class="small text-secondary mb-0">Fields customers must fill in during checkout for this product.</p>
            </div>
            <button type="button" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1" @click="addField">
                <span class="material-icons" style="font-size:18px">add</span>
                Add Field
            </button>
        </div>

        <!-- Empty state -->
        <div v-if="!fields.length" class="text-center py-4 text-secondary border rounded">
            <span class="material-icons d-block mb-1" style="font-size:32px;opacity:.4">dynamic_form</span>
            No checkout fields defined. Click <strong>Add Field</strong> to get started.
        </div>

        <!-- Field list -->
        <div v-else class="d-flex flex-column gap-2">
            <div
                v-for="(field, index) in fields"
                :key="field.id"
                class="d-flex align-items-center gap-2 border rounded px-3 py-2 bg-light"
            >
                <!-- Reorder buttons -->
                <div class="d-flex flex-column gap-1">
                    <button type="button" class="btn btn-link p-0 text-secondary" style="line-height:1" @click="moveUp(index)" :disabled="index === 0">
                        <span class="material-icons" style="font-size:16px">keyboard_arrow_up</span>
                    </button>
                    <button type="button" class="btn btn-link p-0 text-secondary" style="line-height:1" @click="moveDown(index)" :disabled="index === fields.length - 1">
                        <span class="material-icons" style="font-size:16px">keyboard_arrow_down</span>
                    </button>
                </div>

                <!-- Field info -->
                <div class="flex-grow-1">
                    <span class="fw-medium">{{ field.label }}</span>
                    <span class="text-muted small ms-2">{{ field.name }}</span>
                    <span class="badge bg-secondary ms-2 text-uppercase" style="font-size:10px">{{ field.type }}</span>
                    <span v-if="field.required" class="badge bg-danger ms-1" style="font-size:10px">Required</span>
                </div>

                <!-- Actions -->
                <button type="button" class="btn btn-sm btn-secondary" @click="editField(index)">
                    <span class="material-icons">edit</span>
                </button>
                <button type="button" class="btn btn-sm btn-danger" @click="removeField(index)">
                    <span class="material-icons">delete</span>
                </button>
            </div>
        </div>

        <!-- Edit / Add panel (modal-like) -->
        <div v-if="showPanel && editingField" class="mt-4 border rounded p-4 bg-white shadow-sm">
            <h6 class="fw-semibold mb-3">{{ editingIndex !== null ? 'Edit Field' : 'New Field' }}</h6>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Label <span class="text-danger">*</span></label>
                    <input v-model="editingField.label" type="text" class="form-control form-control-sm" placeholder="e.g. Domain Name" />
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">
                        Field Name <span class="text-muted">(slug, auto-filled)</span>
                    </label>
                    <input v-model="editingField.name" type="text" class="form-control form-control-sm" placeholder="e.g. domain_name" />
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Type</label>
                    <select v-model="editingField.type" class="form-select form-select-sm">
                        <option v-for="t in FIELD_TYPES" :key="t.value" :value="t.value">{{ t.label }}</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check mb-1">
                        <input class="form-check-input" type="checkbox" v-model="editingField.required" id="fieldRequired" />
                        <label class="form-check-label small" for="fieldRequired">Required</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Placeholder</label>
                    <input v-model="editingField.placeholder" type="text" class="form-control form-control-sm" placeholder="e.g. example.com" />
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-medium">Help Text</label>
                    <input v-model="editingField.help_text" type="text" class="form-control form-control-sm" placeholder="Short hint shown below the field" />
                </div>
            </div>

            <!-- Validation (text / textarea only) -->
            <div v-if="['text', 'textarea'].includes(editingField.type)" class="mt-3">
                <p class="small fw-medium mb-2 text-secondary">Validation (optional)</p>
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Min Length</label>
                        <input v-model="editingField.validation.min_length" type="number" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Max Length</label>
                        <input v-model="editingField.validation.max_length" type="number" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Regex Pattern</label>
                        <input v-model="editingField.validation.regex" type="text" class="form-control form-control-sm" placeholder="e.g. ^[a-z0-9\.\-]+$" />
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small">Regex Error Message</label>
                        <input v-model="editingField.validation.regex_message" type="text" class="form-control form-control-sm" placeholder="e.g. Please enter a valid domain name" />
                    </div>
                </div>
            </div>

            <!-- Number min/max -->
            <div v-if="editingField.type === 'number'" class="mt-3">
                <p class="small fw-medium mb-2 text-secondary">Validation (optional)</p>
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label small">Min</label>
                        <input v-model="editingField.validation.min" type="number" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Max</label>
                        <input v-model="editingField.validation.max" type="number" class="form-control form-control-sm" />
                    </div>
                </div>
            </div>

            <!-- Options (select / radio) -->
            <div v-if="HAS_OPTIONS.includes(editingField.type)" class="mt-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <p class="small fw-medium mb-0 text-secondary">Options</p>
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="addOption">
                        <span class="material-icons" style="font-size:14px">add</span> Add Option
                    </button>
                </div>
                <div v-if="!editingField.options.length" class="text-muted small">No options yet.</div>
                <div v-for="(opt, oi) in editingField.options" :key="oi" class="d-flex gap-2 mb-2">
                    <input v-model="opt.value" type="text" class="form-control form-control-sm" placeholder="Value (stored)" />
                    <input v-model="opt.label" type="text" class="form-control form-control-sm" placeholder="Label (displayed)" />
                    <button type="button" class="btn btn-sm btn-outline-danger px-2" @click="removeOption(oi)">
                        <span class="material-icons" style="font-size:14px">close</span>
                    </button>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex gap-2 mt-4">
                <button type="button" class="btn btn-primary btn-sm" @click="saveField">
                    {{ editingIndex !== null ? 'Update Field' : 'Add Field' }}
                </button>
                <button type="button" class="btn btn-secondary btn-sm" @click="closePanel">Cancel</button>
            </div>
        </div>
    </div>
</template>
