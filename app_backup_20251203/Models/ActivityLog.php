<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Activity Log Model
 * 
 * Comprehensive activity logging for audit trail and system monitoring.
 */
class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action_type',
        'entity_type',
        'entity_id',
        'description',
        'old_values',
        'new_values',
        'metadata',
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
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who performed the action.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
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

    /**
     * Scope to filter by entity type.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $entityType
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEntityType($query, $entityType)
    {
        return $query->where('entity_type', $entityType);
    }

    /**
     * Scope to filter by user.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter by date range.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $startDate
     * @param string $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope to filter by status.
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $status
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get human-readable action type.
     * 
     * @return string
     */
    public function getActionTypeLabelAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->action_type));
    }

    /**
     * Get entity name if available.
     * 
     * @return string|null
     */
    public function getEntityNameAttribute()
    {
        if (!$this->entity_type || !$this->entity_id) {
            return null;
        }

        try {
            $modelClass = 'App\\Models\\' . $this->entity_type;
            if (class_exists($modelClass)) {
                $entity = $modelClass::find($this->entity_id);
                if ($entity) {
                    // Try to get name or title field
                    if (isset($entity->name)) {
                        return $entity->name;
                    }
                    if (isset($entity->client_name)) {
                        return $entity->client_name;
                    }
                    if (isset($entity->company_name)) {
                        return $entity->company_name;
                    }
                    if (isset($entity->username)) {
                        return $entity->username;
                    }
                    return "#{$this->entity_id}";
                }
            }
        } catch (\Exception $e) {
            // Return null if entity not found or error
        }

        return null;
    }
}

