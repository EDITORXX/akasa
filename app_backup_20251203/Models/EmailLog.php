<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'automation_id',
        'template_id',
        'trigger_type',
        'recipient_email',
        'recipient_name',
        'subject',
        'body',
        'variables_used',
        'status',
        'error_message',
        'sent_at',
        'retry_count',
        'last_retry_at',
    ];

    protected $casts = [
        'variables_used' => 'array',
        'sent_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'retry_count' => 'integer',
    ];

    /**
     * Get the automation for this log.
     */
    public function automation()
    {
        return $this->belongsTo(EmailAutomation::class);
    }

    /**
     * Get the template for this log.
     */
    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }

    /**
     * Mark email as sent.
     */
    public function markAsSent(): void
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    /**
     * Mark email as failed.
     */
    public function markAsFailed(string $errorMessage): void
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'retry_count' => $this->retry_count + 1,
            'last_retry_at' => now(),
        ]);
    }
}

