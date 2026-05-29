<script setup>
import {computed, onMounted, reactive, ref} from 'vue'
import httpClient from '../../../../custom/axios'

// Import Common Components
import ProductTypeSwitcher from './composer/ProductTypeSwitcher.vue'
import ProductDetails from './composer/ProductDetails.vue'
import ProductMedia from './composer/ProductMedia.vue'
import ProductSeo from './composer/ProductSeo.vue'

// Import Modes
import OneTimeMode from './composer/modes/OneTimeMode.vue'
import SubscriptionMode from './composer/modes/SubscriptionMode.vue'

// --- State Management ---

// 1. The Foundation (Always Visible)
const product = reactive({
    name: '',
    description: '',
    category_id: '', 
})

const categories = ref(window.ChargePandaConfig?.categories || [])
const routes = ref(window.ChargePandaConfig?.routes || { index: '/ch-admin/products' })
const galleryImages = ref(window.ChargePandaConfig?.gallery || [])
const newMediaIds = ref([])

// SEO Meta
const seoTitle = ref('')
const seoDescription = ref('')

// Checkout Fields (hydrated here, passed to mode component as prop)
const initialCheckoutFields = ref([])

// 2. The Context Switcher (Signal)
const productType = ref('simple') 

// Mode Handling
const currentModeComponent = computed(() => {
    return productType.value === 'simple' ? OneTimeMode : SubscriptionMode
})

const initialModeData = ref(null)
const modeRef = ref(null)

// --- Logic ---

const handleProductTypeChange = (type) => {
    productType.value = type
}

// --- Data Hydration (Edit Mode) ---
onMounted(() => {
    if (window.ChargePandaConfig?.product) {
        loadProductData(window.ChargePandaConfig.product)
    }
})

const loadProductData = (data) => {
    console.log('📦 Loading Product Data:', data)
    
    // 1. Basic Info
    product.name = data.name
    product.description = data.description
    product.category_id = data.category_id
    product.id = data.id // Store ID for update
    
    // SEO Meta
    if (data.meta) {
        seoTitle.value = data.meta.seo_title || ''
        seoDescription.value = data.meta.seo_description || ''

        // Checkout Fields — meta value may be a JSON string or already an array
        const rawFields = data.meta.checkout_fields
        if (rawFields) {
            initialCheckoutFields.value = typeof rawFields === 'string'
                ? JSON.parse(rawFields)
                : rawFields
        }
    }
    
    // 2. Type & Mode
    if (data.product_type) {
        productType.value = data.product_type === 'advanced' ? 'advanced' : 'simple'
    }

    // 3. Hydrate Mode Component
    initialModeData.value = data
}

// --- Final Payload Transformation ---
const isSaving = ref(false)

