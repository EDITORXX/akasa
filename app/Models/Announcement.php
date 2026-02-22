<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'description',
        'recipient_roles',
        'recipient_user_ids',
        'recipient_broker_ids',
        'status',
        'published_at',
        'expires_at',
        'popup_enabled',
        'popup_frequency',
        'popup_frequency_value',
        'popup_max_shows_per_user',
        'popup_sticky_until_acknowledged',
        'popup_start_datetime',
        'popup_end_datetime',
        'send_notification',
        'send_email',
        'created_by',
        'created_by_role',
        'reset_tracking_on_update',
    ];

    protected $casts = [
        'recipient_roles' => 'array',
        'recipient_user_ids' => 'array',
        'recipient_broker_ids' => 'array',
        'popup_enabled' => 'boolean',
        'popup_sticky_until_acknowledged' => 'boolean',
        'send_notification' => 'boolean',
        'send_email' => 'boolean',
        'reset_tracking_on_update' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'popup_start_datetime' => 'datetime',
        'popup_end_datetime' => 'datetime',
        'popup_frequency_value' => 'integer',
        'popup_max_shows_per_user' => 'integer',
    ];

    /**
     * Get the user who created this announcement.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all user tracking records for this announcement.
     */
    public function userTrackings()
    {
        return $this->hasMany(AnnouncementUserTracking::class);
    }

    /**
     * Get tracking record for a specific user.
     */
    public function userTracking($userId)
    {
        return $this->userTrackings()->where('user_id', $userId)->first();
    }

    /**
     * Scope to get published announcements.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where(function($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Scope to get active announcements (published and not expired).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->published()
            ->where('published_at', '<=', now());
    }

    /**
     * Scope to get announcements with popup enabled.
     */
    public function scopeWithPopup(Builder $query): Builder
    {
        return $query->where('popup_enabled', true);
    }

    /**
     * Check if announcement is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'published' 
            && $this->published_at 
            && $this->published_at <= now()
            && (!$this->expires_at || $this->expires_at > now());
    }

    /**
     * Check if announcement should show popup to a user.
     */
    public function shouldShowPopupToUser(User $user): bool
    {
        if (!$this->isActive() || !$this->popup_enabled) {
            return false;
        }

        // Check recipient eligibility
        if (!$this->isRecipient($user)) {
            return false;
        }

        $tracking = $this->userTracking($user->id);

        // If acknowledged and not sticky, don't show
        if ($tracking && $tracking->is_acknowledged && !$this->popup_sticky_until_acknowledged) {
            return false;
        }

        // If dismissed, don't show
        if ($tracking && $tracking->is_dismissed) {
            return false;
        }

        // Check schedule window
        if ($this->popup_start_datetime && now() < $this->popup_start_datetime) {
            return false;
        }
        if ($this->popup_end_datetime && now() > $this->popup_end_datetime) {
            return false;
        }

        return true;
    }

    /**
     * Check if user is a recipient of this announcement.
     */
    public function isRecipient(User $user): bool
    {
        // Check role-based recipients
        if ($this->recipient_roles && is_array($this->recipient_roles)) {
            if (in_array($user->role, $this->recipient_roles)) {
                return true;
            }
        }

        // Check specific user IDs
        if ($this->recipient_user_ids && is_array($this->recipient_user_ids)) {
            if (in_array($user->id, $this->recipient_user_ids)) {
                return true;
            }
        }

        // Check broker-based recipients
        if ($this->recipient_broker_ids && is_array($this->recipient_broker_ids) && $user->broker_id) {
            if (in_array($user->broker_id, $this->recipient_broker_ids)) {
                return true;
            }
        }

        return false;
    }
}