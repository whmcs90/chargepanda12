<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * One-time data migration: copy existing plan.features JSON bullet points
 * into the plan_entitlements table as display-only rows.
 *
 * Before this migration, plan features were stored as a JSON array of text
 * strings on the plans table (e.g. ["Priority Support", "Up to 5 users"]).
 * The new system stores them as structured entitlement rows so they serve
 * both display and machine-enforcement purposes.
 *
 * Rules:
 *   - Only migrates plans that have a non-empty features array.
 *   - Skips any label that already has an entitlement row on the same plan
 *     (idempotent — safe to run multiple times).
 *   - Sets value = NULL (unlimited / display-included) and is_visible = true.
 *   - Derives a snake_case key from the label (truncated to 100 chars).
 *     If the derived key would conflict with an existing key on the same plan,
 *     a numeric suffix is appended (_2, _3, …).
 *   - Does NOT clear the features column — it is kept as a fallback until
 *     a future release explicitly removes it.
 */
return new class extends Migration
{
    public function up(): void
    {
        $plans = DB::table('plans')
            ->whereNotNull('features')
            ->where('features', '!=', '[]')
            ->where('features', '!=', '')
            ->get(['id', 'features']);

        $now = now();

        foreach ($plans as $plan) {
            $features = json_decode($plan->features, true);

            if (! is_array($features) || empty($features)) {
                continue;
            }

            // Existing entitlement keys and labels for this plan.
            $existing = DB::table('plan_entitlements')
                ->where('plan_id', $plan->id)
                ->get(['key', 'label']);

            $existingLabels = $existing->pluck('label')->map(fn ($l) => strtolower(trim($l ?? '')))->all();
            $existingKeys   = $existing->pluck('key')->all();

            foreach ($features as $feature) {
                $label = trim((string) $feature);
                if ($label === '') {
                    continue;
                }

                // Skip if a row with this label already exists (case-insensitive).
                if (in_array(strtolower($label), $existingLabels, true)) {
                    continue;
                }

                // Derive a unique snake_case key.
                $baseKey = Str::snake(Str::ascii($label));
                $baseKey = preg_replace('/[^a-z0-9_]/', '_', $baseKey);
                $baseKey = preg_replace('/_+/', '_', trim($baseKey, '_'));
                $baseKey = substr($baseKey ?: 'feature', 0, 95);

                $key    = $baseKey;
                $suffix = 2;
                while (in_array($key, $existingKeys, true)) {
                    $key = $baseKey . '_' . $suffix++;
                }

                DB::table('plan_entitlements')->insert([
                    'plan_id'    => $plan->id,
                    'key'        => $key,
                    'value'      => null,
                    'label'      => $label,
                    'is_visible' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Track newly inserted key/label so subsequent items in the same
                // plan's features array don't collide.
                $existingKeys[]   = $key;
                $existingLabels[] = strtolower($label);
            }
        }
    }

    public function down(): void
    {
        // Cannot safely reverse — we don't know which entitlement rows were
        // created by this migration vs. added manually afterward.
        // The features column was never cleared, so data is not lost.
    }
};
