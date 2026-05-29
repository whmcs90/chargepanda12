<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Products\ProductBulkDeleteRequest;
use App\Models\Constant;
use App\Models\Product;
use App\Services\ProductCategoryService;
use App\Services\ProductManagerService;
use App\Services\ProductService;
use App\Support\PricingModelRegistry;
use Illuminate\Http\Request;
use Laracasts\Flash\Flash;

class ProductManagerController extends Controller
{
    protected $productManagerService;
    protected $productService;
    protected $productCategoryService;

    public function __construct(
        ProductManagerService $productManagerService,
        ProductService $productService,
        ProductCategoryService $productCategoryService
    ) {
        $this->productManagerService = $productManagerService;
        $this->productService = $productService;
        $this->productCategoryService = $productCategoryService;
    }

    private function availableProducts(): array
    {
        return Product::where(function ($q) {
                $q->whereNull('features')
                  ->orWhereRaw("JSON_EXTRACT(features, '$.bundle') IS NULL")
                  ->orWhereRaw("JSON_EXTRACT(features, '$.bundle') != true");
            })
            ->with('plans:id,product_id,name')
            ->get(['id', 'name', 'slug'])
            ->map(fn ($p) => [
                'id'    => $p->id,
                'name'  => $p->name,
                'plans' => $p->plans->map(fn ($pl) => ['id' => $pl->id, 'name' => $pl->name])->values()->toArray(),
            ])
            ->values()
            ->toArray();
    }

    public function index()
    {
        $data['title'] = 'Create Product (v3)';
        $data['categories'] = \App\Models\ProductCategory::all(['id', 'name']);
        
        // Fetch All Product Constants for Frontend Injection
        $data['constants'] = [
            'BILLING_TYPES' => Constant::getByType('billing_type'),
            'BILLING_TYPES_KEYS' => Constant::getKeyValuesByType('billing_type'),
            
            'BILLING_CYCLES' => Constant::getByType('billing_cycle'),
            'BILLING_CYCLES_KEYS' => Constant::getKeyValuesByType('billing_cycle'),
            
            'TRIAL_UNITS' => Constant::getByType('trial_duration_unit'),
            'TRIAL_UNITS_KEYS' => Constant::getKeyValuesByType('trial_duration_unit'),
            
            'LICENSE_VALIDITY' => Constant::getByType('license_validity'),
            'LICENSE_VALIDITY_KEYS' => Constant::getKeyValuesByType('license_validity'),
            
            'DURATION_UNITS' => Constant::getByType('license_validity_unit'), // Also used for support duration
            'DURATION_UNITS_KEYS' => Constant::getKeyValuesByType('license_validity_unit'),
            
            'SUPPORT_DURATION_UNITS' => Constant::getByType('support_duration_unit'),
            'SUPPORT_DURATION_UNITS_KEYS' => Constant::getKeyValuesByType('support_duration_unit'),
        ]; 
        
        // Inject Routes for Frontend
        $data['routes'] = [
            'index' => route('ch-admin.products.index'),
            'store' => route('ch-admin.products.store'),
            'media_upload' => route('ch-admin.media.store'),
        ];

        $data['available_products'] = $this->availableProducts();

        return view('admin.products.manager', $data);
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Product (v3)';
        $data['categories'] = \App\Models\ProductCategory::all(['id', 'name']);
        
        // Fetch All Product Constants for Frontend Injection (Same as index)
        $data['constants'] = [
            'BILLING_TYPES' => Constant::getByType('billing_type'),
            'BILLING_TYPES_KEYS' => Constant::getKeyValuesByType('billing_type'),
            
            'BILLING_CYCLES' => Constant::getByType('billing_cycle'),
            'BILLING_CYCLES_KEYS' => Constant::getKeyValuesByType('billing_cycle'),
            
            'TRIAL_UNITS' => Constant::getByType('trial_duration_unit'),
            'TRIAL_UNITS_KEYS' => Constant::getKeyValuesByType('trial_duration_unit'),
            
            'LICENSE_VALIDITY' => Constant::getByType('license_validity'),
            'LICENSE_VALIDITY_KEYS' => Constant::getKeyValuesByType('license_validity'),
            
            'DURATION_UNITS' => Constant::getByType('license_validity_unit'), // Also used for support duration
            'DURATION_UNITS_KEYS' => Constant::getKeyValuesByType('license_validity_unit'),
            
            'SUPPORT_DURATION_UNITS' => Constant::getByType('support_duration_unit'),
            'SUPPORT_DURATION_UNITS_KEYS' => Constant::getKeyValuesByType('support_duration_unit'),
        ]; 
        
        // Fetch Product Data for Edit
        $data['product'] = $this->productManagerService->getProductForEdit($id);

        // Fetch Gallery Images
        $product = \App\Models\Product::findOrFail($id);
        $data['gallery'] = $product->getMedia('gallery')->map(function ($media) {
            return [
                'id' => $media->id,
                'name' => $media->filename . '.' . $media->extension,
                'url' => $media->getUrl('thumbnail'),
            ];
        });

        // Inject Routes for Frontend
        $data['routes'] = [
            'index' => route('ch-admin.products.index'),
            'store' => route('ch-admin.products.store'),
            'update' => route('ch-admin.products.update', $id),
            'media_upload' => route('ch-admin.media.store'),
        ];

        $data['available_products'] = $this->availableProducts();

        return view('admin.products.manager', $data);
    }

