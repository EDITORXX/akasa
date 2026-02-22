<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailAutomation;
use App\Models\EmailTemplate;

class EmailAutomationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ============================================
        // 1. BROKER REGISTERED - Admin Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'broker_registered_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'broker_registered_admin_notification'],
                [
                    'automation_name' => 'Broker Registered - Admin Notification',
                    'description' => 'Notify admin when a new broker registers',
                    'trigger_type' => 'broker_registered',
                    'email_template_id' => $template->id,
                    'recipients' => ['admin'],
                    'recipient_roles' => ['admin'],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 2. BROKER REGISTERED - Broker Confirmation
        // ============================================
        $template = EmailTemplate::where('template_key', 'broker_registered_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'broker_registered_broker_confirmation'],
                [
                    'automation_name' => 'Broker Registered - Broker Confirmation',
                    'description' => 'Send confirmation email to broker after registration',
                    'trigger_type' => 'broker_registered',
                    'email_template_id' => $template->id,
                    'recipients' => ['broker'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 2,
                ]
            );
        }

        // ============================================
        // 3. BROKER VERIFIED - Broker Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'broker_verified_detailed')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'broker_verified_broker_notification'],
                [
                    'automation_name' => 'Broker Verified - Broker Notification',
                    'description' => 'Notify broker when their account is verified',
                    'trigger_type' => 'broker_verified',
                    'email_template_id' => $template->id,
                    'recipients' => ['broker'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 4. BROKER REJECTED - Broker Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'broker_rejected_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'broker_rejected_broker_notification'],
                [
                    'automation_name' => 'Broker Rejected - Broker Notification',
                    'description' => 'Notify broker when their registration is rejected',
                    'trigger_type' => 'broker_rejected',
                    'email_template_id' => $template->id,
                    'recipients' => ['broker'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 5. NEW CUSTOMER REGISTRATION - Admin Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'custom_generic_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'new_customer_registration_admin'],
                [
                    'automation_name' => 'New Customer Registration - Admin Notification',
                    'description' => 'Notify admin when a new customer registers',
                    'trigger_type' => 'custom',
                    'email_template_id' => $template->id,
                    'recipients' => ['admin'],
                    'recipient_roles' => ['admin', 'crm'],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 6. NEW CUSTOMER REGISTRATION - Customer Confirmation
        // ============================================
        $template = EmailTemplate::where('template_key', 'custom_generic_short')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'new_customer_registration_customer'],
                [
                    'automation_name' => 'New Customer Registration - Customer Confirmation',
                    'description' => 'Send confirmation email to customer after registration',
                    'trigger_type' => 'custom',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 2,
                ]
            );
        }

        // ============================================
        // 7. SITE VISIT CREATED - Customer Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'site_visit_created_detailed')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'site_visit_created_customer'],
                [
                    'automation_name' => 'Site Visit Created - Customer Notification',
                    'description' => 'Notify customer when site visit is scheduled',
                    'trigger_type' => 'site_visit_created',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 8. SITE VISIT CREATED - Admin/CRM Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'site_visit_created_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'site_visit_created_admin'],
                [
                    'automation_name' => 'Site Visit Created - Admin Notification',
                    'description' => 'Notify admin/CRM when site visit is scheduled',
                    'trigger_type' => 'site_visit_created',
                    'email_template_id' => $template->id,
                    'recipients' => ['admin'],
                    'recipient_roles' => ['admin', 'crm', 'manager'],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 2,
                ]
            );
        }

        // ============================================
        // 9. CUSTOMER LOCK-IN REMINDER - Customer
        // ============================================
        $template = EmailTemplate::where('template_key', 'customer_lockin_reminder_detailed')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'customer_lockin_reminder_customer'],
                [
                    'automation_name' => 'Customer Lock-In Reminder - Customer',
                    'description' => 'Remind customer about approaching lock-in deadline',
                    'trigger_type' => 'customer_lock_in_reminder',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 10. CUSTOMER WON - Customer & Broker
        // ============================================
        $template = EmailTemplate::where('template_key', 'customer_won_detailed')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'customer_won_customer_broker'],
                [
                    'automation_name' => 'Customer Won - Customer & Broker Notification',
                    'description' => 'Notify customer and broker when booking is confirmed',
                    'trigger_type' => 'customer_won',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer', 'broker'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 11. CUSTOMER LOST - Customer
        // ============================================
        $template = EmailTemplate::where('template_key', 'customer_lost_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'customer_lost_customer'],
                [
                    'automation_name' => 'Customer Lost - Customer Notification',
                    'description' => 'Send thank you email to customer when deal is lost',
                    'trigger_type' => 'customer_lost',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 12. RATE REVISION - Broker Notification
        // ============================================
        $template = EmailTemplate::where('template_key', 'rate_revision_broker_detailed')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'rate_revision_broker_notification'],
                [
                    'automation_name' => 'Rate Revision - Broker Notification',
                    'description' => 'Notify all brokers when project rates are revised',
                    'trigger_type' => 'rate_revision_broker',
                    'email_template_id' => $template->id,
                    'recipients' => ['broker'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        // ============================================
        // 13. RATE REVISION - Customer Alert
        // ============================================
        $template = EmailTemplate::where('template_key', 'rate_revision_customer_medium')->first();
        if ($template) {
            EmailAutomation::updateOrCreate(
                ['automation_key' => 'rate_revision_customer_alert'],
                [
                    'automation_name' => 'Rate Revision - Customer Alert',
                    'description' => 'Notify customers when project rates are revised',
                    'trigger_type' => 'rate_revision_customer_alert',
                    'email_template_id' => $template->id,
                    'recipients' => ['customer'],
                    'recipient_roles' => [],
                    'custom_recipients' => [],
                    'is_enabled' => true,
                    'is_system_automation' => true,
                    'priority' => 1,
                ]
            );
        }

        $this->command->info('✅ All 13 email automations created successfully!');
        $this->command->info('   - Broker Registration (2)');
        $this->command->info('   - Broker Verification (2)');
        $this->command->info('   - Customer Registration (2)');
        $this->command->info('   - Site Visit (2)');
        $this->command->info('   - Customer Lock-In Reminder (1)');
        $this->command->info('   - Customer Won/Lost (2)');
        $this->command->info('   - Rate Revision (2)');
    }
}