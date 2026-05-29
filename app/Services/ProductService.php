<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Support\Str;

class ProductService extends ProductRepository
{
    /**
     * @param array $data
     * @return mixed
     * @throws \App\Exceptions\Products\CreateProductInvalidArgumentException
     */
    public function create(array $data)
    {
        return parent::createOrUpdate($data);
    }

    /**
     * @param $data
     * @param $id
     * @return mixed
     * @throws \App\Exceptions\Products\CreateProductInvalidArgumentException
     */
    public function update($data, $id)
    {
        return parent::createOrUpdate($data, true, $id);
    }

    public function paginate($perPage)
    {
        return parent::paginate($perPage);
    }

    public function all()
    {
        return parent::all();
    }

    public function filter($searchTerm, $category_id, $perPage)
    {
        return parent::filter($searchTerm, $category_id, $perPage);
    }

    public function deleteProducts($product_ids)
    {
        return parent::deleteProducts($product_ids);
    }

    /**
     * Prepare comprehensive pricing data for theme rendering
     * Returns structured data with all necessary metadata for clean theme separation
     *
     * @param Product $product
     * @return array Structured pricing data with metadata
     */
    public function preparePricingData(Product $product)
    {
        $plans = $product->plans->map(function($plan) {
            return [
                'id' => $plan->id,
                'slug' => strtolower(Str::slug($plan->name)),
                'name' => $plan->name,
                'description' => $plan->description,
                'is_default' => $plan->is_default,
                'is_popular' => $plan->is_popular ?? false,
                'billing_type' => $plan->billing_type,
                'features' => $plan->entitlements->where('is_visible', true)->pluck('label')->filter()->values()->toArray()
                    ?: (is_array($plan->features) ? $plan->features : json_decode($plan->features, true) ?? []),
                'pricing_tiers' => $plan->pricingTiers->map(function($tier) use ($plan) {
                    return [
                        'id'              => $tier->id,
                        'name'            => $tier->tier_name,
                        'price'           => (float) $tier->price,
                        'pricing_model'   => $tier->pricing_model ?? 'fixed',
                        'per_unit_amount' => (float) ($tier->per_unit_amount ?? 0),
                        'billing_cycle'   => $tier->billing_cycle,
                        'billing_cycle_label' => $tier->billing_cycle ? getConstantLabel('billing_cycle', $tier->billing_cycle) : 'One-time',
                        'addons' => $tier->addons->filter(function($addon) use ($plan) {
                            // If addon is restricted to specific plans, ensure current plan is one of them
                            if ($addon->plans->isNotEmpty() && !$addon->plans->contains('id', $plan->id)) {
                                return false;
                            }
                            return true;
                        })->map(function($addon) {
                            return [
                                'id' => $addon->id,
                                'name' => $addon->name,
                                'description' => $addon->description,
                                'price' => (float) $addon->pivot->price,
                                'billing_cycle_override' => $addon->pivot->billing_cycle_override ?? null,
                            ];
                        })->values() // Reset keys after filter
                    ];
                })
            ];
        });

        // Determine default billing cycle from default plan
        $defaultPlan = $this->getDefaultPlan($plans);
        $defaultBillingCycle = null;
        
        if ($defaultPlan && count($defaultPlan['pricing_tiers']) > 0) {
            $firstTier = collect($defaultPlan['pricing_tiers'])->first();
            // Use the cycle ID as the default key. Handle null/0 as 'onetime' to match billing_tiers keys.
            $defaultBillingCycle = $firstTier['billing_cycle'] ?: 'onetime';
        }

        $billingTiers = $this->getBillingTiers($plans);

        // Prepare Frontend Configuration
        // This decouples the JS/View from knowing that "3" means "Monthly" or "2" means "Weekly"
        // It provides a map of available cycles for this product.
        $productConfig = [
            'cycles' => [],
            'labels' => [
                'buyNow' => __('shop.Buy Now'),
                'subscribe' => __('shop.Subscribe Now'),
            ],
            'constants' => [
                 'CYCLE_ONETIME' => 'onetime', // Just a marker
                 'TYPE_SUBSCRIPTION' => getConstant('BILLING_SUBSCRIPTION'),
                 'TYPE_ONETIME' => getConstant('BILLING_ONETIME'),
            ]
        ];

        foreach($billingTiers as $cycleId => $tier) {
            $productConfig['cycles'][$cycleId] = [
                'id' => $cycleId,
                'label' => $tier['billing_cycle_label'],
                'slug' => strtolower(Str::slug($tier['billing_cycle_label'])) // Still useful for CSS classes if needed
            ];
        }

        $data = [
            'plans' => $plans,
            'product_type' => $this->getProductType($plans),
            'default_plan' => $defaultPlan,
            'default_billing_cycle' => $defaultBillingCycle,
            'has_multiple_plans' => $plans->count() > 1,
            'billing_tiers' => $billingTiers,
            'product_config' => $productConfig,
        ];

        // Add comprehensive add-on mappings
        $addonData = $this->getAvailableAddons($data);
        $data['available_addons'] = $addonData['available_addons'];
        $data['addons_by_tier'] = $addonData['addons_by_tier'];
        $data['tier_id_map'] = $this->getTierIdMap($data);

        return $data;
    }

