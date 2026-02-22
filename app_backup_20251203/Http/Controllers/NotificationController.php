<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use App\Models\Broker;
use Illuminate\Http\Request;

/**
 * Notification Controller
 * 
 * Handles broker notifications.
 */
class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get unread notifications for broker.
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isBroker() || !$user->broker_id) {
            return response()->json(['notifications' => []]);
        }
        
        $broker = Broker::find($user->broker_id);
        if (!$broker) {
            return response()->json(['notifications' => []]);
        }
        
        $notifications = $this->notificationService->getUnreadNotifications($broker->id, 20);
        
        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $notifications->count(),
        ]);
    }

    /**
     * Mark notification as read.
     * 
     * @param int $id Notification ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAsRead($id)
    {
        $this->notificationService->markAsRead($id);
        
        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function markAllAsRead()
    {
        $user = auth()->user();
        
        if (!$user->isBroker() || !$user->broker_id) {
            return response()->json(['success' => false, 'message' => 'Not a broker']);
        }
        
        $broker = Broker::find($user->broker_id);
        if (!$broker) {
            return response()->json(['success' => false]);
        }
        
        $count = $this->notificationService->markAllAsRead($broker->id);
        
        return response()->json(['success' => true, 'count' => $count]);
    }

    /**
     * Show notification preferences page.
     * 
     * @return \Illuminate\View\View
     */
    public function preferences()
    {
        $user = auth()->user();
        
        if (!$user->isBroker() || !$user->broker_id) {
            return redirect()->route('dashboard.index')
                ->with('error', 'You are not associated with a broker account.');
        }
        
        return view('notifications.preferences');
    }

    /**
     * Update notification preferences.
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePreferences(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isBroker() || !$user->broker_id) {
            return redirect()->route('dashboard.index')
                ->with('error', 'You are not associated with a broker account.');
        }
        
        $broker = Broker::findOrFail($user->broker_id);
        
        $preferences = \App\Models\BrokerNotificationPreference::firstOrCreate(
            ['broker_id' => $broker->id]
        );
        
        $preferences->update([
            'email_enabled' => $request->has('email_enabled'),
            'sms_enabled' => $request->has('sms_enabled'),
            'in_app_enabled' => $request->has('in_app_enabled'),
            'notify_registration_successful' => $request->has('notify_registration_successful'),
            'notify_verification_approved' => true, // Always enabled
            'notify_verification_rejected' => true, // Always enabled
            'notify_new_lead' => $request->has('notify_new_lead'),
            'notify_direct_visit_assigned' => $request->has('notify_direct_visit_assigned'),
            'notify_lockin_expires_soon' => $request->has('notify_lockin_expires_soon'),
            'notify_employee_added' => $request->has('notify_employee_added'),
            'notify_pin_reset' => $request->has('notify_pin_reset'),
            'daily_digest_enabled' => $request->has('daily_digest_enabled'),
            'digest_time' => $request->get('digest_time', '09:00'),
            'language' => $request->get('language', 'en'),
        ]);
        
        return redirect()->route('notifications.preferences')
            ->with('success', 'Notification preferences updated successfully.');
    }
}
