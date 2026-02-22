<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\AnnouncementUserTracking;
use App\Models\AnnouncementSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AnnouncementService
{
    /**
     * Get eligible announcements for a user (popups that should be shown).
     */
    public function getEligiblePopups(User $user, bool $isLogin = false): array
    {
        if (!AnnouncementSetting::isPopupEnabled()) {
            return [];
        }

        $eligible = [];
        $settings = AnnouncementSetting::getSettings();

        // Get active announcements with popup enabled
        $announcements = Announcement::active()
            ->withPopup()
            ->get();

        foreach ($announcements as $announcement) {
            if (!$announcement->shouldShowPopupToUser($user)) {
                continue;
            }

            $tracking = AnnouncementUserTracking::firstOrCreate([
                'announcement_id' => $announcement->id,
                'user_id' => $user->id,
            ]);

            // Check if should show based on frequency
            if ($this->shouldShowBasedOnFrequency($announcement, $tracking, $user, $isLogin, $settings)) {
                // Check throttling (min interval)
                if ($this->canShowNow($tracking, $settings)) {
                    $eligible[] = $announcement;
                }
            }
        }

        return $eligible;
    }

    /**
     * Check if announcement should show based on frequency rules.
     */
    protected function shouldShowBasedOnFrequency(
        Announcement $announcement,
        AnnouncementUserTracking $tracking,
        User $user,
        bool $isLogin,
        AnnouncementSetting $settings
    ): bool {
        // If acknowledged and not sticky, don't show
        if ($tracking->is_acknowledged && !$announcement->popup_sticky_until_acknowledged) {
            return false;
        }

        // Check remind later
        if ($tracking->remind_later_at && now() < $tracking->remind_later_at) {
            return false;
        }

        switch ($announcement->popup_frequency) {
            case 'once':
                return $tracking->shows_sent === 0;

            case 'n_times':
                $maxShows = $announcement->popup_max_shows_per_user 
                    ?? $announcement->popup_frequency_value 
                    ?? $settings->global_max_shows_per_user 
                    ?? 1;
                return $tracking->shows_sent < $maxShows;

            case 'next_n_logins':
                if (!$isLogin) {
                    return false; // Only show on login
                }
                $maxLogins = $announcement->popup_frequency_value ?? 1;
                return $tracking->login_count_shown < $maxLogins;

            case 'every_x_hours':
                if (!$tracking->last_shown_at) {
                    return true; // First time
                }
                $hours = $announcement->popup_frequency_value ?? 24;
                $nextShowTime = $tracking->last_shown_at->copy()->addHours($hours);
                return now() >= $nextShowTime;

            case 'until_acknowledged':
                return !$tracking->is_acknowledged;

            default:
                return false;
        }
    }

    /**
     * Check if popup can be shown now (throttling check).
     */
    protected function canShowNow(AnnouncementUserTracking $tracking, AnnouncementSetting $settings): bool
    {
        if (!$tracking->last_shown_at) {
            return true; // Never shown before
        }

        $minIntervalMinutes = $settings->min_interval_between_popups_minutes ?? 60;
        $nextShowTime = $tracking->last_shown_at->copy()->addMinutes($minIntervalMinutes);

        return now() >= $nextShowTime;
    }

    /**
     * Mark announcement as shown to user.
     */
    public function markAsShown(Announcement $announcement, User $user, bool $isLogin = false): void
    {
        $tracking = AnnouncementUserTracking::firstOrCreate([
            'announcement_id' => $announcement->id,
            'user_id' => $user->id,
        ]);

        if ($isLogin && $announcement->popup_frequency === 'next_n_logins') {
            $tracking->incrementLoginCount();
        } else {
            $tracking->markAsShown();
        }
    }

    /**
     * Mark announcement as acknowledged by user.
     */
    public function acknowledge(Announcement $announcement, User $user): void
    {
        $tracking = AnnouncementUserTracking::firstOrCreate([
            'announcement_id' => $announcement->id,
            'user_id' => $user->id,
        ]);

        $tracking->markAsAcknowledged();
    }

    /**
     * Mark remind later.
     */
    public function remindLater(Announcement $announcement, User $user, int $minutes = 60): void
    {
        $tracking = AnnouncementUserTracking::firstOrCreate([
            'announcement_id' => $announcement->id,
            'user_id' => $user->id,
        ]);

        $tracking->markRemindLater($minutes);
    }
}