    public function store(Request $request)
    {
        // 1. Basic Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'plans' => 'required|array|min:1',
            'plans.*.name' => 'nullable|string',
            'plans.*.pricing_tiers' => 'required|array|min:1',
            'plans.*.pricing_tiers.*.price' => 'required|numeric|min:0',
        ]);

        try {
            $data = $request->all();
            
            // 2. Delegate to Service
            $product = $this->productManagerService->createProduct($data);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'product_id' => $product->id,
                'redirect_url' => route('ch-admin.products.edit', [$product->id]) // or wherever we want to go
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating product: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        // 1. Basic Validation (Same as store)
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'plans' => 'required|array|min:1',
            'plans.*.name' => 'nullable|string',
            'plans.*.pricing_tiers' => 'required|array|min:1',
            'plans.*.pricing_tiers.*.price' => 'required|numeric|min:0',
        ]);

        try {
            $data = $request->all();
            
            $product = $this->productManagerService->updateProduct($id, $data);

            // Fetch the fully hydrated product data (with IDs for plans/addons/tiers)
            $hydratedProductData = $this->productManagerService->getProductForEdit($product->id);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'product_id' => $product->id,
                'product' => $hydratedProductData, // Return for Vue frontend to sync UUIDs
                'redirect_url' => route('ch-admin.products.index')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating product: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    // =========================================================================
    // Methods migrated from AdminProductsController
    // =========================================================================

    /**
     * Product listing page with search/filter.
     */
    public function list()
    {
        $data['title'] = 'Products';

        $searchTerm = request('search');
        $category_id = request('category_id');

        if ($searchTerm || $category_id) {
            $data['products'] = $this->productService->filter($searchTerm, $category_id, $perPage = 10)->withQueryString();
        } else {
            $data['products'] = $this->productService->paginate($perPage = 10)->withQueryString();
        }

        $data['categories'] = $this->productCategoryService->categoriesWithProducts();

        return view('admin.products.index', $data);
    }

    /**
     * Delete a single product.
     */
    public function destroy($id)
    {
        $this->productService->delete($id);

        return redirect()->back()->with('success', 'Product deleted successfully.');
    }

    /**
     * Bulk delete products.
     */
    public function bulkDestroy(ProductBulkDeleteRequest $request)
    {
        $productIds = $request->validated();

        try {
            $this->productService->deleteProducts($productIds);

            Flash::success('Products deleted successfully.');

            return response()->json(['success' => true]);
        } catch (\Exception $ex) {
            Flash::error('Failed to delete products: ' . $ex->getMessage());

            return response()->json(['success' => false]);
        }
    }

    /**
     * Get all product categories (AJAX).
     */
    public function getCategories()
    {
        $categories = $this->productCategoryService->all();

        if (!empty($categories)) {
            return response()->json([
                'success' => true,
                'categories' => $categories
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Unable to fetch categories. Please reload the page and try again.'
        ], 404);
    }

    /**
     * Return all module-registered plan tabs (AJAX).
     * Used by PricingPlanBuilder.vue to render extra tabs inside the plan modal.
     * Each tab provides a contentUrl that returns an HTML fragment for that plan.
     */
    public function getPlanTabs()
    {
        $tabs = app('plan.tabs')
            ->map(fn ($tab) => [
                'key'        => $tab['key'],
                'label'      => $tab['label'],
                // contentUrl may be a Closure (deferred to avoid boot-time route() calls)
                'contentUrl' => is_callable($tab['contentUrl'])
                    ? call_user_func($tab['contentUrl'])
                    : $tab['contentUrl'],
            ])
            ->values()
            ->toArray();

        return response()->json(['success' => true, 'tabs' => $tabs]);
    }

    /**
     * Return all registered pricing models with their admin UI metadata (AJAX).
     * Used by the product builder Vue component to populate the model dropdown
     * and drive field visibility — no hardcoded model keys in the frontend.
     */
    public function getPricingModels()
    {
        $registry = app(PricingModelRegistry::class);
        $models   = [];

        foreach ($registry->all() as $key => $label) {
            $handler  = $registry->resolve($key);
            $models[] = [
                'key'                  => $handler->key(),
                'admin_label'          => $handler->adminLabel(),
                'badge_label'          => $handler->badgeLabel(),
                'uses_per_unit_amount' => $handler->usesPerUnitAmount(),
                'per_unit_label'       => $handler->perUnitLabel(),
                'per_unit_suffix'      => $handler->perUnitSuffix(),
                'per_unit_help'        => $handler->perUnitHelp(),
            ];
        }

        return response()->json(['success' => true, 'pricing_models' => $models]);
    }


}
