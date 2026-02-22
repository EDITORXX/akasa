<?php

namespace App\Services;

use App\Models\EmailAutomation;
use App\Models\EmailTemplate;
use App\Models\EmailLog;
use App\Models\Broker;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailAutomationService
{
    /**
     * Trigger automation by event type.
     */
    public function triggerAutomation(string $triggerType, array $eventData): void
    {
        $automations = EmailAutomation::where('trigger_type', $triggerType)
            ->where('is_enabled', true)
            ->orderBy('priority', 'asc')
            ->get();

        foreach ($automations as $automation) {
            if ($automation->shouldTrigger($eventData)) {
                $this->executeAutomation($automation, $eventData);
            }
        }
    }

    /**
     * Execute automation.
     */
    protected function executeAutomation(EmailAutomation $automation, array $eventData): void
    {
        $template = $automation->emailTemplate;
        if (!$template) {
            Log::warning("Email template not found for automation: {$automation->automation_key}");
            return;
        }

        $recipients = $this->getRecipients($automation, $eventData);

        foreach ($recipients as $recipient) {
            try {
                $variables = $this->buildVariables($eventData, $recipient);
                $content = $template->replaceVariables($variables);

                // Create email log
                $emailLog = EmailLog::create([
                    'automation_id' => $automation->id,
                    'template_id' => $template->id,
                    'trigger_type' => $automation->trigger_type,
                    'recipient_email' => $recipient['email'],
                    'recipient_name' => $recipient['name'] ?? null,
                    'subject' => $content['subject'],
                    'body' => $content['body'],
                    'variables_used' => $variables,
                    'status' => 'pending',
                ]);

                // Send email
                $this->sendEmail($emailLog, $template, $content);

            } catch (\Exception $e) {
                Log::error("Failed to send email: " . $e->getMessage());
                if (isset($emailLog)) {
                    $emailLog->markAsFailed($e->getMessage());
                }
            }
        }
    }

    /**
     * Get recipients for automation.
     */
    protected function getRecipients(EmailAutomation $automation, array $eventData): array
    {
        $recipients = [];

        // Get recipients from configuration
        $recipientConfig = $automation->recipients ?? [];

        // Admin recipients
        if (in_array('admin', $recipientConfig)) {
            $admins = User::where('role', 'admin')->where('is_active', true)->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    $recipients[] = [
                        'email' => $admin->email,
                        'name' => $admin->username,
                        'type' => 'admin',
                    ];
                }
            }
        }

        // Broker recipients
        if (in_array('broker', $recipientConfig) && isset($eventData['broker_id'])) {
            $broker = Broker::find($eventData['broker_id']);
            if ($broker && $broker->email) {
                $recipients[] = [
                    'email' => $broker->email,
                    'name' => $broker->company_name ?? $broker->contact_name,
                    'type' => 'broker',
                ];
            }
        }

        // Customer recipients
        if (in_array('customer', $recipientConfig) && isset($eventData['customer_id'])) {
            $customer = Customer::find($eventData['customer_id']);
            if ($customer && $customer->email) {
                $recipients[] = [
                    'email' => $customer->email,
                    'name' => $customer->client_name,
                    'type' => 'customer',
                ];
            }
        }

        // Custom recipients
        if ($automation->custom_recipients) {
            foreach ($automation->custom_recipients as $email) {
                $recipients[] = [
                    'email' => $email,
                    'name' => null,
                    'type' => 'custom',
                ];
            }
        }

        return $recipients;
    }

    /**
     * Build variables for email template.
     */
    protected function buildVariables(array $eventData, array $recipient): array
    {
        $variables = [
            'company_name' => config('app.name', 'Akasa Group'),
            'current_date' => now()->format('Y-m-d'),
            'current_time' => now()->format('H:i:s'),
        ];

        // Broker variables
        if (isset($eventData['broker_id'])) {
            $broker = Broker::find($eventData['broker_id']);
            if ($broker) {
                $variables['broker_name'] = $broker->company_name ?? $broker->contact_name;
                $variables['broker_email'] = $broker->email ?? '';
                $variables['broker_phone'] = $broker->contact_number ?? '';
                
                // Add login credentials if user exists (for verified brokers)
                if ($broker->user) {
                    $variables['username'] = $broker->user->username;
                    $variables['phone_number'] = $broker->user->phone_number;
                    $variables['pin'] = $broker->user->pin;
                }
            }
        }

        // Customer variables
        if (isset($eventData['customer_id'])) {
            $customer = Customer::find($eventData['customer_id']);
            if ($customer) {
                $variables['customer_name'] = $customer->client_name;
                $variables['customer_phone'] = $customer->client_contact_number ?? '';
                $variables['lock_in_end_date'] = $customer->lock_in_expires_at ? $customer->lock_in_expires_at->format('Y-m-d') : '';
            }
        }

        // Visit variables
        if (isset($eventData['visit_date'])) {
            $variables['visit_date'] = $eventData['visit_date'];
        }
        if (isset($eventData['site_location'])) {
            $variables['site_location'] = $eventData['site_location'];
        }

        // Verification variables
        if (isset($eventData['rejection_reason'])) {
            $variables['rejection_reason'] = $eventData['rejection_reason'];
        }

        // Rate revision variables
        if (isset($eventData['new_rate'])) {
            $variables['new_rate'] = number_format($eventData['new_rate'], 2);
        }
        if (isset($eventData['revision_date'])) {
            $variables['revision_date'] = $eventData['revision_date'];
        }
        if (isset($eventData['admin_notes'])) {
            $variables['admin_notes'] = $eventData['admin_notes'];
        }

        // Date variables
        if (isset($eventData['date'])) {
            $variables['date'] = $eventData['date'];
        }

        return $variables;
    }

    /**
     * Send email.
     */
    protected function sendEmail(EmailLog $emailLog, EmailTemplate $template, array $content): void
    {
        try {
            Mail::send([], [], function ($message) use ($emailLog, $template, $content) {
                $message->to($emailLog->recipient_email, $emailLog->recipient_name)
                    ->subject($content['subject'])
                    ->html($this->buildEmailHtml($template, $content));
            });

            $emailLog->markAsSent();
        } catch (\Exception $e) {
            $emailLog->markAsFailed($e->getMessage());
            throw $e;
        }
    }

    /**
     * Build email HTML with header, body, and footer.
     */
    protected function buildEmailHtml(EmailTemplate $template, array $content): string
    {
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';

        // Header image
        if ($template->header_image) {
            $html .= '<div style="text-align: center; margin-bottom: 20px;">';
            $html .= '<img src="' . asset('storage/' . $template->header_image) . '" alt="Header" style="max-width: 100%; height: auto;">';
            $html .= '</div>';
        }

        // Body
        $html .= '<div style="max-width: 600px; margin: 0 auto; padding: 20px;">';
        $html .= $content['body'];
        $html .= '</div>';

        // Footer
        if ($template->footer_text || $template->footer_image) {
            $html .= '<div style="max-width: 600px; margin: 20px auto; padding: 20px; border-top: 1px solid #eee; text-align: center; font-size: 12px; color: #666;">';
            if ($template->footer_text) {
                $html .= '<p>' . nl2br(e($content['footer_text'])) . '</p>';
            }
            if ($template->footer_image) {
                $html .= '<img src="' . asset('storage/' . $template->footer_image) . '" alt="Footer" style="max-width: 100%; height: auto;">';
            }
            $html .= '</div>';
        }

        $html .= '</body></html>';

        return $html;
    }
}

