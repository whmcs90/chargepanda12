<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('language_phrases') || !Schema::hasTable('languages')) {
            return;
        }

        $phrases = [
            'shop' => [
                "What's Included" => "What's Included",
                'Reviews' => 'Reviews',
                'Buy Now' => 'Buy Now',
                'Subscribe Now' => 'Subscribe Now',
                'No reviews yet.' => 'No reviews yet.',
                'heading|Customer Reviews' => 'Customer Reviews',
                'heading|Technical Support & Updates' => 'Technical Support & Updates',
                'heading|Policy Details' => 'Policy Details',
                'heading|No products found' => 'No products found',
                'button|Create Support Ticket' => 'Create Support Ticket',
                'button|Purchase Now' => 'Purchase Now',
                'button|Subscribe Now' => 'Subscribe Now',
                'Free' => 'Free',
                '$0 today - billed monthly based on usage.' => '$0 today - billed monthly based on usage.',
            ],
            'checkout' => [
                'title|Payment Failed' => 'Payment Failed',
                'title|Order Cancelled' => 'Order Cancelled',
                'heading|Payment Failed' => 'Payment Failed',
                'heading|Order Cancelled' => 'Order Cancelled',
                'heading|Order Details' => 'Order Details',
                'heading|Order Items' => 'Order Items',
                'heading|Order Summary' => 'Order Summary',
                'heading|Order Summary Sent' => 'Order Summary Sent',
                'heading|Secure Checkout' => 'Secure Checkout',
                'button|Retry Payment' => 'Retry Payment',
                'button|Apply' => 'Apply',
                'button|Remove' => 'Remove',
                'button|Pay Now' => 'Pay Now',
                'button|Complete Order' => 'Complete Order',
                'button|Processing...' => 'Processing...',
                'heading|Free Order' => 'Free Order',
                'No payment method is required for this free order.' => 'No payment method is required for this free order.',
                "Unfortunately, we couldn't process your payment. Your card was not charged." => "Unfortunately, we couldn't process your payment. Your card was not charged.",
            ],
            'account' => [
                'No reviews yet' => 'No reviews yet',
                "You haven't submitted any reviews yet." => "You haven't submitted any reviews yet.",
            ],
            'subscription' => [
                'No subscriptions found' => 'No subscriptions found',
                "You don't have any active subscriptions." => "You don't have any active subscriptions.",
            ],
        ];

        $languages = DB::table('languages')->pluck('id');
        $namespaces = Schema::hasColumn('language_phrases', 'namespace')
            ? ['default', 'tailwind']
            : [null];

        foreach ($languages as $langId) {
            foreach ($namespaces as $namespace) {
                foreach ($phrases as $group => $groupPhrases) {
                    foreach ($groupPhrases as $key => $value) {
                        $where = [
                            'lang_id' => $langId,
                            'group' => $group,
                            'key' => $key,
                        ];

                        if ($namespace !== null) {
                            $where['namespace'] = $namespace;
                        }

                        DB::table('language_phrases')->updateOrInsert($where, [
                            'value' => $value,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]);
                    }
                }
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('language_phrases')) {
            return;
        }

        $keys = [
            'shop' => [
                "What's Included",
                'Reviews',
                'Buy Now',
                'Subscribe Now',
                'No reviews yet.',
                'heading|Customer Reviews',
                'heading|Technical Support & Updates',
                'heading|Policy Details',
                'heading|No products found',
                'button|Create Support Ticket',
                'button|Purchase Now',
                'button|Subscribe Now',
                '$0 today - billed monthly based on usage.',
            ],
            'checkout' => [
                'title|Payment Failed',
                'title|Order Cancelled',
                'heading|Payment Failed',
                'heading|Order Cancelled',
                'heading|Order Details',
                'heading|Order Items',
                'heading|Order Summary',
                'heading|Order Summary Sent',
                'heading|Secure Checkout',
                'button|Retry Payment',
                'button|Apply',
                'button|Remove',
                'button|Pay Now',
                'button|Complete Order',
                'button|Processing...',
                "Unfortunately, we couldn't process your payment. Your card was not charged.",
            ],
            'account' => [
                'No reviews yet',
                "You haven't submitted any reviews yet.",
            ],
            'subscription' => [
                'No subscriptions found',
                "You don't have any active subscriptions.",
            ],
        ];

        foreach ($keys as $group => $groupKeys) {
            DB::table('language_phrases')
                ->where('group', $group)
                ->whereIn('key', $groupKeys)
                ->delete();
        }
    }
};