const saveProduct = async () => {
    if (!modeRef.value) {
        alert('Mode component not ready.')
        return
    }

    // Get Payload from Child Mode
    const modePayload = modeRef.value.getPayload()

    // Combine with Product Details
    const payload = {
        name: product.name,
        description: product.description,
        category_id: product.category_id,
        status: 1,
        product_type: productType.value, // 'simple' | 'subscription'
        media_ids: newMediaIds.value, // Newly uploaded image IDs (for create mode attach)
        meta: {
            seo_title: seoTitle.value,
            seo_description: seoDescription.value,
            checkout_fields: modeRef.value?.getCheckoutFields() ?? [],
        },
        ...modePayload
    }

    // Handle Update vs Create
    let url = routes.value.store
    let method = 'post'
    
    if (product.id) {
         // If we have a specific update route, use it. Otherwise assume resource convention if needed.
         // But we passed 'update' route specifically for this product ID in controller if editing.
         // However, in create mode, we don't have product.id yet.
         // If we are saving an existing product, we use the update route from config (if available) or construct it.
         
         // Actually, the controller passes 'update' route ONLY when editing.
         // But if we just created it and are saving again? 
         // For now, rely on window.ChargePandaConfig.routes which is static for the page load.
         // If we are in "Create" mode, routes.update might be undefined.
         // We should probably rely on the ID being present.
         
         url = window.ChargePandaConfig?.routes?.update || `/ch-admin/products/${product.id}`
         method = 'put'
    }

    console.log('📦 Submitting Payload:', payload)
    
    isSaving.value = true

    try {
        const response = await httpClient({
            method: method,
            url: url,
            data: payload
        })

        if (response.data.success) {
            if (!product.id) {
                // Create mode: redirect to product list (or edit page)
                window.location.href = response.data.redirect_url || '/ch-admin/products'
            } else {
                // Update mode: Hydrate local state with real DB IDs
                if (response.data.product) {
                    loadProductData(response.data.product)
                    if (modeRef.value && typeof modeRef.value.populateFromData === 'function') {
                        modeRef.value.populateFromData(response.data.product)
                    }
                }
            }
        }
    } catch (error) {
        console.error('Save Error:', error)
        // httpClient interceptor already shows the main error toast.
        // For 422 validation, also show individual field errors.
        if (error.response && error.response.status === 422 && error.response.data.errors) {
            const errors = error.response.data.errors
            for (const key in errors) {
                new window.Noty({
                    type: 'error',
                    layout: 'topRight',
                    text: errors[key][0],
                    timeout: 5000
                }).show()
            }
        }
    } finally {
        isSaving.value = false
    }
}


</script>

<template>
    <!-- Navbar -->
    <div class="card rounded-xl border-0 p-4 mb-4 sticky-top">
      <div class="d-flex align-items-center justify-content-between w-100">
        <div class="d-flex align-items-center gap-3">
          <a :href="routes.index" class="btn btn-link text-secondary p-0 text-decoration-none">
            <span class="material-icons">arrow_back</span>
          </a>
          <div>
            <h1 class="h5 mb-0 fw-semibold">{{ product.id ? 'Edit Product' : 'Create Product' }}</h1>
            <p class="small text-secondary mb-0">{{ product.id ? 'Update product details and configuration' : 'Add a new item to your catalog' }}</p>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button
              class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm"
              @click="saveProduct"
              :disabled="isSaving"
          >
            <span
                v-if="isSaving"
                class="spinner-border spinner-border-sm"
                style="width: 18px; height: 18px;"
            ></span>
            <span v-else class="material-icons">save</span>
            <span>
              {{ isSaving ? 'Saving...' : (product.id ? 'Update Product' : 'Save Product') }}
            </span>
          </button>
        </div>
      </div>
    </div>

    <!-- Main Content -->
  <div class="row g-4">
    <!-- LEFT COLUMN: Sidebar -->
    <div class="col-lg-4">
      <div class="d-flex flex-column gap-4 sticky-top-24">

        <ProductTypeSwitcher
            :modelValue="productType"
            :disabled="!!product.id"
            @update:modelValue="handleProductTypeChange"
        />

        <ProductDetails :product="product" :categories="categories" />

        <ProductMedia 
            :productId="product.id"
            :uploadUrl="routes.media_upload"
            :initialImages="galleryImages"
            @update:mediaIds="(ids) => newMediaIds = ids"
        />

        <ProductSeo
            v-model:seoTitle="seoTitle"
            v-model:seoDescription="seoDescription"
            :productName="product.name"
        />

      </div>
    </div>

    <!-- RIGHT COLUMN: Configuration Modules -->
    <div class="col-lg-8">
      <!-- Dynamic Mode Component -->
      <KeepAlive>
        <component
            :is="currentModeComponent"
            ref="modeRef"
            :product-type="productType"
            :initial-data="initialModeData"
            :initial-checkout-fields="initialCheckoutFields"
        />
      </KeepAlive>
    </div>
  </div>
</template>

<style scoped>
/* Styles are handled globally in src/style.css */
</style>
