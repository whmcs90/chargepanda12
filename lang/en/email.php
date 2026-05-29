<?php
return [
    'verification' => [
        'subject' => 'Verify Email Address',
        'message' => '<h2>Hi :name</h2>
<p>Please click the button below to verify your email address.</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Verify Email Address</a></p>
<p>If you did not create an account, no further action is required.</p>
Regards,<br>
:site_name.'
    ],
    'reset_password' => [
        'subject' => 'Reset Password Notification',
        'message' => '<h2>Hello :name!</h2>
<p>You are receiving this email because we received a password reset request for your account.</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reset Password</a></p>
<p>This password reset link will expire in 60 minutes.</p>
<p>If you did not request a password reset, no further action is required.</p>
Regards,<br>
:site_name.'
    ],
    'order_processing' => [
        'subject' => 'Your :site_name order receipt from :order_date is processing now',
        'message' => '<h2>Your order is processing.</h2>
<p>Hi there. Your recent order on :site_name is now being processed. You can view order details by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View Order</a></p>
Regards,<br>
:site_name.'
    ],
    'order_completed' => [
        'subject' => 'Your :site_name order receipt from :order_date is completed',
        'message' => '<h2>Your order is completed.</h2>
<p>Hi there. Your recent order on :site_name has been marked as completed. You can view order details by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View Order</a></p>
Regards,<br>
:site_name.'
    ],
    'welcome' => [
        'subject' => 'Welcome to :site_name!',
        'message' => '<h2>Dear :name</h2>
<p>Welcome to :site_name! We\'re thrilled to have you on board. 🎉</p>
<p>Your journey with us is about to begin, and we\'re excited to have you on board.</p>
<p>If you have any questions or need assistance, feel free to reach out. We\'re here to support you!</p>
<p>Thank you for joining :site_name. Here\'s to an amazing journey ahead!</p>
Regards,<br>
:site_name.',
    ],
    'ticket_created' => [
        'subject' => 'Ticket [:reference_id] Created - :subject',
        'message' => '<h2>Hello :customer_name,</h2>
<p>A support ticket :reference_id has been created in our system on your behalf. Here is the ticket summary.</p>
<hr>
:message
<hr>
<p>You can log in to your account to add any additional information or reply to this ticket by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reply to Ticket</a></p>
<p>Best regards,<br>:site_name Support Team</p>',
    ],
    'ticket_created_admin' => [
        'subject' => 'Ticket [:reference_id] Created - :subject',
        'message' => '<h2>Hello Admin,</h2>
<p>A support ticket :reference_id has been created by :customer_name. Here is the ticket summary.</p>
<hr>
:message
<hr>
<p>You can log in to your Admin Panel to see information or reply to this ticket by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reply to Ticket</a></p>
<p>Thank you,<br>:site_name Support Team</p>',
    ],
    'ticket_admin_response' => [
        'subject' => '[:reference_id] RE::subject',
        'message' => '<h2>Hello :customer_name,</h2>
<p>Our support team has responded to your ticket :reference_id. Here is the response.</p>
<hr>
:message
<hr>
<p>You can log in to your account to add any additional information or reply to this ticket by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reply to Ticket</a></p>
<p>Best regards,<br>:site_name Support Team</p>',
    ],
    'customer_response' => [
        'subject' => 'Customer Response on Ticket [:reference_id]',
        'message' => '<h2>Hello Admin,</h2>
<p>The customer, :customer_name, has replied to their support ticket :reference_id. Please review their message and respond at your earliest convenience.</p>
<p><strong>Summary of Customer Response:</strong></p>
<hr>
:message_content
<hr>
<p>You can log in to your Admin Panel to see information or reply to this ticket by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reply to Ticket</a></p>
<p>Thank you,<br>:site_name Support System</p>',
    ],
    'ticket_status_update' => [
        'subject' => 'Update on Your Ticket [:reference_id] – Status: :status',
        'message' => '<h2>Hello :customer_name,</h2>
<p>We wanted to update you on the status of your support ticket :reference_id. The ticket’s status is now <strong>:status</strong>.</p>
<p>You can check the ticket’s latest status and responses by logging in to your account.</p>
<p><strong>Ticket Summary:</strong></p>
<ul>
    <li><strong>Category:</strong> :category_name</li>
    <li><strong>Current Status:</strong> :status</li>
    <li><strong>Last Updated:</strong> :updated_date</li>
</ul>
<p>You can log in to your account to add any additional information or reply to this ticket by clicking the link below:</p>
<p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Reply to Ticket</a></p>
<p>Kind regards,<br>:site_name Support Team</p>',
    ],
    'ticket_closure' => [
        'subject' => 'Your Ticket [:reference_id] Has Been :status',
        'message' => '<h2>Hello :customer_name,</h2>
<p>We’re reaching out to let you know that your support ticket :reference_id has been marked as <strong>:status</strong>. We hope your issue has been resolved to your satisfaction.</p>
<p>If you have additional questions or if the issue persists, feel free to reopen the ticket by logging in to your account.</p>
<p><strong>Ticket Details:</strong></p>
<ul>
    <li><strong>Category:</strong> :category_name</li>
    <li><strong>Status:</strong> :status</li>
    <li><strong>Resolution Date:</strong> :resolved_date</li>
</ul>
<p>Thank you for contacting :site_name Support. We are here to help whenever you need us!</p>
<p>Best regards,<br>:site_name Support Team</p>',
    ],
    'follow_up_reminder' => [
        'subject' => 'Reminder: Pending Response for Ticket [:reference_id]',
        'message' => "<h2>Hello :customer_name,</h2>
<p>This is a friendly reminder regarding ticket :reference_id. There hasn't been any activity on this ticket since :last_activity_date.</p>
<p><strong>Ticket Summary:</strong></p>
<ul>
    <li><strong>Category:</strong> :category_name</li>
    <li><strong>Status:</strong> :status</li>
    <li><strong>Last Activity:</strong> :last_activity_date</li>
</ul>
<p>Please respond to continue the discussion or let us know if the issue has been resolved.</p>
<p>Thank you,<br>:site_name Support Team</p>",
    ],
    'subscription_created' => [
        'subject' => 'Subscription #:reference_id Created',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>Thank you for purchasing the :plan_name. We’ve received your subscription request, and it is currently pending activation while we verify your payment.</p>
            <p>You will receive a confirmation email once your subscription is active. In the meantime, you can review your subscription details in your account.</p>
            <p>You can log in to your account to view your subscription details by clicking the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <p>Thank you for choosing us!</p>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'renew_subscription' => [
        'subject' => 'Invoice for Renewal of Subscription #:reference_id',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to let you know that your Subscription #:reference_id will expire today.</p>
            <p>Your new subscription is created and details are as follows:</p>
            <p>Please pay the :amount_due to keep it active:</p>
            <p>If you have any questions regarding your renewal or subscription, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Order</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'process_customer_cancelled_subscriptions' => [
        'subject' => 'Subscription #:reference_id Cancelled – No Further Action Needed',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We wanted to let you know that your Subscription #:reference_id has been successfully cancelled. No further payments will be charged, and your subscription will not be renewed.</p>
            <p>If you would like to continue using our services, you can easily create a new subscription at any time by logging into your account and selecting a plan that suits you.</p>
            <p>You can view your subscription details or manage your account by logging in here:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <p>If you have any questions, feel free to reach out to our support team.</p>
            <p>Thank you for being with us!</p>
        ',
    ],

    /**
     * Orders
     */
    'order_created' => [
        'subject' => 'Your Order #:order_reference is created at :site_name!',
        'message' => '
            <h2>Hi :customer_name,</h2>
            <p>Thank you for your Order #:order_reference. We are thrilled to have you as a customer!</p>
            <p>We sincerely appreciate your business and are excited to begin processing your order. Your satisfaction is important to us, and we are committed to ensuring your experience exceeds expectations.</p>
            <p>Our team is diligently working to fulfill your order, and we will notify you as soon as it is on its way. Rest assured, we are here to assist you every step of the way.</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View Your Order</a></p>
            <p>If you have any questions or need further assistance, feel free to reach out to our customer support team. We are here to help!</p>
            <hr>
            <p>Best regards,<br>:site_name Team</p>
        '
    ],

    /**
     * Subscriptions Emails
     */
    'subscription_activated' => [
        'subject' => 'Your Subscription #:reference_id is Activated',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are thrilled to let you know that your Subscription #:reference_id has been successfully activated!</p>
            <p>You now have full access to all the incredible features and benefits that come with your subscription. We’re confident you’ll love the experience!</p>
            <p>Should you have any questions or need assistance with your subscription, our friendly support team is here to help!</p>
            <p>To explore your subscription and manage your account, simply click the button below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br><strong>:site_name Support Team</strong></p>
        ',
    ],
    'subscription_cancelled' => [
        'subject' => 'Your Subscription #:reference_id is Cancelled',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We wanted to inform you that your Subscription #:reference_id has been cancelled due to non-payment. As a result, no further charges will be processed, and your subscription will not be renewed.</p>
            <p>If you would like to continue enjoying our services, you can easily start a new subscription at any time.</p>
            <p>You can view your subscription details or manage your account by clicking the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <p>If you have any questions or need assistance, please do not hesitate to reach out to our support team. We are here to help!</p>
            <p>Thank you for being with us. We hope to welcome you back soon!</p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_expired' => [
        'subject' => 'Your Subscription #:reference_id is Expired',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to let you know that your Subscription #:reference_id is expired.</p>
            <p>Please pay the :amount_due to keep it active:</p>
            <p>If you have any questions regarding your renewal or subscription, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_past_due' => [
        'subject' => 'Your Subscription #:reference_id is Expired',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to let you know that your Subscription #:reference_id is expired.</p>
            <p>Please pay the :amount_due to keep it active:</p>
            <p>If you have any questions regarding your renewal of subscription, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_suspended' => [
        'subject' => 'Your Subscription #:reference_id is Suspended',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to let you know that your Subscription #:reference_id is suspended.</p>
            <p>Please pay the :amount_due to keep it active:</p>
            <p>If you have any questions regarding your renewal or subscription, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_manual_cancel' => [
        'subject' => 'Your request for Subscription #:reference_id cancellation is received.',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We wanted to confirm that your Subscription #:reference_id is cancellation is received but it remain active till :next_billing_date.</p>
            <p>If you would like to reactivate your subscription, you can do so before :next_billing_date to continue enjoying our services without interruption.</p>
            <p>If you have any questions or need assistance, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in here:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_reactive' => [
        'subject' => 'Subscription #:reference_id is Reactive now',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We’re happy to inform you that your Subscription #:reference_id has been successfully reactivated! You can now continue enjoying our services as before.</p>
            <p>If you have any questions, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in here:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],

    /**
     * Trial Subscriptions
     */
    'subscription_trial_activated' => [
        'subject' => 'Your Trial Subscription #:reference_id is Activated',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are pleased to inform you that your trial Subscription #:reference_id has been successfully activated.</p>
            <p>You can now explore and enjoy all the features available during your trial period till :expiry_date.</p>
            <p>If you have any questions regarding your subscription status, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_trial_inactive' => [
        'subject' => 'Your Trial Subscription #:reference_id has been Deactivated',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are sorry to inform you that your trial Subscription #:reference_id has been deactivated.</p>
            <p>We understand this may be disappointing, as you can no longer use the subscription.</p>
            <p>If you have any questions regarding your subscription status, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_trial_cancelled' => [
        'subject' => 'Your Trial Subscription #:reference_id Has Been Cancelled',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We regret to inform you that your trial Subscription #:reference_id has been cancelled.</p>
            <p>Unfortunately, your trial period has ended, and you no longer have access to the features that were available during the trial.</p>
            <p>If you’d like to continue enjoying our services, we’d be happy to have you subscribe to one of our available plans at any time.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br><strong>:site_name Support Team</strong></p>
        ',
    ],
    'subscription_trial_expired' => [
        'subject' => 'Your Trial Subscription #:reference_id is Expired',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to let you know that your trial Subscription #:reference_id has been expired.</p>
            <p>We hope you enjoyed the features available during your trial! If you would like to continue benefiting from our services, we invite you to explore our paid plans.</p>
            <p>You can view your subscription details or manage your account by clicking the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br><strong>:site_name Support Team</strong></p>
        ',
    ],
    'subscription_trial_suspended' => [
        'subject' => 'Your Trial Subscription #:reference_id is Suspended',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We are reaching out to inform you that your trial Subscription #:reference_id has been suspended.</p>
            <p>Please resolve the outstanding issues, such as payment, to continue using the service.</p>
            <p>If you have any questions or need assistance, please contact our support team for help.</p>
            <p>You can view your subscription details or manage your account by clicking the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br><strong>:site_name Support Team</strong></p>
        ',
    ],
    'subscription_trial_manual_cancel' => [
        'subject' => 'Your Trial Subscription #:reference_id is cancellation.',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We wanted to confirm that your trial Subscription #:reference_id is cancelled.</p>
            <p>You will no longer have access to the exclusive benefits and features that come with our subscription service.</p>
            <p>If you have any questions or need assistance, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in here:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">View My Subscription</a></p>
            <hr>
            <p>Best regards,<br>:site_name Support Team</p>
        ',
    ],
    'subscription_renewal_order' => [
        'subject' => 'Renewal Order #:order_reference Created for Subscription #:reference_id',
        'message' => '
            <h2>Hello :customer_name,</h2>
            <p>We wanted to notify you that your Subscription #:reference_id is set to expire today. To prevent any interruption in service, we have created a new Order #:order_reference for the renewal of your subscription.</p>
            <p>To keep your subscription active, please make a payment of :amount_due at your earliest convenience.</p>
            <p>If you have any questions regarding your renewal or subscription, feel free to reach out to our support team.</p>
            <p>You can view your subscription details or manage your account by logging in through the link below:</p>
            <p class="text-center"><a href=":url" class="action-btn button button-primary" target="_blank">Pay Now</a></p>
            <hr>
            <p>Thank you for being a valued customer. We look forward to continuing to serve you!</p>
            <p>Best regards,<br><strong>:site_name Support Team</strong></p>
        ',
    ],
];
