<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Support Activity Log Model
 * 
 * Logs all actions performed by support users.
 */
class SupportActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'support_user_id',
        'action_type',
        'module_name',
        'entity_type',
        'entity_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'request_url',
        'request_method',
        'status',
        'error_message',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the support user who performed the action.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function supportUser()
    {
        return $this->belongsTo(User::class, 'support_user_id');
    }

    /**
     * Scope to filter by support user.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('support_user_id', $userId);
    }

    /**
     * Scope to filter by module.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $moduleName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForModule($query, $moduleName)
    {
        return $query->where('module_name', $moduleName);
    }

    /**
     * Scope to filter by action type.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $actionType
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActionType($query, $actionType)
    {
        return $query->where('action_type', $actionType);
    }
}

