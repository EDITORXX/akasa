<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementUserTracking extends Model
{
    use HasFactory;

    protected $table = 'announcement_user_tracking';

    protected $fillable = [
        'announcement_id',
        'user_id',
        'shows_sent',
        'last_shown_at',
        'first_shown_at',
        'acknowledged_at',
        'remind_later_at',
        'login_count_shown',
        'is_acknowledged',
        'is_dismissed',
    ];

    protected $casts = [
        'shows_sent' => 'integer',
        'login_count_shown' => 'integer',
        'is_acknowledged' => 'boolean',
        'is_dismissed' => 'boolean',
        'last_shown_at' => 'datetime',
        'first_shown_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'remind_later_at' => 'datetime',
    ];

    /**
     * Get the announcement.
     */
    public function announcement()
    {
        return $this->belongsTo(Announcement::class);
    }

    /**
     * Get the user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark as shown (increment counter).
     */
    public function markAsShown()
    {
        $now = now();
        $this->update([
            'shows_sent' => $this->shows_sent + 1,
            'last_shown_at' => $now,
            'first_shown_at' => $this->first_shown_at ?? $now,
        ]);
    }

    /**
     * Mark as acknowledged.
     */
    public function markAsAcknowledged()
    {
        $this->update([
            'is_acknowledged' => true,
            'acknowledged_at' => now(),
        ]);
    }

    /**
     * Mark remind later.
     */
    public function markRemindLater($minutes = 60)
    {
        $this->update([
            'remind_later_at' => now()->addMinutes($minutes),
        ]);
    }

    /**
     * Increment login count.
     */
    public function incrementLoginCount()
    {
        $this->increment('login_count_shown');
        $this->markAsShown();
    }
}