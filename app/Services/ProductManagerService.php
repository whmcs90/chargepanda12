<?php

namespace App\Services;

use App\Models\Media;
use App\Models\Plan;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductManagerService
{
    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            // 1. Create Product
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category_id' => $data['category_id'],
                'product_type' => $data['product_type'] ?? 'simple',
                'user_id' => auth()->id(),
                'status' => $data['status'] ?? 0,
                'features' => $data['features'] ?? null, // Save versioning/support flags
            ]);

            $planMap = []; // Maps Frontend Index => Backend Plan ID
            $planTierMap = []; // Maps Plan ID => [Pricing Tier IDs]

            // 2. Create Plans & Pricing Tiers
            if (isset($data['plans']) && is_array($data['plans'])) {
                foreach ($data['plans'] as $index => $planData) {
                    $plan = $product->plans()->create([
                        'name' => $planData['name'],
                        'description' => $planData['description'] ?? null,
                        'billing_type' => $planData['billing_type'] ?? getConstant('BILLING_ONETIME'), // Default One-time
                        'is_default' => $planData['is_default'] ?? false,
                        'is_licensable' => $planData['is_licensable'] ?? false,
                        'license_validity' => $planData['license_validity'] ?? null,
                        'license_validity_duration' => $planData['license_duration'] ?? null,
                        'license_validity_unit' => $planData['license_duration_unit'] ?? null,
                        'features' => $planData['features'] ?? [],
                        'daily_download_limit' => isset($planData['daily_download_limit']) && $planData['daily_download_limit'] > 0
                            ? (int) $planData['daily_download_limit']
                            : null,
                    ]);

                    $planMap[$index] = $plan->id;
                    $planTierMap[$plan->id] = [];

                    // Sync Entitlements (only when explicitly included in payload)
                    if (array_key_exists('entitlements', $planData)) {
                        $this->syncEntitlements($plan, $planData['entitlements']);
                    }

                    // Create Pricing Tiers
                    if (isset($planData['pricing_tiers']) && is_array($planData['pricing_tiers'])) {
                        foreach ($planData['pricing_tiers'] as $tierData) {
                            $tier = $plan->pricingTiers()->create([
                                'tier_name'          => $tierData['tier_name'] ?? null,
                                'price'              => $tierData['price'],
                                'setup_fee'          => $tierData['setup_fee'] ?? 0,
                                'billing_type'       => $planData['billing_type'] ?? getConstant('BILLING_ONETIME'),
                                'is_default'         => $tierData['is_default'] ?? false,
                                'billing_cycle'      => $tierData['billing_cycle'] ?? null,
                                'billing_cycle_count'=> $tierData['billing_cycle_count'] ?? null,
                                'trial_available'    => $tierData['trial_available'] ?? false,
                                'trial_duration'     => $tierData['trial_duration'] ?? null,
                                'trial_duration_unit'=> $tierData['trial_duration_unit'] ?? null,
                                'pricing_model'      => $tierData['pricing_model'] ?? 'fixed',
                                'per_unit_amount'    => $tierData['per_unit_amount'] ?? null,
                            ]);
                            $planTierMap[$plan->id][] = $tier;
                        }
                    }
                }
            }

            // 3. Create Addons
            if (isset($data['addons']) && is_array($data['addons'])) {
                foreach ($data['addons'] as $addonData) {
                    $addon = $product->addons()->create([
                        'name' => $addonData['name'],
                        'description' => $addonData['description'] ?? null,
                        'billing_type' => $addonData['billing_type'] ?? getConstant('BILLING_ONETIME'),
                    ]);

                    // Build a tier-id => price map from per-plan overrides
                    $tierPriceMap = $this->buildTierPriceMap($addonData['pricing'] ?? [], $planMap, $planTierMap);

                    // Attach to Plans
                    if (isset($addonData['plan_indexes']) && is_array($addonData['plan_indexes'])) {
                        $planIdsToAttach = [];
                        foreach ($addonData['plan_indexes'] as $pIndex) {
                            if (isset($planMap[$pIndex])) {
                                $planId = $planMap[$pIndex];
                                $planIdsToAttach[] = $planId;

                                if (isset($planTierMap[$planId])) {
                                    $tierSyncData = [];
                                    foreach ($planTierMap[$planId] as $tier) {
                                        $tierSyncData[$tier->id] = [
                                            'price' => $tierPriceMap[$tier->id] ?? ($addonData['price'] ?? 0),
                                            'billing_cycle_override' => null,
                                        ];
                                    }
                                    if (!empty($tierSyncData)) {
                                        $addon->pricingTiers()->attach($tierSyncData);
                                    }
                                }
                            }
                        }
                        $addon->plans()->attach($planIdsToAttach);
                    }

                    // Global price row (pricing_tier_id = null)
                    if (isset($addonData['price'])) {
                        DB::table('addon_pricing_tier')->insert([
                            'addon_id' => $addon->id,
                            'pricing_tier_id' => null,
                            'price' => $addonData['price'],
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            // 4. Sync Bundle Products (when bundle feature flag is enabled)
            if (!empty($data['features']['bundle'])) {
                foreach ($data['plans'] as $index => $planData) {
                    if (!isset($planMap[$index])) {
                        continue;
                    }
                    $plan = Plan::find($planMap[$index]);
                    $plan->bundleProducts()->sync($planData['bundle_product_ids'] ?? []);
                }
            }

            // 6. Create Product Files (Releases)
            if (isset($data['files']) && is_array($data['files'])) {
                foreach ($data['files'] as $fileData) {
                    $productFile = \App\Models\ProductFile::create([
                        'product_id' => $product->id,
                        'version' => array_key_exists('version', $fileData) ? $fileData['version'] : 'v1.0',
                        'changelog' => $fileData['changelog'] ?? null,
                        'is_global' => $fileData['is_global'] ?? false,
                    ]);

                    // Attach Media
                    if (isset($fileData['product_files']) && is_array($fileData['product_files'])) {
                        foreach ($fileData['product_files'] as $f) {
                            if (isset($f['media_id'])) {
                                try {
                                    // Verify media exists before attaching
                                    $media = Media::find($f['media_id']);
                                    if ($media) {
                                        $productFile->attachMedia($media, 'product_files');
                                    }
                                } catch (\Exception $e) {
                                    \Log::error('Failed to attach media: ' . $e->getMessage());
                                }
                            }
                        }
                    }

                    // Attach to Plans
                    if (isset($fileData['plan_indexes']) && is_array($fileData['plan_indexes'])) {
                        $planIdsToAttach = [];
                        foreach ($fileData['plan_indexes'] as $pIndex) {
                            if (isset($planMap[$pIndex])) {
                                $planIdsToAttach[] = $planMap[$pIndex];
                            }
                        }
                        $productFile->plans()->attach($planIdsToAttach, ['access_level' => 'default']);
                    }

                    // Note: Actual file media attachment will be handled by a separate upload controller
                    // that links media items to this ProductFile record.
                }
            }

            // 7. Create Support Policy
            if (isset($data['support_policy'])) {
                $product->supportPolicy()->create([
                    'enabled' => $data['support_policy']['enabled'] ?? false,
                    'support_duration' => $data['support_policy']['support_duration'] ?? 12,
                    'support_duration_unit' => $data['support_policy']['support_duration_unit'] ?? 1, // Months
                    'support_description' => $data['support_policy']['support_description'] ?? null,
                    'discount_type' => $data['support_policy']['discount_type'] ?? null,
                    'discount_value' => $data['support_policy']['discount_value'] ?? null,
                ]);
            }

            // 8. Attach Gallery Images (uploaded during create, before product existed)
            if (isset($data['media_ids']) && is_array($data['media_ids'])) {
                foreach ($data['media_ids'] as $mediaId) {
                    $media = Media::find($mediaId);
                    if ($media) {
                        $product->attachMedia($media, ['gallery']);
                    }
                }
            }

            // 9. Save SEO Meta (and checkout_fields)
            if (isset($data['meta']) && is_array($data['meta'])) {
                foreach ($data['meta'] as $key => $value) {
                    $serialised = is_array($value) ? json_encode($value) : $value;
                    if (!empty($serialised)) {
                        $product->meta()->create(['key' => $key, 'value' => $serialised]);
                    }
                }
            }

            return $product;
        });
    }
    public function getProductForEdit($id)
    {
        $product = Product::with([
            'plans.pricingTiers',
            'plans.entitlements',
            'plans.bundleProducts',
            'addons.plans',
            'addons.pricingTiers',
            'files.plans',
            'supportPolicy',
            'meta',
        ])->findOrFail($id);

        // Transform for Frontend
        $transformed = [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'category_id' => $product->category_id,
            'status' => $product->status,
            'product_type' => $product->product_type,
            'features' => $product->features ?? [],
            
            // Transform Plans
            'plans' => $product->plans->map(function ($plan) {
                return [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'description' => $plan->description,
                    'billing_type' => $plan->billing_type,
                    'is_default' => (bool)$plan->is_default,
                    'is_licensable' => (bool)$plan->is_licensable,
                    'license_validity' => $plan->license_validity,
                    'license_duration' => $plan->license_validity_duration, // Map DB column to FE field
                    'license_duration_unit' => $plan->license_validity_unit,
                    'features' => $plan->features ?? [],
                    'entitlements' => $plan->entitlements->map(fn ($e) => [
                        'id'         => $e->id,
                        'key'        => $e->key,
                        'value'      => $e->value,
                        'label'      => $e->label,
                        'is_visible' => (bool) $e->is_visible,
                    ])->toArray(),
                    'daily_download_limit' => $plan->daily_download_limit,
                    'bundle_product_ids' => $plan->bundleProducts->pluck('id')->toArray(),
                    'pricing_tiers' => $plan->pricingTiers->map(function ($tier) {
                        return [
                            'id'                  => $tier->id,
                            'tier_name'           => $tier->tier_name,
                            'price'               => $tier->price,
                            'setup_fee'           => $tier->setup_fee,
                            'billing_type'        => $tier->billing_type,
                            'billing_cycle'       => $tier->billing_cycle,
                            'billing_cycle_count' => $tier->billing_cycle_count,
                            'trial_available'     => (bool) $tier->trial_available,
                            'trial_duration'      => $tier->trial_duration,
                            'trial_duration_unit' => $tier->trial_duration_unit,
                            'is_default'          => (bool) $tier->is_default,
                            'pricing_model'       => $tier->pricing_model ?? 'fixed',
                            'per_unit_amount'     => $tier->per_unit_amount,
                        ];
                    })
                ];
            }),

            // Transform Addons
            'addons' => $product->addons->map(function ($addon) {
                 $price = 0;
                 $pricing = DB::table('addon_pricing_tier')
                    ->where('addon_id', $addon->id)
                    ->whereNull('pricing_tier_id')
                    ->first();

                 if ($pricing) {
                     $price = $pricing->price;
                 }

                 // Build per-plan per-billing-cycle price map for frontend planOverrides reconstruction
                 $planPricing = [];
                 $tierPrices = DB::table('addon_pricing_tier')
                    ->join('pricing_tiers', 'addon_pricing_tier.pricing_tier_id', '=', 'pricing_tiers.id')
                    ->where('addon_pricing_tier.addon_id', $addon->id)
                    ->whereNotNull('addon_pricing_tier.pricing_tier_id')
                    ->whereNotNull('pricing_tiers.billing_cycle')
                    ->select('pricing_tiers.plan_id', 'pricing_tiers.billing_cycle', 'addon_pricing_tier.price')
                    ->get();

                 foreach ($tierPrices as $row) {
                     if (!isset($planPricing[$row->plan_id])) {
                         $planPricing[$row->plan_id] = [];
                     }
                     $planPricing[$row->plan_id][$row->billing_cycle] = $row->price;
                 }

                return [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'description' => $addon->description,
                    'price' => $price,
                    'billing_type' => $addon->billing_type,
                    'plan_ids' => $addon->plans->pluck('id')->toArray(),
                    'plan_pricing' => $planPricing,
                ];
            }),

            // Transform Files
            'files' => $product->files->map(function ($file) {
                return [
                    'id' => $file->id,
                    'version' => $file->version,
                    'changelog' => $file->changelog,
                    'is_global' => (bool)$file->is_global,
                    'released_at' => $file->released_at ? $file->released_at->format('Y-m-d') : now()->format('Y-m-d'),
                    'plan_ids' => $file->plans->pluck('id')->toArray(),
                    // Media handling would go here, retrieving URLs for attached media
                    'product_files' => $file->getMedia('product_files')->map(function($media) {
                        return [
                            'id' => $media->id, // Add ID for tracking
                            'name' => $media->name, // Plank Mediable appends 'name'
                            'size' => $media->ReadableSize, // Plank Mediable appends 'ReadableSize'
                            // We need a way to identify existing media vs new uploads in frontend
                            'existing' => true 
                        ];
                    })
                ];
            }),
            
            // Transform Support Policy
            'support_policy' => $product->supportPolicy ? [
                'enabled' => (bool)$product->supportPolicy->enabled,
                'support_duration' => $product->supportPolicy->support_duration,
                'support_duration_unit' => $product->supportPolicy->support_duration_unit,
                'support_description' => $product->supportPolicy->support_description,
                'discount_type' => $product->supportPolicy->discount_type,
                'discount_value' => $product->supportPolicy->discount_value,
            ] : null,

            // Transform Meta
            'meta' => $product->meta->pluck('value', 'key')->toArray(),
        ];

        return $transformed;
    }

    public function updateProduct($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $product = Product::findOrFail($id);
            
            // 1. Update Product Details
            $product->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'category_id' => $data['category_id'],
                'product_type' => $data['product_type'] ?? 'simple',
                'status' => $data['status'] ?? 0,
                'features' => $data['features'] ?? null,
            ]);

            // 2. Sync Plans (Strategy: Delete & Recreate or Intelligent Sync?)
            // For simplicity and correctness with the complex nested structure (pricing tiers, etc.), 
            // a "Soft Sync" (Delete missing, Update existing, Create new) is best.
            // However, to avoid ID churn and breaking relations (orders/licenses), we must try to update existing records where possible.
            // But implementing full recursive sync is complex.
            // Given this is a refactor, let's try a robust "Wipe and Recreate" for sub-entities IF we are sure no critical foreign keys (like orders) block it.
            // BUT: Orders link to PLANS and PRICING TIERS. We CANNOT delete them if they have orders.
            // So we MUST update existing records.

            // --- PLAN SYNC STRATEGY ---
            $incomingPlans = collect($data['plans'] ?? []);
            $existingPlans = $product->plans;

            // map Frontend Index -> Backend ID (for addons/files linkage)
            $planMap = []; 
            // map Plan ID -> [Tier IDs]
            $planTierMap = [];

            foreach ($incomingPlans as $index => $planData) {
                // Check if existing ID is provided and valid
                $plan = null;
                $dailyDownloadLimit = isset($planData['daily_download_limit']) && $planData['daily_download_limit'] > 0
                    ? (int) $planData['daily_download_limit']
                    : null;

                if (!empty($planData['id']) && $existingPlans->contains('id', $planData['id'])) {
                    $plan = $existingPlans->firstWhere('id', $planData['id']);
                    $plan->update([
                        'name' => $planData['name'],
                        'description' => $planData['description'] ?? null,
                        'billing_type' => $planData['billing_type'],
                        'is_default' => $planData['is_default'] ?? false,
                        'is_licensable' => $planData['is_licensable'] ?? false,
                        'license_validity' => $planData['license_validity'] ?? null,
                        'license_validity_duration' => $planData['license_duration'] ?? null,
                        'license_validity_unit' => $planData['license_duration_unit'] ?? null,
                        'features' => $planData['features'] ?? [],
                        'daily_download_limit' => $dailyDownloadLimit,
                    ]);
                } else {
                    // Create New Plan
                    $plan = $product->plans()->create([
                        'name' => $planData['name'],
                        'description' => $planData['description'] ?? null,
                        'billing_type' => $planData['billing_type'],
                        'is_default' => $planData['is_default'] ?? false,
                        'is_licensable' => $planData['is_licensable'] ?? false,
                        'license_validity' => $planData['license_validity'] ?? null,
                        'license_validity_duration' => $planData['license_duration'] ?? null,
                        'license_validity_unit' => $planData['license_duration_unit'] ?? null,
                        'features' => $planData['features'] ?? [],
                        'daily_download_limit' => $dailyDownloadLimit,
                    ]);
                }
                
                $planMap[$index] = $plan->id;
                $planTierMap[$plan->id] = [];

                // Sync Entitlements
                $this->syncEntitlements($plan, $planData['entitlements'] ?? []);

                // Sync Pricing Tiers
                $incomingTiers = collect($planData['pricing_tiers'] ?? []);
                $existingTiers = $plan->pricingTiers;
                
                // Get IDs of incoming tiers to identify deletions
                $keptTierIds = [];

                foreach ($incomingTiers as $tierData) {
                    $tier = null;
                    if (!empty($tierData['id']) && $existingTiers->contains('id', $tierData['id'])) {
                        $tier = $existingTiers->firstWhere('id', $tierData['id']);
                        $tier->update([
                            'tier_name'           => $tierData['tier_name'] ?? null,
                            'price'               => $tierData['price'],
                            'setup_fee'           => $tierData['setup_fee'] ?? 0,
                            'billing_type'        => $tierData['billing_type'],
                            'billing_cycle'       => $tierData['billing_cycle'] ?? null,
                            'billing_cycle_count' => $tierData['billing_cycle_count'] ?? null,
                            'trial_available'     => $tierData['trial_available'] ?? false,
                            'trial_duration'      => $tierData['trial_duration'] ?? null,
                            'trial_duration_unit' => $tierData['trial_duration_unit'] ?? null,
                            'is_default'          => $tierData['is_default'] ?? false,
                            'pricing_model'       => $tierData['pricing_model'] ?? 'fixed',
                            'per_unit_amount'     => $tierData['per_unit_amount'] ?? null,
                        ]);
                    } else {
                        $tier = $plan->pricingTiers()->create([
                            'tier_name'           => $tierData['tier_name'] ?? null,
                            'price'               => $tierData['price'],
                            'setup_fee'           => $tierData['setup_fee'] ?? 0,
                            'billing_type'        => $tierData['billing_type'],
                            'billing_cycle'       => $tierData['billing_cycle'] ?? null,
                            'billing_cycle_count' => $tierData['billing_cycle_count'] ?? null,
                            'trial_available'     => $tierData['trial_available'] ?? false,
                            'trial_duration'      => $tierData['trial_duration'] ?? null,
                            'trial_duration_unit' => $tierData['trial_duration_unit'] ?? null,
                            'is_default'          => $tierData['is_default'] ?? false,
                            'pricing_model'       => $tierData['pricing_model'] ?? 'fixed',
                            'per_unit_amount'     => $tierData['per_unit_amount'] ?? null,
                        ]);
                    }
                    $keptTierIds[] = $tier->id;
                    $planTierMap[$plan->id][] = $tier;
                }
                
                // Delete removed tiers (soft delete if they have history? For now hard delete or catch exception)
                // We'll assume hard delete is OK if no constraint violation.
                $plan->pricingTiers()->whereNotIn('id', $keptTierIds)->delete();
            }
            
            // Delete removed Plans
            // Note: If a plan was removed from payload, we try to delete it.
            $keptPlanIds = array_values($planMap);
            $product->plans()->whereNotIn('id', $keptPlanIds)->delete();


            // 3. Sync Addons
            $incomingAddons = collect($data['addons'] ?? []);
            $existingAddons = $product->addons;
            $keptAddonIds = [];

            foreach ($incomingAddons as $addonData) {
                $addon = null;
                if (!empty($addonData['id']) && $existingAddons->contains('id', $addonData['id'])) {
                    $addon = $existingAddons->firstWhere('id', $addonData['id']);
                    $addon->update([
                        'name' => $addonData['name'],
                        'description' => $addonData['description'] ?? null,
                        'billing_type' => $addonData['billing_type'] ?? getConstant('BILLING_ONETIME'),
                    ]);
                } else {
                    $addon = $product->addons()->create([
                        'name' => $addonData['name'],
                        'description' => $addonData['description'] ?? null,
                        'billing_type' => $addonData['billing_type'] ?? getConstant('BILLING_ONETIME'),
                    ]);
                }
                $keptAddonIds[] = $addon->id;

                // Build a tier-id => price map from per-plan overrides
                $tierPriceMap = $this->buildTierPriceMap($addonData['pricing'] ?? [], $planMap, $planTierMap);

                // Sync Plans Attachment
                if (isset($addonData['plan_indexes']) && is_array($addonData['plan_indexes'])) {
                    $planIdsToAttach = [];
                    foreach ($addonData['plan_indexes'] as $pIndex) {
                        if (isset($planMap[$pIndex])) {
                            $planId = $planMap[$pIndex];
                            $planIdsToAttach[] = $planId;

                            // Detach existing per-tier rows for this plan, then re-attach with correct prices
                            $addon->pricingTiers()
                                ->wherePivot('pricing_tier_id', '!=', null)
                                ->whereHas('plan', fn ($q) => $q->where('id', $planId))
                                ->detach();

                            if (isset($planTierMap[$planId])) {
                                $tierSyncData = [];
                                foreach ($planTierMap[$planId] as $tier) {
                                    $tierSyncData[$tier->id] = [
                                        'price' => $tierPriceMap[$tier->id] ?? ($addonData['price'] ?? 0),
                                    ];
                                }
                                if (!empty($tierSyncData)) {
                                    $addon->pricingTiers()->attach($tierSyncData);
                                }
                            }
                        }
                    }
                    $addon->plans()->sync($planIdsToAttach);
                }

                // Update Global Price
                if (isset($addonData['price'])) {
                    DB::table('addon_pricing_tier')
                        ->where('addon_id', $addon->id)
                        ->whereNull('pricing_tier_id')
                        ->updateOrInsert(
                            ['addon_id' => $addon->id, 'pricing_tier_id' => null],
                            ['price' => $addonData['price'], 'updated_at' => now(), 'created_at' => now()]
                        );
                }
            }
            $product->addons()->whereNotIn('id', $keptAddonIds)->delete();


            // 4. Sync Files
            $incomingFiles = collect($data['files'] ?? []);
            $existingFiles = $product->files;
            $keptFileIds = [];

            foreach ($incomingFiles as $fileData) {
                 // Safely parse incoming release date
                 $releasedAt = now();
                 if (!empty($fileData['released_at'])) {
                     try {
                         // Parse the date (Carbon tries its best with various formats)
                         // If it's DD/MM/YYYY it might fail or parse wrong, but our frontend fix now sends YYYY-MM-DD
                         $releasedAt = \Carbon\Carbon::parse($fileData['released_at']);
                     } catch (\Exception $e) {
                         \Log::warning('Failed to parse release date: ' . $fileData['released_at'] . '. Defaulting to now.');
                         $releasedAt = now();
                     }
                 }

                 $file = null;
                 if (!empty($fileData['id']) && $existingFiles->contains('id', $fileData['id'])) {
                    $file = $existingFiles->firstWhere('id', $fileData['id']);
                    $file->update([
                        'version' => array_key_exists('version', $fileData) ? $fileData['version'] : 'v1.0',
                        'changelog' => $fileData['changelog'] ?? null,
                        'is_global' => $fileData['is_global'] ?? false,
                        'released_at' => $releasedAt,
                    ]);
                 } else {
                    $file = \App\Models\ProductFile::create([
                        'product_id' => $product->id,
                        'version' => array_key_exists('version', $fileData) ? $fileData['version'] : 'v1.0',
                        'changelog' => $fileData['changelog'] ?? null,
                        'is_global' => $fileData['is_global'] ?? false,
                        'released_at' => $releasedAt,
                    ]);
                 }
                $keptFileIds[] = $file->id;

                 // Attach Media (Smart Sync)
                 if (isset($fileData['product_files']) && is_array($fileData['product_files'])) {
                     $mediaIds = [];
                     foreach ($fileData['product_files'] as $f) {
                         if (isset($f['media_id'])) {
                             $mediaIds[] = $f['media_id'];
                         }
                     }
                     // Plank\Mediable provides syncMedia which cleanly handles detach/attach diffs
                     $mediaCollection = Media::whereIn('id', $mediaIds)->get();
                     $file->syncMedia($mediaCollection, 'product_files');
                 }
                 
                 // Sync Plans
                 if (isset($fileData['plan_indexes']) && is_array($fileData['plan_indexes'])) {
                     $planIdsToAttach = [];
                     foreach ($fileData['plan_indexes'] as $pIndex) {
                         if (isset($planMap[$pIndex])) {
                             $planIdsToAttach[] = $planMap[$pIndex];
                         }
                     }
                     $file->plans()->sync($planIdsToAttach);
                 }
            }
            $product->files()->whereNotIn('id', $keptFileIds)->delete();

            // 5. Sync Bundle Products (when bundle feature flag is enabled)
            if (!empty($data['features']['bundle'])) {
                foreach ($data['plans'] as $index => $planData) {
                    if (!isset($planMap[$index])) {
                        continue;
                    }
                    $plan = Plan::find($planMap[$index]);
                    $plan->bundleProducts()->sync($planData['bundle_product_ids'] ?? []);
                }
            }

            // 6. Sync Gallery Images
            // media_ids now contains ALL current gallery IDs (existing + new uploads, minus removed).
            // syncMedia replaces the 'gallery' collection so removals are honoured.
            if (isset($data['media_ids']) && is_array($data['media_ids'])) {
                $mediaCollection = Media::whereIn('id', $data['media_ids'])->get();
                $product->syncMedia($mediaCollection, ['gallery']);
            }

            // 7. Update Support Policy
            if (isset($data['support_policy'])) {
                if ($product->supportPolicy) {
                    $product->supportPolicy->update([
                        'enabled' => $data['support_policy']['enabled'] ?? false,
                        'support_duration' => $data['support_policy']['support_duration'] ?? 12,
                        'support_duration_unit' => $data['support_policy']['support_duration_unit'] ?? 1,
                        'support_description' => $data['support_policy']['support_description'] ?? null,
                        'discount_type' => $data['support_policy']['discount_type'] ?? null,
                        'discount_value' => $data['support_policy']['discount_value'] ?? null,
                    ]);
                } else {
                    $product->supportPolicy()->create([
                        'enabled' => $data['support_policy']['enabled'] ?? false,
                        'support_duration' => $data['support_policy']['support_duration'] ?? 12,
                        'support_duration_unit' => $data['support_policy']['support_duration_unit'] ?? 1,
                        'support_description' => $data['support_policy']['support_description'] ?? null,
                        'discount_type' => $data['support_policy']['discount_type'] ?? null,
                        'discount_value' => $data['support_policy']['discount_value'] ?? null,
                    ]);
                }
            }

            // Save SEO Meta (and checkout_fields)
            if (isset($data['meta']) && is_array($data['meta'])) {
                foreach ($data['meta'] as $key => $value) {
                    $serialised = is_array($value) ? json_encode($value) : ($value ?? '');
                    $product->meta()->updateOrCreate(
                        ['key' => $key],
                        ['value' => $serialised]
                    );
                }
            }

            return $product;
        });
    }

    /**
     * Build a pricing_tier_id => price map from the addon's per-plan override array.
     *
     * $pricing items: { plan_index, tier_index, price }
     * $planMap:    frontend plan index => DB plan ID
     * $planTierMap: DB plan ID => ordered array of tier Eloquent models
     */
    private function buildTierPriceMap(array $pricing, array $planMap, array $planTierMap): array
    {
        $map = [];
        foreach ($pricing as $override) {
            $pIdx  = $override['plan_index'] ?? null;
            $tIdx  = $override['tier_index'] ?? null;
            $price = $override['price']      ?? null;

            if ($pIdx === null || $tIdx === null || $price === null) {
                continue;
            }

            $planId = $planMap[$pIdx] ?? null;
            if (!$planId) {
                continue;
            }

            $tier = $planTierMap[$planId][$tIdx] ?? null;
            if (!$tier) {
                continue;
            }

            $map[$tier->id] = $price;
        }
        return $map;
    }

    /**
     * Sync plan_entitlements rows from the frontend payload for a given plan.
     *
     * Each item in $entitlements should have: key, value, label, is_visible.
     * Rows present in the DB but absent from the payload are deleted.
     * Rows without a key are skipped.
     */
    private function syncEntitlements(\App\Models\Plan $plan, array $entitlements): void
    {
        $keptIds = [];

        foreach ($entitlements as $data) {
            $key = trim($data['key'] ?? '');
            if ($key === '') {
                continue;
            }

            $ent = \App\Models\PlanEntitlement::updateOrCreate(
                ['plan_id' => $plan->id, 'key' => $key],
                [
                    'value'      => ($data['value'] === '' || $data['value'] === null) ? null : $data['value'],
                    'label'      => $data['label'] ?? null,
                    'is_visible' => $data['is_visible'] ?? true,
                ]
            );

            $keptIds[] = $ent->id;
        }

        $plan->entitlements()->whereNotIn('id', $keptIds)->delete();
    }
}
