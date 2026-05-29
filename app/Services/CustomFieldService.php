<?php

namespace App\Services;

use App\Models\OrderCustomField;
use App\Models\OrderItem;
use App\Models\PricingTier;
use App\Models\Product;
use Illuminate\Support\Collection;

class CustomFieldService
{
    /**
     * Given a collection of cart items, return field definitions keyed by cart rowId.
     * Only rows that belong to products with custom fields are included.
     *
     * @param  Collection  $cartItems
     * @return array<string, array{product_name: string, fields: array}>
     */
    public function getFieldsForCart(Collection $cartItems): array
    {
        $result = [];

        foreach ($cartItems as $rowId => $item) {
            $model = $item->model;

            if (!$model) {
                continue;
            }

            // Explicitly eager-load the full chain so product meta is available.
            // $item->model returns a fresh instance with no relationships loaded;
            // lazy-loading through plan→product→meta is unreliable here.
            if ($model instanceof PricingTier) {
                $model->loadMissing('plan.product.meta');
            } elseif ($model instanceof Product) {
                $model->loadMissing('meta');
            }

            $product = $this->resolveProduct($model);

            if (!$product || !$product->hasCheckoutFields()) {
                continue;
            }

            $result[$rowId] = [
                'product_name' => $product->name,
                'fields'       => $product->getCheckoutFields(),
            ];
        }

        return $result;
    }

    /**
     * Build an initialised (empty) value map for the Vue frontend,
     * keyed by rowId → fieldName → ''.
     */
    public function getInitialValues(array $fieldDefs): array
    {
        $init = [];

        foreach ($fieldDefs as $rowId => $group) {
            $init[$rowId] = [];
            foreach ($group['fields'] as $field) {
                $init[$rowId][$field['name']] = '';
            }
        }

        return $init;
    }

    /**
     * Build Laravel validation rules for all custom fields in the cart.
     * Keys follow the pattern: custom_fields.{rowId}.{field_name}
     */
    public function buildValidationRules(array $fieldDefs): array
    {
        $rules = [];

        foreach ($fieldDefs as $rowId => $group) {
            foreach ($group['fields'] as $field) {
                $key = "custom_fields.{$rowId}.{$field['name']}";
                $rules[$key] = $this->rulesForField($field);
            }
        }

        return $rules;
    }

    /**
     * Persist submitted custom field values for a given order item.
     */
    public function saveFieldValues(OrderItem $orderItem, array $values, array $fieldDefs): void
    {
        foreach ($fieldDefs as $field) {
            $name  = $field['name'];
            $value = $values[$name] ?? null;

            // Normalise checkbox booleans to a storable string
            if ($field['type'] === 'checkbox') {
                $value = $value ? '1' : '0';
            }

            OrderCustomField::updateOrCreate(
                ['order_item_id' => $orderItem->id, 'field_name' => $name],
                ['field_value'   => $value]
            );
        }
    }

    /**
     * Return saved custom field values for an order item as ['field_name' => 'value'].
     */
    public function getValuesForOrderItem(OrderItem $orderItem): array
    {
        return $orderItem->customFields->pluck('field_value', 'field_name')->toArray();
    }

    // -------------------------------------------------------------------------

    private function resolveProduct($model): ?Product
    {
        if (!$model) {
            return null;
        }

        if ($model instanceof PricingTier) {
            return $model->plan?->product ?? null;
        }

        if ($model instanceof Product) {
            return $model;
        }

        return null;
    }

    private function rulesForField(array $field): array
    {
        $rules = [];

        $required = !empty($field['required']);
        $rules[]  = $required ? 'required' : 'nullable';

        switch ($field['type']) {
            case 'email':
                $rules[] = 'string';
                $rules[] = 'email';
                $rules[] = 'max:255';
                break;

            case 'url':
                $rules[] = 'string';
                $rules[] = 'url';
                $rules[] = 'max:255';
                break;

            case 'number':
                $rules[] = 'numeric';
                if (isset($field['validation']['min'])) {
                    $rules[] = 'min:' . $field['validation']['min'];
                }
                if (isset($field['validation']['max'])) {
                    $rules[] = 'max:' . $field['validation']['max'];
                }
                break;

            case 'select':
            case 'radio':
                if (!empty($field['options'])) {
                    $values  = array_column($field['options'], 'value');
                    $rules[] = 'in:' . implode(',', $values);
                }
                break;

            case 'checkbox':
                // Override — checkboxes are always nullable booleans
                array_shift($rules);
                $rules = ['nullable', 'boolean'];
                break;

            case 'textarea':
                $rules[] = 'string';
                if (isset($field['validation']['max_length'])) {
                    $rules[] = 'max:' . $field['validation']['max_length'];
                }
                break;

            default: // text
                $rules[] = 'string';
                if (isset($field['validation']['min_length'])) {
                    $rules[] = 'min:' . $field['validation']['min_length'];
                }
                if (isset($field['validation']['max_length'])) {
                    $rules[] = 'max:' . $field['validation']['max_length'];
                }
                if (!empty($field['validation']['regex'])) {
                    $rules[] = 'regex:/' . $field['validation']['regex'] . '/';
                }
                break;
        }

        return $rules;
    }
}
