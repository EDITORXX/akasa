<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;
use App\Models\EmailAutomation;

class EmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================================
        // 1. BROKER REGISTERED - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_registered_short'],
            [
                'template_name' => 'Broker Registered - Short',
                'subject' => 'Welcome Onboard, Partner!',
                'body' => '<p>Hello {{broker_name}},</p>
<p>Your registration is successful. Our team will verify your details and contact you shortly.</p>
<p>Regards,<br>Team {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_registered_medium'],
            [
                'template_name' => 'Broker Registered - Medium',
                'subject' => 'Your Broker Registration is Successful',
                'body' => '<p>Hi {{broker_name}},</p>
<p>Thank you for registering with {{company_name}}.</p>
<p>Your profile is now under review. Once verified, you will receive full access to inventory, pricing & project details.</p>
<p>Regards,<br>Team {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_registered_detailed'],
            [
                'template_name' => 'Broker Registered - Detailed',
                'subject' => 'Welcome to {{company_name}} – Broker Registration Received',
                'body' => '<p>Dear {{broker_name}},</p>
<p>We have successfully received your registration details.</p>
<p>Our team is currently verifying your documents. Upon approval, you will get access to:</p>
<ul>
<li>Latest inventory</li>
<li>Pricing updates</li>
<li>Site visit scheduling</li>
<li>Dedicated support</li>
</ul>
<p>We will notify you once your account is activated.</p>
<p>Warm regards,<br>{{company_name}} Support Team</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 2. BROKER VERIFIED - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_verified_short'],
            [
                'template_name' => 'Broker Verified - Short',
                'subject' => 'Your Broker Account is Verified',
                'body' => '<p>Hi {{broker_name}},</p>
<p>Your account is now verified. You can start using all features.</p>
<p>Thanks,<br>Team {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_verified_medium'],
            [
                'template_name' => 'Broker Verified - Medium',
                'subject' => 'Congratulations! Your Broker Profile is Verified',
                'body' => '<p>Dear {{broker_name}},</p>
<p>Your verification is complete. You now have full access to our inventory, offers, and customer tools.</p>
<p><strong>Your Login Credentials:</strong></p>
<ul>
<li><strong>Username:</strong> {{username}}</li>
<li><strong>Phone Number:</strong> {{phone_number}}</li>
<li><strong>PIN:</strong> {{pin}}</li>
</ul>
<p>Please use these credentials to login to your account.</p>
<p>Let us grow together!</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['broker_name', 'company_name', 'username', 'phone_number', 'pin'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_verified_detailed'],
            [
                'template_name' => 'Broker Verified - Detailed',
                'subject' => 'Broker Verification Completed – Welcome to the Team!',
                'body' => '<p>Dear {{broker_name}},</p>
<p>We are happy to inform you that your account has been successfully verified.</p>
<p><strong>Your Login Credentials:</strong></p>
<ul>
<li><strong>Username:</strong> {{username}}</li>
<li><strong>Phone Number:</strong> {{phone_number}}</li>
<li><strong>PIN:</strong> {{pin}}</li>
</ul>
<p>Please keep these credentials safe and use them to login to your account.</p>
<p>You can now:</p>
<ul>
<li>✔ Access full project inventory</li>
<li>✔ Schedule site visits</li>
<li>✔ Track customer progress</li>
<li>✔ Get exclusive offers & brokerage details</li>
</ul>
<p>For any support, reach out to your assigned RM.</p>
<p>Warm regards,<br>Team {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name', 'username', 'phone_number', 'pin'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 3. BROKER REJECTED - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_rejected_short'],
            [
                'template_name' => 'Broker Rejected - Short',
                'subject' => 'Broker Registration Update',
                'body' => '<p>Hi {{broker_name}},</p>
<p>Your verification could not be completed due to incomplete details.</p>
<p>Please update your documents.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_rejected_medium'],
            [
                'template_name' => 'Broker Rejected - Medium',
                'subject' => 'Action Required – Broker Verification Failed',
                'body' => '<p>Dear {{broker_name}},</p>
<p>We could not verify your profile because of missing/invalid information.</p>
<p>Please re-upload your documents and apply again.</p>
<p>Regards,<br>Team {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'broker_rejected_detailed'],
            [
                'template_name' => 'Broker Rejected - Detailed',
                'subject' => 'Broker Verification Unsuccessful – Please Update Details',
                'body' => '<p>Dear {{broker_name}},</p>
<p>Your broker account could not be verified due to:</p>
<ul>
<li>Incomplete documentation</li>
<li>Invalid ID proofs</li>
<li>Incorrect profile information</li>
</ul>
<p>Kindly update your documents from your dashboard and resubmit for verification.</p>
<p>We are here to assist if needed.</p>
<p>Warm regards,<br>Support Team – {{company_name}}</p>',
                'variables' => ['broker_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 4. SITE VISIT CREATED - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'site_visit_created_short'],
            [
                'template_name' => 'Site Visit Created - Short',
                'subject' => 'Site Visit Scheduled – {{project_name}}',
                'body' => '<p>Hi {{customer_name}},</p>
<p>Your site visit for {{project_name}} is scheduled on {{date_time}}.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'date_time', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'site_visit_created_medium'],
            [
                'template_name' => 'Site Visit Created - Medium',
                'subject' => 'Your Site Visit is Confirmed – {{project_name}}',
                'body' => '<p>Hello {{customer_name}},</p>
<p>Thank you for your interest. Your site visit is scheduled on {{date_time}}.</p>
<p>Our representative {{agent_name}} will assist you.</p>
<p>Regards,<br>Team {{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'date_time', 'agent_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'site_visit_created_detailed'],
            [
                'template_name' => 'Site Visit Created - Detailed',
                'subject' => 'Site Visit Confirmation – {{project_name}}',
                'body' => '<p>Dear {{customer_name}},</p>
<p>We are glad to confirm your site visit for {{project_name}} on {{date_time}}.</p>
<p><strong>Your assigned consultant:</strong></p>
<ul>
<li><strong>Name:</strong> {{agent_name}}</li>
<li><strong>Mobile:</strong> {{agent_phone}}</li>
</ul>
<p>We look forward to showing you the property.</p>
<p>Warm regards,<br>{{company_name}} Team</p>',
                'variables' => ['customer_name', 'project_name', 'date_time', 'agent_name', 'agent_phone', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 5. CUSTOMER LOCK-IN REMINDER - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lockin_reminder_short'],
            [
                'template_name' => 'Customer Lock-In Reminder - Short',
                'subject' => 'Lock-In Reminder',
                'body' => '<p>Hi {{customer_name}},</p>
<p>Your lock-in date is approaching. Please confirm your decision.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lockin_reminder_medium'],
            [
                'template_name' => 'Customer Lock-In Reminder - Medium',
                'subject' => 'Reminder – Your Unit Lock-In is Pending',
                'body' => '<p>Dear {{customer_name}},</p>
<p>This is a reminder that your selected unit is in lock-in till {{lockin_date}}.</p>
<p>Kindly confirm to avoid release.</p>
<p>Thank you,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'lockin_date', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lockin_reminder_detailed'],
            [
                'template_name' => 'Customer Lock-In Reminder - Detailed',
                'subject' => 'Important – Lock-In Window Closing Soon',
                'body' => '<p>Dear {{customer_name}},</p>
<p>Your chosen unit at {{project_name}} is reserved under lock-in until {{lockin_date}}.</p>
<p>Please confirm your booking decision to ensure continued availability.</p>
<p>Feel free to contact us for clarifications.</p>
<p>Regards,<br>Team {{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'lockin_date', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 6. CUSTOMER WON - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_won_short'],
            [
                'template_name' => 'Customer Won - Short',
                'subject' => 'Congratulations on Your Booking!',
                'body' => '<p>Dear {{customer_name}},</p>
<p>Thank you for choosing {{company_name}}.</p>
<p>Regards,<br>Team</p>',
                'variables' => ['customer_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_won_medium'],
            [
                'template_name' => 'Customer Won - Medium',
                'subject' => 'Booking Confirmed – Welcome to {{project_name}}',
                'body' => '<p>Hello {{customer_name}},</p>
<p>We are delighted to confirm your booking at {{project_name}}.</p>
<p>Our team will contact you for next steps.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_won_detailed'],
            [
                'template_name' => 'Customer Won - Detailed',
                'subject' => 'Congratulations! Your Booking at {{project_name}} is Confirmed',
                'body' => '<p>Dear {{customer_name}},</p>
<p>Thank you for placing your trust in us.</p>
<p>Your unit booking at {{project_name}} is successfully completed.</p>
<p><strong>Next steps include:</strong></p>
<ul>
<li>Documentation</li>
<li>Payment schedule</li>
<li>Welcome kit</li>
<li>Project updates</li>
</ul>
<p>Your relationship manager will connect shortly.</p>
<p>Warm regards,<br>{{company_name}} Team</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 7. CUSTOMER LOST - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lost_short'],
            [
                'template_name' => 'Customer Lost - Short',
                'subject' => 'Thank You for Your Time',
                'body' => '<p>Dear {{customer_name}},</p>
<p>We appreciate your time and hope to assist you again in future.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lost_medium'],
            [
                'template_name' => 'Customer Lost - Medium',
                'subject' => 'Thank You for Considering Us',
                'body' => '<p>Hello {{customer_name}},</p>
<p>We respect your decision and thank you for engaging with us.</p>
<p>Feel free to reach out anytime.</p>
<p>Warm regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'customer_lost_detailed'],
            [
                'template_name' => 'Customer Lost - Detailed',
                'subject' => 'We Value Your Time – Stay Connected',
                'body' => '<p>Dear {{customer_name}},</p>
<p>Thank you for considering {{project_name}}.</p>
<p>Although the deal could not proceed, we truly appreciate your time.</p>
<p>We would be happy to help with future requirements.</p>
<p>Best regards,<br>{{company_name}} Team</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 8. RATE REVISION - BROKER - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_broker_short'],
            [
                'template_name' => 'Rate Revision - Broker - Short',
                'subject' => 'New Price Update – {{project_name}}',
                'body' => '<p>Hi {{broker_name}},</p>
<p>Prices updated. Please check inventory.</p>
<p>– {{company_name}}</p>',
                'variables' => ['broker_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_broker_medium'],
            [
                'template_name' => 'Rate Revision - Broker - Medium',
                'subject' => 'Rate Revision Alert for Brokers',
                'body' => '<p>Dear {{broker_name}},</p>
<p>We have updated pricing for {{project_name}}.</p>
<p>Please log in to view revised details.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['broker_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_broker_detailed'],
            [
                'template_name' => 'Rate Revision - Broker - Detailed',
                'subject' => 'Important – New Pricing Released for {{project_name}}',
                'body' => '<p>Dear {{broker_name}},</p>
<p>Please note that prices for {{project_name}} have been revised.</p>
<p>Updated information is available in your dashboard, including:</p>
<ul>
<li>New inventory pricing</li>
<li>Offers</li>
<li>Policy changes</li>
</ul>
<p>Kindly share with your customers.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['broker_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 9. RATE REVISION - CUSTOMER - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_customer_short'],
            [
                'template_name' => 'Rate Revision - Customer - Short',
                'subject' => 'Updated Pricing – {{project_name}}',
                'body' => '<p>Dear {{customer_name}},</p>
<p>The project pricing has been updated.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_customer_medium'],
            [
                'template_name' => 'Rate Revision - Customer - Medium',
                'subject' => 'New Price Update for {{project_name}}',
                'body' => '<p>Hello {{customer_name}},</p>
<p>We want to inform you that pricing for {{project_name}} has been revised recently.</p>
<p>Let us know if you wish to re-evaluate options.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'rate_revision_customer_detailed'],
            [
                'template_name' => 'Rate Revision - Customer - Detailed',
                'subject' => 'Updated Prices Announced for {{project_name}}',
                'body' => '<p>Dear {{customer_name}},</p>
<p>We would like to inform you that new pricing has been rolled out for {{project_name}}.</p>
<p>If you want updated brochures, availability, or assistance picking units, we are here to help.</p>
<p>Warm regards,<br>{{company_name}} Team</p>',
                'variables' => ['customer_name', 'project_name', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // ============================================
        // 10. CUSTOM (GENERIC) - 3 Variations
        // ============================================
        
        // Short
        EmailTemplate::updateOrCreate(
            ['template_key' => 'custom_generic_short'],
            [
                'template_name' => 'Custom (Generic) - Short',
                'subject' => 'Update from {{company_name}}',
                'body' => '<p>Hello {{name}},</p>
<p>{{custom_message}}</p>
<p>Regards,<br>Team</p>',
                'variables' => ['name', 'custom_message', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Medium
        EmailTemplate::updateOrCreate(
            ['template_key' => 'custom_generic_medium'],
            [
                'template_name' => 'Custom (Generic) - Medium',
                'subject' => 'Important Notification',
                'body' => '<p>Dear {{name}},</p>
<p>This is regarding: {{custom_message}}</p>
<p>Let us know if you need further support.</p>
<p>Regards,<br>{{company_name}}</p>',
                'variables' => ['name', 'custom_message', 'company_name'],
                'is_system_template' => true,
            ]
        );

        // Detailed
        EmailTemplate::updateOrCreate(
            ['template_key' => 'custom_generic_detailed'],
            [
                'template_name' => 'Custom (Generic) - Detailed',
                'subject' => 'Notification – {{custom_title}}',
                'body' => '<p>Dear {{name}},</p>
<p>We would like to share the following update with you:</p>
<p>{{custom_message}}</p>
<p>Please feel free to reply if you need any action or clarification.</p>
<p>Warm regards,<br>Team {{company_name}}</p>',
                'variables' => ['name', 'custom_title', 'custom_message', 'company_name'],
                'is_system_template' => true,
            ]
        );

        $this->command->info('✅ All 30 pre-made email templates created successfully!');
        $this->command->info('   - 10 categories × 3 variations (Short, Medium, Detailed)');
    }
}
