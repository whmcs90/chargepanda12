<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pages')->insert([
            [
                'title' => 'Terms of Service',
                'content' => '<h1>Terms of Service</h1>
                              <p>Welcome to our <strong>Terms of Service</strong> page. We value your privacy and user experience. Please review the sections below:</p>
                              <ul>
                                  <li><a href="#usage">Usage Guidelines</a></li>
                                  <li><a href="#limitations">Limitations of Liability</a></li>
                                  <li><a href="#disclaimer">Disclaimer</a></li>
                              </ul>
                              <h2 id="usage">Usage Guidelines</h2>
                              <p>By using our platform, you agree to abide by our <strong>Terms of Service</strong>.</p>
                              <h2 id="limitations">Limitations of Liability</h2>
                              <p>We are not liable for any damages that may occur while using our platform.</p>
                              <h2 id="disclaimer">Disclaimer</h2>
                              <p>All content is provided "as is" without warranties of any kind.</p>',
                'slug' => 'terms-of-service',
                'meta_title' => 'Terms of Service',
                'meta_description' => 'Understand the terms and conditions of using our platform.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Privacy Policy',
                'content' => '<h1>Privacy Policy</h1>
                              <p>Your privacy is important to us. We collect personal data only for necessary purposes. Please review the following sections:</p>
                              <ul>
                                  <li><a href="#data-collection">Data Collection</a></li>
                                  <li><a href="#data-use">Data Usage</a></li>
                                  <li><a href="#security">Data Security</a></li>
                              </ul>
                              <h2 id="data-collection">Data Collection</h2>
                              <p>We collect data when you visit our site, including your IP address, browser information, and activity on the site.</p>
                              <h2 id="data-use">Data Usage</h2>
                              <p>Your data is used for improving user experience and personalizing content.</p>
                              <h2 id="security">Data Security</h2>
                              <p>We employ industry-standard security measures to protect your personal information.</p>',
                'slug' => 'privacy-policy',
                'meta_title' => 'Privacy Policy',
                'meta_description' => 'Learn how we handle and protect your privacy.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Refund Policy',
                'content' => '<h1>Refund Policy</h1>
                              <p>If you are not satisfied with your purchase, you can request a refund under the following conditions:</p>
                              <ul>
                                  <li><a href="#request-process">Refund Request Process</a></li>
                                  <li><a href="#eligibility">Refund Eligibility</a></li>
                              </ul>
                              <h2 id="request-process">Refund Request Process</h2>
                              <p>To request a refund, please contact our support team within 30 days of purchase.</p>
                              <h2 id="eligibility">Refund Eligibility</h2>
                              <p>Refunds are available only if the product is unused and in original condition.</p>',
                'slug' => 'refund-policy',
                'meta_title' => 'Refund Policy',
                'meta_description' => 'Learn about the conditions and process for requesting a refund.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Contact',
                'content' => '<h1>Contact Us</h1>
                              <p>If you have any questions, concerns, or feedback, feel free to reach out to us.</p>
                              <ul>
                                  <li><a href="#email">Email</a></li>
                                  <li><a href="#phone">Phone</a></li>
                                  <li><a href="#address">Office Address</a></li>
                              </ul>
                              <h2 id="email">Email</h2>
                              <p>You can reach us by email at <a href="mailto:info@example.com">info@example.com</a>.</p>
                              <h2 id="phone">Phone</h2>
                              <p>Call us at +1234567890.</p>
                              <h2 id="address">Office Address</h2>
                              <p>Our office is located at 1234 Example St, City, Country.</p>',
                'slug' => 'contact',
                'meta_title' => 'Contact Us',
                'meta_description' => 'Get in touch with us for any inquiries or support.',
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
