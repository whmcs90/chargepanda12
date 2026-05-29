<script setup>
import {ref} from 'vue'

const props = defineProps({
    releases: {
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
    }
})

const emit = defineEmits(['add-release', 'update-release', 'remove-release'])

const showForm = ref(false)
const editingIndex = ref(-1)
const newRelease = ref({
    id: null,
    version: '',
    changelog: '',
    files: [], 
    is_global: true, 
    date: '',
    plan_ids: [] // IDs of plans this release is attached to
})

const initRelease = () => ({
    id: crypto.randomUUID(),
    version: '',
    changelog: '',
    files: [],
    is_global: true,
    date: new Date().toISOString().split('T')[0],
    plan_ids: props.plans.length === 1 ? [props.plans[0].id] : [] // Auto-select if only 1 plan
})

const openForm = (index = -1) => {
    if (index > -1) {
        editingIndex.value = index
        const release = JSON.parse(JSON.stringify(props.releases[index]))
        // Ensure plan_ids exists
        if (!release.plan_ids) release.plan_ids = []
        newRelease.value = release
    } else {
        editingIndex.value = -1
        newRelease.value = initRelease()
    }
    showForm.value = true
}

const isUploading = ref(false)
const fileInput = ref(null)

const triggerUpload = () => {
    fileInput.value.click()
}

const handleFileSelect = async (event) => {
    const file = event.target.files[0]
    if (!file) return

    const formData = new FormData()
    formData.append('file', file)
    formData.append('disk', 'local') // Use local disk for private assets

    isUploading.value = true

    try {
        const response = await axios.post('/ch-admin/media', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })

        const mediaId = response.data

        const newFile = {
            id: crypto.randomUUID(),
            media_id: mediaId,
            name: file.name,
            size: (file.size / 1024 / 1024).toFixed(2) + ' MB'
        }

        newRelease.value.files.push(newFile)

    } catch (error) {
        console.error('Upload failed:', error)
        alert('Upload failed: ' + (error.response?.data?.errors || error.message))
    } finally {
        isUploading.value = false
        event.target.value = ''
    }
}

const removeFile = (fileIndex) => {
    newRelease.value.files.splice(fileIndex, 1)
}

// Quick Toggle Plan for List View
const togglePlan = (releaseIndex, planId) => {
    const release = props.releases[releaseIndex]
    const currentPlans = release.plan_ids || []
    
    let newPlans = []
    if (currentPlans.includes(planId)) {
        newPlans = currentPlans.filter(pid => pid !== planId)
    } else {
        newPlans = [...currentPlans, planId]
    }
    
    // Create updated release object
    const updatedRelease = { ...release, plan_ids: newPlans }
    emit('update-release', { index: releaseIndex, release: updatedRelease })
}

// Modal Logic
const showAssignModal = ref(false)
const activeReleaseIndex = ref(null)

const openAssignModal = (index) => {
    activeReleaseIndex.value = index
    showAssignModal.value = true
}

const closeAssignModal = () => {
    showAssignModal.value = false
    activeReleaseIndex.value = null
}

const togglePlanInModal = (planId) => {
    if (activeReleaseIndex.value !== null) {
        togglePlan(activeReleaseIndex.value, planId)
    }
}

const saveRelease = () => {
    if (!newRelease.value.version) return alert('Version is required')
    
    // If plans > 1 and no plans selected, warn or force?
    // User said "Unattached warning". So we allow saving, but show warning in list.
    
    if (editingIndex.value > -1) {
        emit('update-release', { index: editingIndex.value, release: newRelease.value })
    } else {
        emit('add-release', newRelease.value)
    }
    showForm.value = false
}

const removeRelease = (index) => {
    if(confirm('Are you sure you want to delete this release version?')) {
        emit('remove-release', index)
    }
}
</script>

