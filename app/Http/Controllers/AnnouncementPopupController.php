<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementSetting;
use App\Services\AnnouncementService;
use Illuminate\Http\Request;

class AnnouncementPopupController extends Controller
{
    protected $announcementService;

    public function __construct(AnnouncementService $announcementService)
    {
        $this->announcementService = $announcementService;
    }

    /**
     * Get eligible popups for current user.
     */
    public function getEligiblePopups(Request $request)
    {
        if (!AnnouncementSetting::isPopupEnabled()) {
            return response()->json(['popups' => []]);
        }

        $user = auth()->user();
        $isLogin = $request->get('is_login', false);

        $popups = $this->announcementService->getEligiblePopups($user, $isLogin);

        $popupData = [];
        foreach ($popups as $announcement) {
            $popupData[] = [
                'id' => $announcement->id,
                'title' => $announcement->title,
                'message' => $announcement->message,
                'description' => $announcement->description,
                'frequency' => $announcement->popup_frequency,
                'frequency_value' => $announcement->popup_frequency_value,
                'sticky_until_acknowledged' => $announcement->popup_sticky_until_acknowledged,
            ];
        }

        return response()->json([
            'popups' => $popupData,
        ]);
    }

    /**
     * Mark popup as shown.
     */
    public function markAsShown(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = auth()->user();
        $isLogin = $request->get('is_login', false);

        $this->announcementService->markAsShown($announcement, $user, $isLogin);

        return response()->json(['success' => true]);
    }

    /**
     * Acknowledge announcement.
     */
    public function acknowledge(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = auth()->user();

        $this->announcementService->acknowledge($announcement, $user);

        return response()->json(['success' => true, 'message' => 'Announcement acknowledged.']);
    }

    /**
     * Remind later.
     */
    public function remindLater(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = auth()->user();
        $minutes = $request->get('minutes', 60);

        $this->announcementService->remindLater($announcement, $user, $minutes);

        return response()->json(['success' => true, 'message' => 'Reminder set.']);
    }
}