    /**
     * Determine the product type based on plans structure
     *
     * @param \Illuminate\Support\Collection $plans
     * @return string 'subscription', 'multi-plan', or 'single-plan'
     */
    public function getProductType($plans)
    {
        // Check if any plan has subscription billing
        $subscriptionType = getConstant('BILLING_SUBSCRIPTION'); // Typically 2

        $hasSubscription = $plans->contains(function($plan) use ($subscriptionType) {
            // Check if billing_type is subscription (2)
            if ($plan['billing_type'] == $subscriptionType) {
                return true;
            }
            
            // Or check if any tier has a subscription billing_cycle (> 1 and not null)
            // One-time is usually null or 1 depending on implementation, but standard check:
            return $plan['pricing_tiers']->contains(function($tier) {
                // If it has a valid billing cycle > 0 (Daily=1, Weekly=2...) it is a sub
                // Wait, daily is 1. One Time might be distinct.
                // Based on constants, BILLING_CYCLE_DAILY = 1.
                // So if it has ANY billing cycle ID, it is a subscription cycle?
                // Or is OneTime cycle null?
                // The tiers seem to come from pricing_tiers table where billing_cycle is an ID.
                return !empty($tier['billing_cycle']);
            });
        });

        if ($hasSubscription) {
            return 'subscription';
        }

        if ($plans->count() > 1) {
            return 'multi-plan';
        }

        return 'single-plan';
    }

    /**
     * Get the default plan or first plan as fallback
     *
     * @param \Illuminate\Support\Collection $plans
     * @return array|null
     */
    public function getDefaultPlan($plans)
    {
        // Find plan marked as default
        $defaultPlan = $plans->firstWhere('is_default', true);
        
        // Fallback to first plan if no default
        return $defaultPlan ?? $plans->first();
    }

    /**
     * Group pricing tiers by billing cycle for easy access
     * Returns tiers organized by Cycle ID (not label slug) for robustness
     *
     * @param \Illuminate\Support\Collection $plans
     * @return array
     */
    public function getBillingTiers($plans)
    {
        $allCycles = collect();

        foreach ($plans as $plan) {
            if (!isset($plan['pricing_tiers'])) {
                continue;
            }

            foreach ($plan['pricing_tiers'] as $tier) {
                // Use Cycle ID as the key.
                // For one-time products, billing_cycle might be null.
                $cycleId = $tier['billing_cycle'] ?: 'onetime';
                
                if (!$allCycles->has($cycleId)) {
                    $allCycles->put($cycleId, $tier);
                }
            }
        }
        
        // Sort keys: 'onetime' should be first, then numeric IDs
        return $allCycles->sortKeysUsing(function($key1, $key2) {
            // Prioritize 'onetime'
            if ($key1 === 'onetime') return -1;
            if ($key2 === 'onetime') return 1;
            
            // Standard comparison for others
            return $key1 <=> $key2;
        });
    }

    /**
     * Get all tiers for a specific plan by billing cycle
     *
     * @param array $plan
     * @return array
     */
    public function getTiersForPlan($plan)
    {
        if (!isset($plan['pricing_tiers'])) {
            return [];
        }

        $tiers = collect($plan['pricing_tiers']);

        // Since we are now using generic cycles, this helper might be less relevant for specific "weekly" keys
        // But for backward compatibility or direct access, we can map by ID.
        return $tiers->mapWithKeys(function($tier) {
            return [$tier['billing_cycle'] => $tier];
        });
    }

    /**
     * Get comprehensive add-on data with tier-specific pricing and availability
     * Creates a complete mapping of all add-ons across all tiers
     *
     * @param array $pricingData Pricing data from preparePricingData
     * @return array Contains 'available_addons' and 'addons_by_tier' mappings
     */
    public function getAvailableAddons($pricingData)
    {
        $allAddons = [];  // Use array instead of Collection for modification
        $tierMap = [];
        
        // Collect all add-ons from all plans and tiers
        foreach ($pricingData['plans'] as $plan) {
            foreach ($plan['pricing_tiers'] as $tier) {
                foreach ($tier['addons'] as $addon) {
                    $addonId = $addon['id'];
                    
                    // Initialize addon if not already in array
                    if (!isset($allAddons[$addonId])) {
                        $allAddons[$addonId] = [
                            'id' => $addon['id'],
                            'name' => $addon['name'],
                            'description' => $addon['description'],
                            'tier_pricing' => [],
                        ];
                    }
                    
                    // Store tier-specific pricing (now works because $allAddons is array)
                    $allAddons[$addonId]['tier_pricing'][$tier['id']] = [
                        'price' => $addon['price'],
                        'billing_cycle_override' => $addon['billing_cycle_override'],
                        'billing_cycle_label' => $addon['billing_cycle_override'] 
                            ? getConstantLabel('billing_cycle', $addon['billing_cycle_override'])
                            : $tier['billing_cycle_label'],
                    ];
                    
                    // Build tier -> addon mapping for quick lookups
                    if (!isset($tierMap[$tier['id']])) {
                        $tierMap[$tier['id']] = [];
                    }
                    if (!in_array($addonId, $tierMap[$tier['id']])) {
                        $tierMap[$tier['id']][] = $addonId;
                    }
                }
            }
        }
        
        return [
            'available_addons' => $allAddons,
            'addons_by_tier' => $tierMap,
        ];
    }

    /**
     * Create tier ID mapping for JavaScript lookups
     * Maps billing cycle IDs to tier IDs
     *
     * @param array $pricingData
     * @return array
     */
    public function getTierIdMap($pricingData)
    {
        $map = [];
        
        if (isset($pricingData['billing_tiers'])) {
            // $cycle is now the ID (int) or 'onetime'
            foreach ($pricingData['billing_tiers'] as $cycle => $tier) {
                if ($tier) {
                    $map[$cycle] = $tier['id'];
                }
            }
        }
        
        return $map;
    }
}
