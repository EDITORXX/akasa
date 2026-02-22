<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_key',
        'template_name',
        'subject',
        'body',
        'header_image',
        'footer_image',
        'footer_text',
        'variables',
        'is_system_template',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_system_template' => 'boolean',
    ];

    /**
     * Get the automations using this template.
     */
    public function automations()
    {
        return $this->hasMany(EmailAutomation::class);
    }

    /**
     * Get the email logs for this template.
     */
    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    /**
     * Replace variables in template content.
     */
    public function replaceVariables(array $variables): array
    {
        $subject = $this->subject;
        $body = $this->body;
        $footerText = $this->footer_text ?? '';

        foreach ($variables as $key => $value) {
            $subject = str_replace('{{' . $key . '}}', $value, $subject);
            $body = str_replace('{{' . $key . '}}', $value, $body);
            $footerText = str_replace('{{' . $key . '}}', $value, $footerText);
        }

        return [
            'subject' => $subject,
            'body' => $body,
            'footer_text' => $footerText,
        ];
    }
}

