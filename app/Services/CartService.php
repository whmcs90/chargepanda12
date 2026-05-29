<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Services;

use App\Models\Addon;
use App\Models\Plan;
use App\Models\PricingTier;
use App\Models\Product;
use App\Models\Tax;
use App\Support\PricingModelRegistry;
use Gloudemans\Shoppingcart\Cart;
use Gloudemans\Shoppingcart\CartItem;
use Illuminate\Support\Collection;
use phpDocumentor\Reflection\Types\Parent_;

/**
 * Description of CartService
 *
 * @author rk
 */
class CartService extends Cart
{
    public function refresh()
    {
        if ( \Auth::check() ) {
            $user       = \Auth::user();
            $state_id = $user->billing_state ?? null;
            $country_id = $user->billing_country->id ?? null;

            $this->updateTax($country_id, $state_id);
        }
    }

    /**
     * @param PricingTier $model
     * @param int $seatCount  Number of seats (only relevant for per_seat pricing model).
     * @return CartItem
     */
    public function addToCart(PricingTier $model, int $seatCount = 1): CartItem
    {
        $trialAvailable   = $model->trial_available;
        $isOneTime        = $model->billing_type == getConstant('BILLING_ONETIME');
        $setupFee         = $model->setup_fee ?? 0.00;
        $name             = $model->product->name . ' &mdash; ' . $model->plan->name;
        $pricingModel     = $model->pricing_model ?? 'fixed';

        $billingCycleLabel = !$isOneTime
            ? getConstantLabel('billing_cycle', $model->billing_cycle)
            : null;

        $handler    = app(PricingModelRegistry::class)->resolve($pricingModel);
        $qty        = $handler->cartQty($model, $seatCount);
        $price      = $handler->cartUnitPrice($model, $trialAvailable);
        $priceLabel = $handler->cartPriceLabel($model, $trialAvailable, $billingCycleLabel);

        $afterTrialPriceLabel = $trialAvailable
            ? ch_format_price($model->price) . ($billingCycleLabel ? ' / ' . $billingCycleLabel : '')
            : null;

        $cartItem = parent::add($model->id.'_pt', $name, $qty, $price, array_merge([
            'type'            => 'pricing_tier',
            'model'           => $model,
            'pricing_model'   => $pricingModel,
            'price_label'     => $priceLabel,
            'trial_available' => $trialAvailable,
            'trial_period_info' => $trialAvailable ? $model->trial_duration . ' ' . getConstantLabel('trial_duration_unit', $model->trial_duration_unit) : null,
            'after_trial_price' => $trialAvailable ? $model->price : null,
            'after_trial_price_label' => $afterTrialPriceLabel,
        ], $handler->extraCartOptions($model, $qty)))->associate($model);

        if ($setupFee > 0) {
            parent::add($model->id . '_setup', $name . ' Setup Fee', 1, $setupFee, [
                'type' => 'setup_fee',
                'price_label' => ch_format_price($setupFee)
            ]);
        }

        foreach ($model->addons as $addon) {
            $addonPrice = $trialAvailable ? 0.00 : $addon->price;
            $addonSetupFee = $addon->setup_fee ?? 0.00;
            $addonName = $addon->name;

            $addonPriceLabel = $trialAvailable
                ? 'Free'
                : ch_format_price($addonPrice) . ($billingCycleLabel ? ' / ' . $billingCycleLabel : '');

            $addonAfterTrialPriceLabel = $trialAvailable
                ? ch_format_price($addon->price) . ($billingCycleLabel ? ' / ' . $billingCycleLabel : '')
                : null;

            parent::add($addon->id.'_addon', $addonName, 1, $addonPrice, [
                'type' => 'addon',
                'model' => $addon,
                'price_label' => $addonPriceLabel,
                'trial_available' => $trialAvailable,
                'trial_period_info' => $trialAvailable ? $model->trial_duration . ' ' . getConstantLabel('trial_duration_unit', $model->trial_duration_unit) : null,
                'after_trial_price' => $trialAvailable ? $addon->price : null,
                'after_trial_price_label' => $addonAfterTrialPriceLabel
            ])->associate($addon);

            if ($addonSetupFee > 0) {
                parent::add($addon->id . '_setup', $addonName . ' Setup Fee', 1, $addonSetupFee, [
                    'type' => 'setup_fee',
                    'price_label' => ch_format_price($addonSetupFee)
                ]);
            }
        }

        return $cartItem;
    }

