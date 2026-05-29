<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * TicketSeeder (Improved)
 *
 * Creates 12 support tickets spread across demo customer users.
 * Each ticket has 1–3 threaded messages (customer opener + admin reply + optional follow-up).
 */
class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::whereHas('roles', fn($q) => $q->where('id', 1))->value('id') ?? 1;

        $customers = User::whereHas('roles', fn($q) => $q->where('id', 2))
            ->where('id', '!=', $adminId)
            ->get();

        if ($customers->isEmpty()) return;

        $ticketData = [
            [
                'subject'  => 'License key not working on my domain',
                'status'   => 'Open',
                'priority' => 'High',
                'category' => 1,
                'messages' => [
                    ['by' => 'customer', 'body' => "Hello, I purchased the Variable Server Software yesterday but the license key is not activating on my domain example.com. I keep getting an error: \"Domain not authorized\". Please help urgently."],
                    ['by' => 'admin',    'body' => "Hi, thank you for reaching out. I've checked your license and it looks like the domain wasn't registered in our system. I've updated it to example.com — please try again in a few minutes and let us know if it works."],
                    ['by' => 'customer', 'body' => "That worked! Thank you so much for the quick response. The license is now activated."],
                ],
            ],
            [
                'subject'  => 'How do I upgrade from Personal to Professional?',
                'status'   => 'Resolved',
                'priority' => 'Medium',
                'category' => 3,
                'messages' => [
                    ['by' => 'customer', 'body' => "I currently have the Personal License for Variable Server Software. I want to upgrade to Professional. Do you offer upgrade pricing?"],
                    ['by' => 'admin',    'body' => "Absolutely! You can upgrade at any time. We offer a pro-rated upgrade discount — you'll only pay the difference. Please visit the Billing section of your account and click 'Upgrade Plan'. The system will automatically calculate the upgrade cost."],
                ],
            ],
            [
                'subject'  => 'Billing charge appeared twice this month',
                'status'   => 'In Progress',
                'priority' => 'Critical',
                'category' => 2,
                'messages' => [
                    ['by' => 'customer', 'body' => "I was charged twice for my SaaS Project Manager subscription this month. Please investigate and refund the duplicate charge immediately."],
                    ['by' => 'admin',    'body' => "I sincerely apologize for this! I've escalated this to our billing team and placed a hold on further charges. Our team will process the refund within 2–3 business days. I'll keep you updated."],
                    ['by' => 'customer', 'body' => "Thank you for looking into this. Please let me know once it's resolved."],
                ],
            ],
            [
                'subject'  => 'SaaS trial cancellation — will I be charged?',
                'status'   => 'Resolved',
                'priority' => 'Low',
                'category' => 4,
                'messages' => [
                    ['by' => 'customer', 'body' => "I signed up for the 14-day Agency trial but I'd like to cancel before it ends. Will I be charged anything?"],
                    ['by' => 'admin',    'body' => "No worries at all! If you cancel before the trial ends, you will not be charged. You can cancel anytime from Subscriptions → Cancel in your account dashboard. Your access will continue until the trial expires."],
                ],
            ],
            [
                'subject'  => 'Download link for Variable Server Software not loading',
                'status'   => 'Open',
                'priority' => 'High',
                'category' => 1,
                'messages' => [
                    ['by' => 'customer', 'body' => "I'm trying to download v2.0.0 from my account but the download button just spins and nothing happens. Browser: Chrome on Windows 11."],
                    ['by' => 'admin',    'body' => "Thanks for reporting this. We're looking into it — there appears to be an issue with the CDN for that file version. In the meantime, I've emailed you a direct download link. Please check your inbox."],
                ],
            ],
            [
                'subject'  => 'Can I use the Professional license on a staging server?',
                'status'   => 'Resolved',
                'priority' => 'Low',
                'category' => 1,
                'messages' => [
                    ['by' => 'customer', 'body' => "Does the Professional license allow me to install on a staging.example.com subdomain in addition to my main domain?"],
                    ['by' => 'admin',    'body' => "Yes! The Professional License allows up to 5 domains including subdomains. Staging, development, and production environments all count separately toward that limit. You can manage your domains from Account → Licenses."],
                ],
            ],
            [
                'subject'  => 'Request for invoice for tax purposes',
                'status'   => 'Resolved',
                'priority' => 'Low',
                'category' => 2,
                'messages' => [
                    ['by' => 'customer', 'body' => "Could you please send me a formal invoice for all orders I placed this year? I need it for VAT filing."],
                    ['by' => 'admin',    'body' => "Of course! You can download PDF invoices for all your orders directly from Account → Orders → View Order → Download Invoice. If you need any specific format or wording, please let us know."],
                ],
            ],
            [
                'subject'  => 'API access for SaaS Project Manager?',
                'status'   => 'Open',
                'priority' => 'Medium',
                'category' => 4,
                'messages' => [
                    ['by' => 'customer', 'body' => "Does the Agency plan include REST API access? I'd like to integrate the project manager with our internal tools."],
                ],
            ],
            [
                'subject'  => 'Password reset email not arriving',
                'status'   => 'Resolved',
                'priority' => 'High',
                'category' => 3,
                'messages' => [
                    ['by' => 'customer', 'body' => "I'm trying to reset my password but the email isn't arriving. I've checked spam as well."],
                    ['by' => 'admin',    'body' => "I've manually triggered a password reset for your account. You should now receive the email. If it still doesn't arrive within 5 minutes, please contact us with an alternative email and we'll update it."],
                    ['by' => 'customer', 'body' => "Got it this time! Thank you."],
                ],
            ],
            [
                'subject'  => 'Support period expiry — renewal discount available?',
                'status'   => 'Open',
                'priority' => 'Medium',
                'category' => 2,
                'messages' => [
                    ['by' => 'customer', 'body' => "My 6-month support period for Variable Server Software is expiring next week. I see there's a 20% renewal discount mentioned. How do I apply it?"],
                    ['by' => 'admin',    'body' => "Great question! You'll receive a renewal reminder email 7 days before expiry with a link to renew at the 20% discounted rate. Alternatively, you can visit Account → Licenses and click 'Renew Support' on your license."],
                ],
            ],
            [
                'subject'  => 'Wrong plan activated after payment',
                'status'   => 'In Progress',
                'priority' => 'Critical',
                'category' => 1,
                'messages' => [
                    ['by' => 'customer', 'body' => "I paid for the Professional plan but my account shows a Personal License. Please fix this ASAP."],
                    ['by' => 'admin',    'body' => "I can see your payment went through correctly for Professional. This appears to be a system glitch. I've manually upgraded your license to Professional and updated the domain limit. Please refresh your account page and verify."],
                    ['by' => 'customer', 'body' => "Perfect, I can see Professional now. Thanks for the quick fix!"],
                ],
            ],
            [
                'subject'  => 'Is there a monthly option for the Agency plan?',
                'status'   => 'Resolved',
                'priority' => 'Low',
                'category' => 4,
                'messages' => [
                    ['by' => 'customer', 'body' => "I see yearly pricing for Agency but I was hoping to pay monthly. Is that available?"],
                    ['by' => 'admin',    'body' => "Yes! The Agency plan is available on both Monthly ($49/mo) and Yearly ($490/yr) billing. You can switch between them at any time from your subscription settings. The yearly plan saves you about 17%."],
                ],
            ],
        ];

        foreach ($ticketData as $i => $data) {
            $customer = $customers[$i % $customers->count()];
            $createdAt = Carbon::now()->subDays(rand(1, 30));

            $ticket = Ticket::create([
                'user_id'     => $customer->id,
                'subject'     => $data['subject'],
                'status'      => $data['status'],
                'priority'    => $data['priority'],
                'category_id' => $data['category'],
                'created_at'  => $createdAt,
                'updated_at'  => $createdAt,
            ]);

            $messageOffset = 0;
            foreach ($data['messages'] as $message) {
                $senderId = $message['by'] === 'admin' ? $adminId : $customer->id;
                TicketMessage::create([
                    'ticket_id'  => $ticket->id,
                    'user_id'    => $senderId,
                    'message_content' => $message['body'],
                    'created_at' => $createdAt->copy()->addHours($messageOffset),
                    'updated_at' => $createdAt->copy()->addHours($messageOffset),
                ]);
                $messageOffset += rand(1, 6);
            }
        }
    }
}
