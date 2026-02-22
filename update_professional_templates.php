<?php

/**
 * Professional Email Templates Updater
 * Upload this file to server root and run: php update_professional_templates.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\EmailTemplate;

echo "🚀 Updating all email templates with professional styling...\n\n";

// Professional HTML wrapper
function getProfessionalBody($header, $body, $type = 'info') {
    $colors = [
        'info' => ['#D22027', '#B01D23'],
        'success' => ['#27ae60', '#229954'],
        'warning' => ['#f39c12', '#e67e22'],
        'error' => ['#e74c3c', '#c0392b']
    ];
    $color = $colors[$type] ?? $colors['info'];
    
    return '<div style="font-family:\'Segoe UI\',Tahoma,Geneva,Verdana,sans-serif;max-width:600px;margin:0 auto;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.1)">
<div style="background:linear-gradient(135deg,'.$color[0].' 0%,'.$color[1].' 100%);color:#fff;padding:30px 20px;text-align:center">
<h1 style="margin:0;font-size:24px;font-weight:700;color:#fff">'.$header.'</h1>
</div>
<div style="padding:30px 20px;background:#fff">
'.$body.'
</div>
<div style="background:#f9f9f9;padding:20px;text-align:center;border-top:1px solid #eee;font-size:12px;color:#666">
<p style="margin:0">© '.date('Y').' {{company_name}}. All rights reserved.</p>
</div>
</div>';
}

// All templates with professional styling
$templates = [
    // 1. BROKER REGISTERED
    [
        'key' => 'broker_registered_short',
        'header' => 'Welcome Onboard!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your registration is successful. Our team will verify your details and contact you shortly.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'broker_registered_medium',
        'header' => 'Registration Successful!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Thank you for registering with <strong>{{company_name}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Your profile is now under review. Once verified, you will receive full access to inventory, pricing & project details.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'broker_registered_detailed',
        'header' => 'Welcome to {{company_name}}!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We have successfully received your registration details.</p><p style="font-size:16px;color:#555;line-height:1.6">Our team is currently verifying your documents. Upon approval, you will get access to:</p><ul style="font-size:16px;color:#555;line-height:1.8;padding-left:20px"><li>✅ Latest inventory</li><li>✅ Pricing updates</li><li>✅ Site visit scheduling</li><li>✅ Dedicated support</li></ul><p style="font-size:16px;color:#555;line-height:1.6">We will notify you once your account is activated.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>{{company_name}} Support Team</strong></p>',
        'type' => 'info'
    ],
    
    // 2. BROKER VERIFIED
    [
        'key' => 'broker_verified_short',
        'header' => 'Account Verified!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your account is now verified. You can start using all features.</p><p style="font-size:16px;color:#555;margin-top:20px">Thanks,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'success'
    ],
    [
        'key' => 'broker_verified_medium',
        'header' => 'Congratulations! Profile Verified',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your verification is complete. You now have full access to our inventory, offers, and customer tools.</p><div style="background:#FFF9E6;border:2px solid #FFD700;border-radius:8px;padding:20px;margin:20px 0"><h3 style="color:#B8860B;margin:0 0 15px 0;font-size:18px">Your Login Credentials:</h3><p style="margin:8px 0;font-size:16px"><strong>Username:</strong> {{username}}</p><p style="margin:8px 0;font-size:16px"><strong>Phone Number:</strong> {{phone_number}}</p><p style="margin:8px 0;font-size:16px"><strong>PIN:</strong> <span style="color:#D22027;font-weight:700;font-size:18px">{{pin}}</span></p></div><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'success'
    ],
    [
        'key' => 'broker_verified_detailed',
        'header' => '👋 Welcome to {{company_name}}!',
        'body' => '<div style="text-align:center;margin-bottom:20px"><h2 style="color:#D22027;font-size:32px;margin:10px 0">👋 Welcome!</h2><p style="font-size:18px;color:#333;margin:10px 0">Hello <strong>{{broker_name}}</strong>,</p></div><p style="font-size:16px;color:#555;margin:15px 0">Welcome to <strong>Real Estate CRM - {{company_name}}!</strong> We are excited to have you on board.</p><p style="font-size:16px;color:#555;margin:15px 0">Your account has been successfully created and verified. You can now access the CRM system using the credentials below:</p><div style="background:linear-gradient(135deg,#FFF9E6 0%,#FFFBF0 100%);border:2px solid #FFD700;border-radius:12px;padding:25px;margin:25px 0;box-shadow:0 4px 12px rgba(0,0,0,0.1)"><h3 style="color:#B8860B;font-size:18px;font-weight:700;margin:0 0 15px 0">Your Login Credentials:</h3><p style="margin:12px 0;font-size:16px;color:#333"><strong>Username:</strong> {{username}}</p><p style="margin:12px 0;font-size:16px;color:#333"><strong>Phone Number:</strong> {{phone_number}}</p><p style="margin:12px 0;font-size:16px;color:#333"><strong>PIN:</strong> <span style="color:#D22027;font-weight:700;font-size:18px">{{pin}}</span></p><div style="background:#FFF9E6;border-left:4px solid #FFD700;padding:15px;margin:20px 0;border-radius:4px"><strong style="color:#B8860B">Important:</strong> Please keep these credentials safe and do not share them with anyone.</div></div><p style="font-size:16px;color:#555;margin:20px 0">You can now:</p><ul style="list-style:none;padding:0;margin:20px 0"><li style="padding:8px 0;color:#333">✔ Access full project inventory</li><li style="padding:8px 0;color:#333">✔ Schedule site visits</li><li style="padding:8px 0;color:#333">✔ Track customer progress</li><li style="padding:8px 0;color:#333">✔ Get exclusive offers & brokerage details</li></ul><p style="font-size:16px;color:#555;margin-top:30px">You can now login to the CRM system and start managing your customers and leads.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'success'
    ],
    
    // 3. BROKER REJECTED
    [
        'key' => 'broker_rejected_short',
        'header' => 'Registration Update',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your verification could not be completed due to incomplete details.</p><p style="font-size:16px;color:#555;line-height:1.6">Please update your documents.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    [
        'key' => 'broker_rejected_medium',
        'header' => 'Action Required',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We could not verify your profile because of missing/invalid information.</p><p style="font-size:16px;color:#555;line-height:1.6">Please re-upload your documents and apply again.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    [
        'key' => 'broker_rejected_detailed',
        'header' => 'Verification Update Required',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your broker account could not be verified due to:</p><ul style="font-size:16px;color:#555;line-height:1.8;padding-left:20px"><li>Incomplete documentation</li><li>Invalid ID proofs</li><li>Incorrect profile information</li></ul><p style="font-size:16px;color:#555;line-height:1.6">Kindly update your documents from your dashboard and resubmit for verification.</p><p style="font-size:16px;color:#555;line-height:1.6">We are here to assist if needed.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>Support Team – {{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    
    // 4. SITE VISIT CREATED
    [
        'key' => 'site_visit_created_short',
        'header' => 'Site Visit Scheduled',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your site visit for <strong>{{project_name}}</strong> is scheduled on <strong>{{date_time}}</strong>.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'site_visit_created_medium',
        'header' => 'Site Visit Confirmed',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Thank you for your interest. Your site visit is scheduled on <strong>{{date_time}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Our representative <strong>{{agent_name}}</strong> will assist you.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'site_visit_created_detailed',
        'header' => 'Site Visit Confirmation',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We are glad to confirm your site visit for <strong>{{project_name}}</strong> on <strong>{{date_time}}</strong>.</p><div style="background:#f0f8ff;border:2px solid #4a90e2;border-radius:8px;padding:20px;margin:20px 0"><h3 style="color:#2c5aa0;margin:0 0 15px 0;font-size:18px">Your Assigned Consultant:</h3><p style="margin:8px 0;font-size:16px"><strong>Name:</strong> {{agent_name}}</p><p style="margin:8px 0;font-size:16px"><strong>Mobile:</strong> {{agent_phone}}</p></div><p style="font-size:16px;color:#555;line-height:1.6">We look forward to showing you the property.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>{{company_name}} Team</strong></p>',
        'type' => 'info'
    ],
    
    // 5. CUSTOMER LOCK-IN REMINDER
    [
        'key' => 'customer_lockin_reminder_short',
        'header' => 'Lock-In Reminder',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your lock-in date is approaching. Please confirm your decision.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    [
        'key' => 'customer_lockin_reminder_medium',
        'header' => 'Lock-In Reminder',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">This is a reminder that your selected unit is in lock-in till <strong>{{lockin_date}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Kindly confirm to avoid release.</p><p style="font-size:16px;color:#555;margin-top:20px">Thank you,<br><strong>{{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    [
        'key' => 'customer_lockin_reminder_detailed',
        'header' => 'Important: Lock-In Window Closing',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Your chosen unit at <strong>{{project_name}}</strong> is reserved under lock-in until <strong>{{lockin_date}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Please confirm your booking decision to ensure continued availability.</p><p style="font-size:16px;color:#555;line-height:1.6">Feel free to contact us for clarifications.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'warning'
    ],
    
    // 6. CUSTOMER WON
    [
        'key' => 'customer_won_short',
        'header' => 'Congratulations!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Thank you for choosing <strong>{{company_name}}</strong>.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team</strong></p>',
        'type' => 'success'
    ],
    [
        'key' => 'customer_won_medium',
        'header' => 'Booking Confirmed!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We are delighted to confirm your booking at <strong>{{project_name}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Our team will contact you for next steps.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'success'
    ],
    [
        'key' => 'customer_won_detailed',
        'header' => '🎉 Congratulations!',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Thank you for placing your trust in us.</p><p style="font-size:16px;color:#555;line-height:1.6">Your unit booking at <strong>{{project_name}}</strong> is successfully completed.</p><p style="font-size:16px;color:#555;margin:20px 0"><strong>Next steps include:</strong></p><ul style="font-size:16px;color:#555;line-height:1.8;padding-left:20px"><li>✅ Documentation</li><li>✅ Payment schedule</li><li>✅ Welcome kit</li><li>✅ Project updates</li></ul><p style="font-size:16px;color:#555;line-height:1.6">Your relationship manager will connect shortly.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>{{company_name}} Team</strong></p>',
        'type' => 'success'
    ],
    
    // 7. CUSTOMER LOST
    [
        'key' => 'customer_lost_short',
        'header' => 'Thank You',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We appreciate your time and hope to assist you again in future.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'customer_lost_medium',
        'header' => 'Thank You for Considering Us',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We respect your decision and thank you for engaging with us.</p><p style="font-size:16px;color:#555;line-height:1.6">Feel free to reach out anytime.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'customer_lost_detailed',
        'header' => 'We Value Your Time',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Thank you for considering <strong>{{project_name}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Although the deal could not proceed, we truly appreciate your time.</p><p style="font-size:16px;color:#555;line-height:1.6">We would be happy to help with future requirements.</p><p style="font-size:16px;color:#555;margin-top:20px">Best regards,<br><strong>{{company_name}} Team</strong></p>',
        'type' => 'info'
    ],
    
    // 8. RATE REVISION - BROKER
    [
        'key' => 'rate_revision_broker_short',
        'header' => 'Price Update',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hi <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Prices updated for <strong>{{project_name}}</strong>. Please check inventory.</p><p style="font-size:16px;color:#555;margin-top:20px">– <strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'rate_revision_broker_medium',
        'header' => 'Rate Revision Alert',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We have updated pricing for <strong>{{project_name}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">Please log in to view revised details.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'rate_revision_broker_detailed',
        'header' => 'New Pricing Released',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{broker_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">Please note that prices for <strong>{{project_name}}</strong> have been revised.</p><p style="font-size:16px;color:#555;margin:20px 0">Updated information is available in your dashboard, including:</p><ul style="font-size:16px;color:#555;line-height:1.8;padding-left:20px"><li>✅ New inventory pricing</li><li>✅ Offers</li><li>✅ Policy changes</li></ul><p style="font-size:16px;color:#555;line-height:1.6">Kindly share with your customers.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    
    // 9. RATE REVISION - CUSTOMER
    [
        'key' => 'rate_revision_customer_short',
        'header' => 'Updated Pricing',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">The project pricing for <strong>{{project_name}}</strong> has been updated.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'rate_revision_customer_medium',
        'header' => 'New Price Update',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We want to inform you that pricing for <strong>{{project_name}}</strong> has been revised recently.</p><p style="font-size:16px;color:#555;line-height:1.6">Let us know if you wish to re-evaluate options.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'rate_revision_customer_detailed',
        'header' => 'Updated Prices Announced',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{customer_name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We would like to inform you that new pricing has been rolled out for <strong>{{project_name}}</strong>.</p><p style="font-size:16px;color:#555;line-height:1.6">If you want updated brochures, availability, or assistance picking units, we are here to help.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>{{company_name}} Team</strong></p>',
        'type' => 'info'
    ],
    
    // 10. CUSTOM GENERIC
    [
        'key' => 'custom_generic_short',
        'header' => 'Update from {{company_name}}',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Hello <strong>{{name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">{{custom_message}}</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>Team</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'custom_generic_medium',
        'header' => 'Important Notification',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">This is regarding: <strong>{{custom_message}}</strong></p><p style="font-size:16px;color:#555;line-height:1.6">Let us know if you need further support.</p><p style="font-size:16px;color:#555;margin-top:20px">Regards,<br><strong>{{company_name}}</strong></p>',
        'type' => 'info'
    ],
    [
        'key' => 'custom_generic_detailed',
        'header' => 'Notification – {{custom_title}}',
        'body' => '<p style="font-size:16px;color:#333;margin:15px 0">Dear <strong>{{name}}</strong>,</p><p style="font-size:16px;color:#555;line-height:1.6">We would like to share the following update with you:</p><p style="font-size:16px;color:#555;line-height:1.6;background:#f9f9f9;padding:15px;border-radius:6px;border-left:4px solid #D22027">{{custom_message}}</p><p style="font-size:16px;color:#555;line-height:1.6">Please feel free to reply if you need any action or clarification.</p><p style="font-size:16px;color:#555;margin-top:20px">Warm regards,<br><strong>Team {{company_name}}</strong></p>',
        'type' => 'info'
    ],
];

// Update all templates
$updated = 0;
$failed = 0;

foreach($templates as $templateData) {
    $template = EmailTemplate::where('template_key', $templateData['key'])->first();
    if ($template) {
        $template->body = getProfessionalBody(
            $templateData['header'],
            $templateData['body'],
            $templateData['type']
        );
        $template->save();
        echo "✅ Updated: {$template->template_name}\n";
        $updated++;
    } else {
        echo "❌ Not found: {$templateData['key']}\n";
        $failed++;
    }
}

echo "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "✅ Successfully updated: {$updated} templates\n";
if ($failed > 0) {
    echo "❌ Failed: {$failed} templates\n";
}
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "\n🎉 All professional templates update completed!\n";