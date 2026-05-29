<?php

namespace App\Support;

use App\Contracts\PricingModelContract;
use App\Models\PricingTier;

/**
 * PricingModelRegistry
 *
 * Singleton that holds all registered pricing model handlers. Core registers
 * 'fixed' on boot. Modules register their own models via
 * AbstractModuleServiceProvider::registerPricingModel().
 *
 * Resolving:
 *   app(PricingModelRegistry::class)->resolve('per_seat')
 *
 * Listing all registered models (for admin dropdowns):
 *   app(PricingModelRegistry::class)->all()
 *   // returns ['fixed' => 'Fixed', 'per_seat' => 'Per Seat', ...]
 */
class PricingModelRegistry
{
    /** @var array<string, PricingModelContract> */
    private array $handlers = [];

    /**
     * Register a pricing model handler.
     * Overwrites any previously registered handler with the same key.
     */
    public function register(PricingModelContract $handler): void
    {
        $this->handlers[$handler->key()] = $handler;
    }

    /**
     * Resolve a handler by key.
     * Falls back to 'fixed' if the key is unknown (e.g. module was disabled).
     */
    public function resolve(string $key): PricingModelContract
    {
        return $this->handlers[$key] ?? $this->handlers['fixed'];
    }

    /**
     * Return all registered models as key → label pairs.
     * Useful for populating admin UI dropdowns.
     *
     * @return array<string, string>
     */
    public function all(): array
    {
        $map = [];
        foreach ($this->handlers as $key => $handler) {
            $map[$key] = $handler->label();
        }
        return $map;
    }

    /**
     * Check whether a model key is registered.
     */
    public function has(string $key): bool
    {
        return isset($this->handlers[$key]);
    }
}
