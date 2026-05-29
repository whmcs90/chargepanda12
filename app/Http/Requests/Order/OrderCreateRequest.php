<?php

namespace App\Http\Requests\Order;

use App\Models\PricingTier;
use App\Models\Product;
use App\Services\CustomFieldService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $emailRule = [
            auth()->check() ? 'nullable' : 'required',
            'string',
            'email',
            'max:255',
        ];

        $emailRule[] = auth()->check()
            ? Rule::unique('users', 'email')->ignore(auth()->id())
            : Rule::unique('users', 'email');

        $rules = [
            'payment_method' => $this->isFreeCart() ? 'nullable|string' : 'required|string',
            'billing.first_name' => 'required|string|max:255',
            'billing.last_name' => 'required|string|max:255',
            'billing.company_name' => 'nullable|string|max:255',
            'billing.address' => 'required|string|max:255',
            'billing.city' => 'required|string|max:255',
            'billing.zip' => 'required|string|regex:/^[\pL\s\pM\pN_-]+$/u|max:50',
            'billing.phone_number' => 'nullable|string|max:15',
            'billing.email' => $emailRule,
            'billing.password' => auth()->check() ? 'nullable' : 'required|string|min:8|confirmed',
            'billing.password_confirmation' => auth()->check() ? 'nullable' : 'required|string',
            'billing.country_id' => ['required', Rule::exists('countries', 'id')],
            'billing.state_id' => ['required', Rule::exists('states', 'id')],
            'razorpay_payment_id' => 'required_if:payment_method,razorpay|string|max:255',
            'razorpay_order_id' => 'required_if:payment_method,razorpay|string|max:255',
            'razorpay_signature' => 'required_if:payment_method,razorpay|string|max:255',
        ];

        // Dynamically inject validation rules for product-specific checkout fields
        $customFieldRules = $this->buildCustomFieldRules();
        if (!empty($customFieldRules)) {
            $rules = array_merge($rules, $customFieldRules);
        }

        return $rules;
    }

    private function isFreeCart(): bool
    {
        try {
            $total = (float) Cart::total(2, '.', '');

            if (session('discounted')) {
                $total -= (float) session('discount_amount');
            }

            return $total <= 0;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Map validation keys to human-readable attribute names.
     * Turns "custom_fields.{rowId}.domain_name" → "Domain Name" in error messages.
     */
    public function attributes(): array
    {
        $attrs = [];

        try {
            foreach (Cart::content() as $rowId => $item) {
                $product = null;

                if ($item->model instanceof PricingTier) {
                    $item->model->loadMissing('plan.product.meta');
                    $product = $item->model->plan?->product;
                } elseif ($item->model instanceof Product) {
                    $item->model->loadMissing('meta');
                    $product = $item->model;
                }

                if ($product && $product->hasCheckoutFields()) {
                    foreach ($product->getCheckoutFields() as $field) {
                        $key         = "custom_fields.{$rowId}.{$field['name']}";
                        $attrs[$key] = $field['label'] ?? ucwords(str_replace('_', ' ', $field['name']));
                    }
                }
            }
        } catch (\Throwable $e) {
            // Never break checkout
        }

        return $attrs;
    }

    private function buildCustomFieldRules(): array
    {
        try {
            $cartItems = Cart::content();

            if ($cartItems->isEmpty()) {
                return [];
            }

            $fieldDefs = [];

            foreach ($cartItems as $rowId => $item) {
                $product = null;

                if ($item->model instanceof PricingTier) {
                    $item->model->loadMissing('plan.product.meta');
                    $product = $item->model->plan?->product;
                } elseif ($item->model instanceof Product) {
                    $item->model->loadMissing('meta');
                    $product = $item->model;
                }

                if ($product && $product->hasCheckoutFields()) {
                    $fieldDefs[$rowId] = [
                        'product_name' => $product->name,
                        'fields'       => $product->getCheckoutFields(),
                    ];
                }
            }

            if (empty($fieldDefs)) {
                return [];
            }

            return app(CustomFieldService::class)->buildValidationRules($fieldDefs);
        } catch (\Throwable $e) {
            // Never block checkout due to dynamic rule failures
            return [];
        }
    }
}
