<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailAutomation extends Model
{
    use HasFactory;

    protected $fillable = [
        'automation_key',
        'automation_name',
        'description',
        'trigger_type',
        'trigger_conditions',
        'email_template_id',
        'recipients',
        'recipient_roles',
        'custom_recipients',
        'is_enabled',
        'is_system_automation',
        'priority',
    ];

    protected $casts = [
        'trigger_conditions' => 'array',
        'recipients' => 'array',
        'recipient_roles' => 'array',
        'custom_recipients' => 'array',
        'is_enabled' => 'boolean',
        'is_system_automation' => 'boolean',
        'priority' => 'integer',
    ];

    /**
     * Get the email template for this automation.
     */
    public function emailTemplate()
    {
        return $this->belongsTo(EmailTemplate::class);
    }

    /**
     * Get the email logs for this automation.
     */
    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    /**
     * Check if automation should be triggered.
     */
    public function shouldTrigger(array $eventData): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        // Check trigger conditions
        if ($this->trigger_conditions) {
            foreach ($this->trigger_conditions as $condition) {
                if (!$this->checkCondition($condition, $eventData)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Check a single condition.
     */
    protected function checkCondition(array $condition, array $eventData): bool
    {
        $field = $condition['field'] ?? null;
        $operator = $condition['operator'] ?? '=';
        $value = $condition['value'] ?? null;

        if (!$field || !isset($eventData[$field])) {
            return false;
        }

        $eventValue = $eventData[$field];

        switch ($operator) {
            case '=':
                return $eventValue == $value;
            case '!=':
                return $eventValue != $value;
            case '>':
                return $eventValue > $value;
            case '<':
                return $eventValue < $value;
            case '>=':
                return $eventValue >= $value;
            case '<=':
                return $eventValue <= $value;
            case 'in':
                return in_array($eventValue, (array)$value);
            case 'not_in':
                return !in_array($eventValue, (array)$value);
            default:
                return false;
        }
    }
}

