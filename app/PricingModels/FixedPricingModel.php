<?php

namespace App\PricingModels;

use App\Contracts\PricingModelContract;
use App\Models\PricingTier;

/**
 * FixedPricingModel
 *
 * The default pricing model — a flat rate regardless of quantity.
 * This is the only model registered by core; all other models are
 * registered by modules.
 */
class FixedPricingModel implements PricingModelContract
{
    public function key(): string
    {
        return 'fixed';
    }

    public function label(): string
    {
        return 'Fixed';
    }

    public function calculatePrice(PricingTier $tier, int $quantity): float
    {
        return (float) $tier->price;
    }

    public function cartQty(PricingTier $tier, int $requestedQty): int
    {
        return 1;
    }

    public function cartUnitPrice(PricingTier $tier, bool $trialAvailable): float
    {
        return $trialAvailable ? 0.00 : (float) $tier->price;
    }

    public function cartPriceLabel(PricingTier $tier, bool $trialAvailable, ?string $billingCycleLabel): string
    {
        if ($trialAvailable) {
            return 'Free';
        }

        $formatted = ch_format_price((float) $tier->price);

        return $billingCycleLabel ? "{$formatted} / {$billingCycleLabel}" : $formatted;
    }

    public function extraCartOptions(PricingTier $tier, int $qty): array
    {
        return [];
    }

    public function adminLabel(): string
    {
        return 'Fixed Price — flat rate per billing cycle';
    }

    public function badgeLabel(): string
    {
        return '';
    }

    public function usesPerUnitAmount(): bool
    {
        return false;
    }

    public function perUnitLabel(): string
    {
        return '';
    }

    public function perUnitSuffix(): string
    {
        return '';
    }

    public function perUnitHelp(): string
    {
        return '';
    }

    public function checkoutDisplayZero(): bool
    {
        return false;
    }

    public function checkoutSuffix(float $perUnitAmount, ?string $billingCycleLabel): string
    {
        return $billingCycleLabel ? '/' . $billingCycleLabel : '';
    }
}