    public function getSetupFeesTotal(): float
    {
        return $this->getCartItems()->sum(function ($item) {
            return $item->options['setup_fee'] ?? 0.00;
        });
    }

    public function getSetupFeesTotalFormatted(): string
    {
        return ch_format_price($this->getSetupFeesTotal());
    }

    public function getCartType(): int
    {
        $item = $this->getCartItems()->first();
        if ($item->model->plan->billing_type == getConstant('BILLING_ONETIME')) {
            return getConstant('BILLING_ONETIME');
        }

        return getConstant('BILLING_SUBSCRIPTION');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getCartItems() : Collection
    {
        return parent::content();
    }

    /**
     * @param string $rowId
     *
     * @throws ProductInCartNotFoundException
     */
    public function removeToCart(string $rowId)
    {
        parent::remove($rowId);
    }

    /**
     * Count the items in the cart
     *
     * @return int
     */
    public function countItems() : int
    {
        return parent::count();
    }

    /**
     * Get the subtotal of all the items in the cart
     *
     * @param int $decimals
     * @return float
     */
    public function getSetupFees(): float
    {
        return $this->getCartItems()->sum(function ($item) {
            return $item->options['setup_fee'] ?? 0.00;
        });
    }

    public function getSubtotal(bool $formatted = true, int $decimals = 2)
    {
        $subtotal = parent::subtotal($decimals, '.', '');

        // Add setup fees to the subtotal
        $setupFees = $this->getSetupFees();
        $subtotal += $setupFees;

        if ($formatted) {
            return ch_format_price($subtotal);
        }
        return $subtotal;
    }

    public function getTotal($formatted = true)
    {
        $total = parent::total(2, '.', '');

        // Add setup fees to the total
//        $setupFees = $this->getSetupFees();
//        $total += $setupFees;

        if (session('discounted')) {
            $total -= session('discount_amount');

            return $formatted ? ch_format_price($total) : $total;
        }

        if ($formatted) {
            return ch_format_price($total);
        }

        return $total;
    }

    public function getTrialPeriodDays()
    {
        return $this->getCartItems()->filter(function ($item) {
            return $item->options['trial_available'];
        })->sum(function ($item) {
            return $item->model->trial_duration;
        });
    }

    public function getTrialPeriodLabel(): string
    {
        $trialDays = $this->getTrialPeriodDays();
        if ($trialDays === null) {
            return '';
        }

        $unit = $this->getCartItems()->first()->model->trial_duration_unit; // Assuming all items have the same unit
        $unitMapping = [
            1 => 'Day',
            2 => 'Week',
            3 => 'Month',
            4 => 'Year'
        ];

        $unitLabel = $unitMapping[$unit] ?? '';

        switch ($unit) {
            case 1:
                return $trialDays == 1 ? "1 $unitLabel" : "$trialDays {$unitLabel}s";
            case 2:
                $weeks = floor($trialDays / 7);
                return $weeks == 1 ? "1 $unitLabel" : "$weeks {$unitLabel}s";
            case 3:
                $months = floor($trialDays / 30);
                return $months == 1 ? "1 $unitLabel" : "$months {$unitLabel}s";
            case 4:
                $years = floor($trialDays / 365);
                return $years == 1 ? "1 $unitLabel" : "$years {$unitLabel}s";
            default:
                return '';
        }
    }

    // get billing cycle label
    public function getBillingCycleLabel()
    {
        $billingCycle = $this->getCartItems()->first()->model->billing_cycle;
        return getConstantLabel('billing_cycle', $billingCycle);
    }

    /**
     * @param string $rowId
     * @param int $quantity
     * @return CartItem
     */
    public function updateQuantityInCart(string $rowId, int $quantity) : CartItem
    {
        return parent::update($rowId, $quantity);
    }

    /**
     * Return the specific item in the cart
     *
     * @param string $rowId
     * @return \Gloudemans\Shoppingcart\CartItem
     */
    public function findItem(string $rowId) : CartItem
    {
        return parent::get($rowId);
    }

    /**
     * Returns the tax
     *
     * @param int $decimals
     * @return float
     */
    public function getTax($format = true, int $decimals = 2)
    {
        if (setting('taxes.enabled', 'no') == 'no' || parent::tax($decimals) == 0) {
            return 0;
        }

        if ($format) {
            return ch_format_price(parent::tax($decimals));
        }

        return parent::tax($decimals);
    }

    public function updateTax($country_id = null, $state_id = null)
    {
        // check if tax is enebaled.
        if (setting('taxes.enabled', 'no') == 'no') {
            return;
        }

        $tax_rate = 0;

        // Check if user is logged in.

        $tax_row = null;

        if ( ($country_id && $country_id != 0) && ($state_id && $state_id != 0) ) {
            $tax_row = Tax::where('state_id', $state_id)
                ->where('country_id', $country_id)
                ->where('country_wide', "0")
                ->first();

        }

        // check if tax row is still null and user has country selected.
        if (is_null($tax_row) && $country_id) {
            $tax_row = Tax::where('country_id', $country_id)
                    ->where('country_wide', "1")
                    ->first();

        }

        // check if admin has not setup the tax for
        // the current user country and state.
        if (!is_null($tax_row)) {
            $tax_rate = $tax_row->rate;
        } else {
            $tax_rate = setting('cart.tax', 0);
        }

        config()->set('cart.tax', $tax_rate);

        if ($this->countItems()) {
            foreach ( parent::content() as $row ) {
                parent::setTax($row->rowId, $tax_rate);
            }
        }
    }

    /**
     * @param Courier $courier
     * @return mixed
     */
    public function getShippingFee(Courier $courier)
    {
        return number_format($courier->cost, 2);
    }

    /**
     * Clear the cart content
     */
    public function clearCart()
    {
        session()->forget('discounted');
        session()->forget('discount_amount');
        session()->forget('coupon_code');
        session()->forget('coupon_id');
        session()->forget('on_subtotal');

        parent::destroy();
    }

    /**
     * @param Customer $customer
     * @param string $instance
     */
    public function saveCart(Customer $customer, $instance = 'default')
    {
        parent::instance($instance)->store($customer->email);
    }

    /**
     * @param Customer $customer
     * @param string $instance
     * @return Cart
     */
    public function openCart(Customer $customer, $instance = 'default')
    {
        parent::instance($instance)->restore($customer->email);
        return $this;
    }

    /**
     * @return Collection
     */
    public function getCartItemsTransformed(): Collection
    {
        return $this->getCartItems()->map(function ($item) {
            if ($item->options['type'] === 'plan') {
                $item->associate(Plan::class);
            } elseif ($item->options['type'] === 'product') {
                $item->associate(Product::class);
            } elseif (($item->options['type'] === 'addon')) {
                $item->associate(Addon::class);
            } elseif (($item->options['type'] === 'pricing_tier')) {
                $item->associate(PricingTier::class);
            }
            $item->priceFormatted = ch_format_price($item->price);
            return $item;
        });
    }

    public function getPricingTierItems(): Collection
    {
        return $this->getCartItems()->filter(function ($item) {
            return $item->options['type'] === 'pricing_tier';
        });
    }

    /**
     * @param $coupon
     */
    public function applyCouponCode($coupon)
    {
        if ($coupon->type == 1) {
            $cart_amount = $coupon->on_subtotal == 1 ? $this->subtotal() : $this->total();

            $discountAmount = round(($cart_amount / 100) * $coupon->amount, 2);
        } else {
            $discountAmount = $coupon->amount;
        }

        session()->put(['discounted' => true]);
        session()->put(['discount_amount' => $discountAmount]);
        session()->put(['coupon_code' => $coupon->code]);
        session()->put(['coupon_id' => $coupon->id]);
        session()->put(['on_subtotal' => $coupon->on_subtotal]);
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Session\SessionManager|\Illuminate\Session\Store|int|mixed
     */
    public function discountAmount($format=true)
    {
        if (session('discounted')) {
            return $format ? ch_format_price(session('discount_amount')) : session('discount_amount');
        }

        return 0;
    }

    public function destroy()
    {
        session()->forget('discounted');
        session()->forget('discount_amount');
        session()->forget('coupon_code');
        session()->forget('coupon_id');
        session()->forget('on_subtotal');

        parent::destroy();
    }

    public function hasSubscriptionItems($id = null): bool
    {
        foreach ($this->getCartItems() as $item) {
            $isSubscription = ($item->options['type'] == 'pricing_tier' && $item->model->plan->billing_type == getConstant('BILLING_SUBSCRIPTION'));

            // If no specific ID is provided, just check if any subscription item exists
            if ($isSubscription && is_null($id)) {
                return true;
            }

            // If an ID is provided, check if it matches the product, pricing tier, or addon ID
            if ($isSubscription && !is_null($id)) {
                if ($item->model->id == $id || (isset($item->model->plan) && $item->model->plan->id == $id)) {
                    return true;
                }
            }
        }
        return false;
    }

    public function hasOneTimeItems(): bool
    {
        foreach ($this->getCartItems() as $item) {
            if ($item->model->plan_id == getConstant('BILLING_ONETIME')) {
                return true;
            }
        }
        return false;
    }

    public function getOneTimeItems(): Collection
    {
        return $this->getCartItems()->filter(function ($item) {
            return $item->options['type'] != 'pricing_tier' || $item->model->plan->billing_type != getConstant('BILLING_SUBSCRIPTION');
        });
    }

    public function getSubscriptionItems(): Collection
    {
        return $this->getCartItems()->filter(function ($item) {
            return ($item->options['type'] == 'pricing_tier' && $item->model->plan->billing_type == getConstant('BILLING_SUBSCRIPTION')) ||
                ($item->options['type'] == 'addon' && $item->model->billing_type == getConstant('BILLING_SUBSCRIPTION'));
        });
    }

    public function getSubtotalByType($type, bool $formatted = true): string
    {
        $items = $type === getConstant('BILLING_ONETIME') ? $this->getOneTimeItems() : $this->getSubscriptionItems();
        $subtotal = $items->sum(function ($item) {
            return $item->price * $item->qty;
        });
        return $formatted ? ch_format_price($subtotal) : $subtotal;
    }

    public function getSubscriptionChargesFormatted(): string
    {
        $recurringItems = $this->getSubscriptionItems();
        $recurringCharges = [];

        foreach ($recurringItems as $item) {
            $billingCycle = getConstantLabel('billing_cycle', $item->model->billing_cycle);
            $price = $item->options['trial_available'] ? $item->model->price : $item->price;
            $recurringCharges[] = '' . ch_format_price($price) . " / $billingCycle";
        }

        return implode('<br> ', $recurringCharges);
    }

    public function getFutureSubscriptionCharges($item): ?string
    {
        $price = $item->model->price ?? null;
        $billingCycle = null;

        if ($item->options['type'] === 'pricing_tier') {
            $billingCycle = $item->model->billing_cycle;
        }

        if ($item->options['type'] === 'addon') {
            $billingCycle = $item->model->billing_cycle; // This uses the billingCycle() accessor -> pivot override
        }

        if (!$billingCycle || $price === null) {
            return null;
        }

        $billingLabel = getConstantLabel('billing_cycle', $billingCycle);
        return ch_format_price($price) . " / $billingLabel";
    }

    public function getSubscriptionCharges($item): string
    {
        $price = $item->options['trial_available'] ? 0.00 : $item->price;

        $billingCycle = null;

        if (
            $item->options['type'] === 'pricing_tier' &&
            isset($item->model->billing_cycle)
        ) {
            $billingCycle = $item->model->billing_cycle;
        }

        if (
            $item->options['type'] === 'addon' &&
            $item->model->pivot &&
            isset($item->model->pivot->billing_cycle_override)
        ) {
            $billingCycle = $item->model->pivot->billing_cycle_override;
        }

        $billingCycleLabel = $billingCycle ? getConstantLabel('billing_cycle', $billingCycle) : null;

        if ($item->options['trial_available']) {
            return $billingCycleLabel
                ? __('checkout.Free during trial') . " / {$billingCycleLabel}"
                : __('checkout.Free during trial');
        }

        return $billingCycleLabel
            ? ch_format_price($price) . " / {$billingCycleLabel}"
            : ch_format_price($price);
    }

    public function getFutureSubscriptionTax(): string
    {
        $recurringItems = $this->getSubscriptionItems();
        $totalTax = 0;

        foreach ($recurringItems as $item) {
            $price = $item->model->price;
            $tax = $price * (config('cart.tax') / 100);
            $totalTax += $tax;
        }

        return ch_format_price($totalTax);
    }

    public function getFutureTotal(): string
    {
        $futureCharges = $this->getFutureSubscriptionCharges();
        $futureTax = $this->getFutureSubscriptionTax();

        // Calculate the total by summing the charges and tax
        $total = 0;
        foreach ($this->getSubscriptionItems() as $item) {
            $total += $item->model->price;
        }
        $totalTax = $total * (config('cart.tax') / 100);
        $futureTotalIncludingTax = $total + $totalTax;

        return ch_format_price($futureTotalIncludingTax);
    }

}
