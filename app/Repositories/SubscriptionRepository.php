<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRepository
{
    public function __construct(Subscription $subscription)
    {
        $this->model = $subscription;
    }

    public function all()
    {
        return $this->model->latest('id')->get();
    }

    public function paginate($perPage)
    {
        return $this->model->latest('id')->paginate($perPage);
    }

    public function filter($searchTerm, $status, $userId, $perPage)
    {
        $query = $this->model->newQuery();

        if ($searchTerm) {
            $query->where('name', 'LIKE', '%' . $searchTerm . '%');
        }

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->paginate($perPage);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }
    public function create(array $attributes)
    {
        return $this->model->create($attributes);
    }

    public function addAddon(Subscription $subscription, array $itemData): Model
    {
        return $subscription->addons()->create($itemData);
    }

//    public function create($userId, $orderId, $pricingTier, $trialActive, $trialStartDate, $trialEndDate, $nextBillingDate)
//    {
//        // Create a new subscription entry
//        return $this->subscription->create([
//            'user_id' => $userId,
//            'order_id' => $orderId,
//            'product_id' => $pricingTier->product->id,
//            'plan_id' => $pricingTier->plan->id,
//            'pricing_tier_id' => $pricingTier->id,
//            'status' => $trialActive ? Constant::getConstant('SUBSCRIPTION_STATUS_TRIAL') : Constant::getConstant('SUBSCRIPTION_STATUS_INACTIVE'),
//            'start_date' => Carbon::now(),
//            'end_date' => null,
//            'next_billing_date' => $nextBillingDate,
//            'billing_cycle' => $pricingTier->billing_cycle,
//            'billing_cycle_count' => 0,
//            'trial_active' => $trialActive,
//            'trial_start_date' => $trialStartDate,
//            'trial_end_date' => $trialEndDate,
//        ]);
//    }

    public function getById($subscriptionId)
    {
        return Subscription::find($subscriptionId);
    }

    public function save($subscription)
    {
        $subscription->save();
    }

    public function getOrderBySubscription($subscriptionId, $orderId, $userId)
    {
        return Order::where('id', $orderId)->where('user_id', $userId)->where('subscription_id', $subscriptionId)->first();
    }

    public function getOrderByEncryptIdAndSub($subscriptionId, $orderId, $userId)
    {
        $orderId = decryptId($orderId);
        return Order::where('id', $orderId)->where('user_id', $userId)->where('subscription_id', $subscriptionId)->first();
    }

    public function getOrderBySubscriptionAdmin($subscriptionId, $orderId)
    {
        return Order::where('id', $orderId)->where('subscription_id', $subscriptionId)->first();
    }
}
