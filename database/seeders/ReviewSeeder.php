<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * ReviewSeeder
 *
 * Seeds 3–4 realistic reviews per product, pulling from demo customers
 * who have completed orders. Reviews are linked to both the product and an order.
 */
class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::whereHas('roles', fn($q) => $q->where('id', 1))->value('id') ?? 1;

        $reviews = [
            'Simple Ebook Download' => [
                [
                    'rating' => 5,
                    'title'  => 'Exactly what I needed',
                    'review' => 'Concise, well-structured, and packed with actionable insights. Downloaded and read it in one sitting. Highly recommended for anyone starting out.',
                ],
                [
                    'rating' => 4,
                    'title'  => 'Great value for money',
                    'review' => 'The PDF quality is excellent and the EPUB worked perfectly on my Kindle. A few sections could go deeper, but overall very satisfied.',
                ],
                [
                    'rating' => 5,
                    'title'  => 'DRM-free is a huge plus',
                    'review' => 'Finally a publisher that respects buyers. No DRM, clean formatting, and instant delivery. Will buy again.',
                ],
            ],
            'Variable Server Software' => [
                [
                    'rating' => 5,
                    'title'  => 'Rock solid, excellent support',
                    'review' => 'We\'ve been running Variable Server Software on production for 3 months. Zero issues. The support team responded within hours when we had a configuration question.',
                ],
                [
                    'rating' => 4,
                    'title'  => 'Great product, installation was smooth',
                    'review' => 'The versioned download system is fantastic — I can always roll back if needed. Deducting one star only because the documentation for advanced configs could be expanded.',
                ],
                [
                    'rating' => 5,
                    'title'  => 'Worth every penny',
                    'review' => 'Professional license gives us 5 domains. We run dev, staging, and 3 client sites under one license. Incredible value. Support policy renewal worked exactly as described.',
                ],
                [
                    'rating' => 4,
                    'title'  => 'Solid software with great licensing model',
                    'review' => 'The license key system is seamless and the domain management from the dashboard is very intuitive. Would love to see more frequent update releases.',
                ],
            ],
            'SaaS Project Manager' => [
                [
                    'rating' => 5,
                    'title'  => 'Transformed how our team collaborates',
                    'review' => 'After 2 months on the Agency plan, our project turnaround time has improved by 30%. The unlimited users feature is a game changer for our 25-person agency.',
                ],
                [
                    'rating' => 4,
                    'title'  => 'Strong product, trial made it easy to commit',
                    'review' => 'The 14-day trial let us properly evaluate before committing. Billing is transparent — no surprise charges. Looking forward to the API access coming in the next release.',
                ],
                [
                    'rating' => 5,
                    'title'  => 'Best subscription tool at this price point',
                    'review' => 'Switched from a competitor and the migration was painless. The Dedicated IP addon was easy to set up. Highly recommend the Yearly plan for the savings.',
                ],
            ],
        ];

        foreach ($reviews as $productName => $productReviews) {
            $product = Product::where('name', $productName)->first();
            if (!$product) continue;

            // Find completed orders for this product's pricing tiers
            $planIds = $product->plans()->pluck('id');
            $tierIds = \App\Models\PricingTier::whereIn('plan_id', $planIds)->pluck('id');

            $orders = Order::where('status', 1)
                ->whereHas('items', fn($q) => $q->whereIn('purchasable_id', $tierIds)->where('purchasable_type', \App\Models\PricingTier::class))
                ->get();

            $orderIndex = 0;
            foreach ($productReviews as $reviewData) {
                // Rotate through available orders
                $order = $orders->count() > 0 ? $orders[$orderIndex % $orders->count()] : null;
                $orderIndex++;

                $userId = $order?->user_id ?? User::whereHas('roles', fn($q) => $q->where('id', 2))->where('id', '!=', $adminId)->inRandomOrder()->value('id');
                if (!$userId) continue;

                Review::create([
                    'user_id'    => $userId,
                    'product_id' => $product->id,
                    'order_id'   => $order?->id,
                    'plan_id'    => $planIds->first(),
                    'rating'     => $reviewData['rating'],
                    'feedback'   => "<b>" . $reviewData['title'] . "</b><br>" . $reviewData['review'],
                    'created_at' => Carbon::now()->subDays(rand(1, 30)),
                ]);
            }
        }
    }
}