<template>
    <div class="card rounded-xl border-0 p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h6 fw-semibold d-flex align-items-center gap-2 mb-1">
                    <span class="bg-primary-subtle text-primary p-1 rounded-3 d-flex"><span class="material-icons fs-5">history</span></span>
                    Versioning & Releases
                </h2>
                <p class="small text-secondary mb-0">Manage product versions and downloadable assets.</p>
            </div>
            <button v-if="!showForm" class="btn btn-primary btn-sm d-flex align-items-center gap-2 shadow-sm" @click="openForm(-1)">
                <span class="material-icons fs-6">add</span>
                New Release
            </button>
        </div>

        <!-- Release Form (Inline) -->
        <div v-if="showForm" class="bg-light p-4 rounded-xl border mb-4 animate__animated animate__fadeIn">
            <h6 class="fw-bold text-dark mb-3">{{ editingIndex > -1 ? 'Edit Version' : 'New Version Release' }}</h6>
            
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label x-small fw-bold text-uppercase text-secondary">Version Tag</label>
                    <input type="text" class="form-control" v-model="newRelease.version" placeholder="e.g. v1.0.2">
                </div>
                <div class="col-md-8">
                    <label class="form-label x-small fw-bold text-uppercase text-secondary">Changelog</label>
                    <input type="text" class="form-control" v-model="newRelease.changelog" placeholder="Brief summary of changes...">
                </div>
            </div>

            <!-- File Upload Area -->
            <div class="mb-3">
                <input type="file" ref="fileInput" class="d-none" @change="handleFileSelect">
                <label class="form-label x-small fw-bold text-uppercase text-secondary">Release Assets</label>
                <div class="border border-dashed bg-white rounded p-3 text-center cursor-pointer hover-border-primary" @click="triggerUpload">
                    <div v-if="isUploading">
                        <span class="spinner-border spinner-border-sm text-primary mb-2" role="status"></span>
                        <span class="d-block x-small text-secondary">Uploading...</span>
                    </div>
                    <div v-else>
                        <span class="material-icons text-primary fs-4 d-block mb-1">cloud_upload</span>
                        <span class="x-small text-secondary">Click to attach ZIP/PDF files</span>
                    </div>
                </div>
                
                <!-- Attached Files List -->
                <div v-if="newRelease.files.length > 0" class="d-flex flex-column gap-2 mt-2">
                    <div v-for="(file, idx) in newRelease.files" :key="file.id" 
                         class="d-flex align-items-center justify-content-between p-2 border rounded bg-white small">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-icons fs-6 text-secondary">attachment</span>
                            <span>{{ file.name }}</span>
                            <span class="text-secondary opacity-75">({{ file.size }})</span>
                        </div>
                        <span class="material-icons fs-6 text-danger cursor-pointer" @click.stop="removeFile(idx)">close</span>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button class="btn btn-link text-secondary text-decoration-none btn-sm" @click="showForm = false">Cancel</button>
                <button class="btn btn-success text-white btn-sm px-3" @click="saveRelease">
                    {{ editingIndex > -1 ? 'Update Release' : 'Add Release' }}
                </button>
            </div>
        </div>

        <!-- Releases List -->
        <div v-if="releases.length === 0 && !showForm" class="text-center py-5 border border-dashed rounded-xl">
             <div class="bg-light rounded-circle p-3 d-inline-flex mb-3">
                <span class="material-icons text-secondary fs-4">inventory_2</span>
            </div>
            <p class="small text-secondary mb-0">No releases created yet.</p>
        </div>

        <div v-else class="d-flex flex-column gap-3">
            <div v-for="(release, index) in releases" :key="release.id" 
                 class="p-3 border rounded-xl bg-white position-relative">
                
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-dark text-white font-monospace p-1">{{ release.version }}</span>
                        <span class="text-secondary x-small">• {{ release.date }}</span>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-icon btn-sm" type="button" data-bs-toggle="dropdown">
                            <span class="material-icons fs-5 text-secondary">more_horiz</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><button class="dropdown-item small" @click="openForm(index)">Edit</button></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item small text-danger" @click="removeRelease(index)">Delete</button></li>
                        </ul>
                    </div>
                </div>

                <p class="small text-secondary mb-3">{{ release.changelog || 'No changelog provided.' }}</p>

                <div v-if="release.files && release.files.length > 0" class="d-flex flex-wrap gap-2">
                    <div v-for="file in release.files" :key="file.id" class="badge bg-light text-secondary border fw-normal d-flex align-items-center gap-1 p-1">
                        <span class="material-icons fs-6" style="font-size: 12px !important;">attachment</span>
                        {{ file.name }}
                    </div>
                </div>

                <!-- Plan Availability (Only if multiple plans exist OR variable mode) -->
                <div v-if="plans.length > 1 || pricingMode === 'variable'" class="mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="x-small fw-bold text-uppercase text-secondary">Availability:</span>
                            
                            <!-- Unassigned Warning -->
                            <span v-if="!release.plan_ids || release.plan_ids.length === 0" 
                                  class="badge bg-danger-subtle text-danger d-flex align-items-center gap-1">
                                <span class="material-icons fs-6" style="font-size: 14px !important;">warning</span>
                                Unassigned
                            </span>

                            <!-- Assigned Plans -->
                            <div v-else class="d-flex flex-wrap gap-1">
                                <span v-for="planId in release.plan_ids" :key="planId" 
                                      class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ plans.find(p => p.id === planId)?.name || 'Unknown Plan' }}
                                </span>
                            </div>
                        </div>

                        <!-- Quick Assign Button (Trigger Modal) -->
                        <button class="btn btn-secondary btn-sm d-flex align-items-center gap-1 py-0 px-3"
                                @click="openAssignModal(index)"
                                style="height: 28px; font-size: 13px;">
                            <span class="material-icons fs-6" style="font-size: 16px !important;">link</span>
                            Assign
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assignment Modal (Vue Implementation) -->
        <div v-if="showAssignModal" class="modal-backdrop bg-dark bg-opacity-50 position-fixed top-0 start-0 w-100 h-100" style="z-index: 1040;"></div>
        <div v-if="showAssignModal" class="modal d-block" tabindex="-1" style="z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg border-0 rounded-xl">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold">Assign Version to Plans</h5>
                        <button type="button" class="btn-close" @click="closeAssignModal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-secondary mb-3">Select which pricing plans get access to this version:</p>
                        
                        <div>
                             <div v-for="plan in plans" :key="plan.id" class="d-flex align-items-center gap-3 p-3 border rounded bg-light hover-shadow cursor-pointer" @click="togglePlanInModal(plan.id)">
                                <input class="form-check-input m-0 flex-shrink-0" type="checkbox" :id="`vm_p${plan.id}`"
                                       :checked="releases[activeReleaseIndex]?.plan_ids?.includes(plan.id)"
                                       @click.stop="togglePlanInModal(plan.id)">
                                <label class="form-check-label fw-medium w-100 cursor-pointer" :for="`vm_p${plan.id}`" @click.stop>
                                    {{ plan.name }}
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-primary" @click="closeAssignModal">Done</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
