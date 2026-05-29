<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * FaqSeeder
 *
 * Seeds 4–5 realistic FAQs per product.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            'Simple Ebook Download' => [
                ['question' => 'Is the ebook DRM-protected?', 'answer' => 'No. Our ebook is completely DRM-free. Once purchased, you can read it on any device — Kindle, iPad, desktop PDF readers, or print it out.'],
                ['question' => 'Do I get access to future editions?', 'answer' => 'Yes! If we publish an updated edition, you\'ll receive a free download link via email tied to your original purchase.'],
                ['question' => 'What formats are included?', 'answer' => 'Your download includes a high-resolution PDF and a DRM-free EPUB compatible with all major e-readers.'],
                ['question' => 'Can I share the ebook with colleagues?', 'answer' => 'Your purchase is for personal use. If your team needs access, we offer bulk licensing — please contact support for pricing.'],
            ],
            'Variable Server Software' => [
                ['question' => 'How many domains does the Personal License cover?', 'answer' => 'The Personal License covers 1 production domain. You can manage your registered domains from Account → Licenses in your dashboard.'],
                ['question' => 'What happens when my 1-year license expires?', 'answer' => 'After expiry, the software continues to work but you will no longer receive updates or security patches. You can renew at a discounted rate from your account.'],
                ['question' => 'Does the Professional License include staging environments?', 'answer' => 'Yes. The Professional License allows up to 5 domains, including staging and development subdomains — they all count toward your 5-domain limit.'],
                ['question' => 'What does the 6-month support policy cover?', 'answer' => 'Priority email support, bug fix patches, and access to all minor releases (e.g., v2.0.x) during your support period. Major version upgrades may be sold separately.'],
                ['question' => 'Can I transfer my license to a new domain?', 'answer' => 'Yes! You can update your registered domain at any time from Account → Licenses → Manage Domains. There is no fee for domain transfers.'],
            ],
            'SaaS Project Manager' => [
                ['question' => 'Can I change my billing cycle after subscribing?', 'answer' => 'Yes. You can switch between Monthly and Yearly billing from your subscription settings. If you switch to Yearly, we\'ll pro-rate any remaining monthly balance as credit.'],
                ['question' => 'What happens after my 14-day free trial ends?', 'answer' => 'You\'ll receive a reminder email 3 days before your trial ends. If you\'ve added a payment method, you\'ll be billed automatically. Otherwise, access will be paused until payment is confirmed.'],
                ['question' => 'Is there a limit on team members for the Starter plan?', 'answer' => 'The Starter Plan supports up to 5 users. If you need more, upgrade to the Agency Plan which includes unlimited users.'],
                ['question' => 'Can I cancel my subscription at any time?', 'answer' => 'Absolutely. You can cancel from Subscriptions → Cancel in your account. You\'ll retain access until the end of your current billing period — no partial refunds.'],
                ['question' => 'Do you offer a refund if I\'m not satisfied?', 'answer' => 'We offer a 7-day money-back guarantee on your first subscription payment. Contact support within 7 days of your first charge and we\'ll process a full refund.'],
            ],
        ];

        foreach ($faqs as $productName => $productFaqs) {
            $product = Product::where('name', $productName)->first();
            if (!$product) continue;

            foreach ($productFaqs as $faq) {
                $product->faqs()->create([
                    'question' => $faq['question'],
                    'answer'   => $faq['answer'],
                ]);
            }
        }
    }
}
