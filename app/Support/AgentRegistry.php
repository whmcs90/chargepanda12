<?php

namespace App\Support;

use App\Contracts\AgentContract;
use App\Models\PricingTier;
use App\Models\User;

/**
 * AgentRegistry
 *
 * Singleton that holds all registered AI agents.
 *
 * Modules register their agents in ModuleServiceProvider::boot() via
 * AbstractModuleServiceProvider::registerAgent(MyAgent::class).
 *
 * Usage:
 *   app(AgentRegistry::class)->resolve('seo-keyword-research');
 *   app(AgentRegistry::class)->all();
 *   app(AgentRegistry::class)->allByCategory();
 */
class AgentRegistry
{
    /**
     * Map of slug → fully-qualified class name.
     *
     * @var array<string, class-string<AgentContract>>
     */
    private array $agents = [];

    // -------------------------------------------------------------------------
    // Registration
    // -------------------------------------------------------------------------

    /**
     * Register an agent class.
     *
     * Instantiates the class once to read its slug. Throws if the slug is
     * already taken by another registered agent.
     *
     * @param  class-string<AgentContract>  $agentClass
     * @throws \InvalidArgumentException
     */
    public function register(string $agentClass): void
    {
        if (! is_a($agentClass, AgentContract::class, true)) {
            throw new \InvalidArgumentException(
                "[AgentRegistry] {$agentClass} must implement " . AgentContract::class . '.'
            );
        }

        /** @var AgentContract $instance */
        $instance = new $agentClass();
        $slug     = $instance->slug();

        if (isset($this->agents[$slug])) {
            throw new \InvalidArgumentException(
                "[AgentRegistry] Duplicate agent slug '{$slug}' — already registered by {$this->agents[$slug]}."
            );
        }

        $this->agents[$slug] = $agentClass;
    }

    // -------------------------------------------------------------------------
    // Resolution
    // -------------------------------------------------------------------------

    /**
     * Resolve a fresh agent instance by slug.
     *
     * @throws \RuntimeException if the slug is not registered
     */
    public function resolve(string $slug): AgentContract
    {
        if (! isset($this->agents[$slug])) {
            throw new \RuntimeException(
                "[AgentRegistry] Agent with slug '{$slug}' is not registered."
            );
        }

        return new $this->agents[$slug]();
    }

    // -------------------------------------------------------------------------
    // Inspection
    // -------------------------------------------------------------------------

    /**
     * Whether a slug has been registered.
     */
    public function has(string $slug): bool
    {
        return isset($this->agents[$slug]);
    }

    /**
     * All registered agent instances, keyed by slug.
     *
     * @return array<string, AgentContract>
     */
    public function all(): array
    {
        $instances = [];

        foreach ($this->agents as $slug => $class) {
            $instances[$slug] = new $class();
        }

        return $instances;
    }

    /**
     * All registered agents grouped by category.
     *
     * @return array<string, AgentContract[]>
     */
    public function allByCategory(): array
    {
        $grouped = [];

        foreach ($this->all() as $agent) {
            $grouped[$agent->category()][] = $agent;
        }

        ksort($grouped);

        return $grouped;
    }

    /**
     * Agents accessible to a given user based on their active plan entitlements.
     *
     * An agent is accessible when:
     *   - The user has an active subscription, AND
     *   - A PlanEntitlement row for agent->planKey() exists on the plan
     *     with a non-falsy value (not '0', not 'false', not empty string).
     *
     * A null entitlement value means unlimited/allowed.
     * A missing entitlement row means denied.
     *
     * Falls back to returning all agents if the PlanEntitlement model or
     * Subscription model is unavailable (e.g. during testing without DB).
     *
     * @return array<string, AgentContract>
     */
    public function forUser(User $user): array
    {
        $all = $this->all();

        try {
            $subscription = $user->subscriptions()
                ->whereIn('status', [
                    getConstant('SUBSCRIPTION_STATUS_ACTIVE'),
                    getConstant('SUBSCRIPTION_STATUS_TRIAL'),
                ])
                ->latest()
                ->first();

            if (! $subscription) {
                return [];
            }

            // Subscriptions link to a PricingTier via the polymorphic purchasable
            // relationship. There is no direct plan_id column on subscriptions.
            $planId = $subscription->plan_id
                ?? ($subscription->purchasable instanceof \App\Models\PricingTier
                    ? $subscription->purchasable->plan_id
                    : null);

            if (! $planId) {
                // Active subscription but can't determine plan → allow all.
                return $all;
            }

            $entitlements = \App\Models\PlanEntitlement::where('plan_id', $planId)
                ->pluck('value', 'key');

            return array_filter($all, function (AgentContract $agent) use ($entitlements) {
                $key   = $agent->planKey();
                $value = $entitlements->get($key);

                // Row missing → denied
                if ($value === null && ! $entitlements->has($key)) {
                    return false;
                }

                // Row present but explicitly false-y → denied
                if (in_array($value, ['0', 'false', ''], true)) {
                    return false;
                }

                // Row present (null = unlimited, 'true' or any positive value) → allowed
                return true;
            });
        } catch (\Throwable) {
            return $all;
        }
    }

    /**
     * Return all registered class names keyed by slug (for serialisation/inspection).
     *
     * @return array<string, class-string<AgentContract>>
     */
    public function classes(): array
    {
        return $this->agents;
    }
}
