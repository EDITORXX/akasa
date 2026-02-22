<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\AnnouncementSetting;
use App\Models\User;
use App\Models\Broker;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of announcements.
     */
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        // Check if user can create announcements
        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to access announcements.');
        }

        $announcements = Announcement::orderBy('created_at', 'desc')
            ->with('creator')
            ->paginate(20);

        return view('admin.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    /**
     * Show the form for creating a new announcement.
     */
    public function create()
    {
        $user = auth()->user();
        $role = $user->role;

        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to create announcements.');
        }

        $settings = AnnouncementSetting::getSettings();
        $canUsePopupSettings = AnnouncementSetting::canUsePopupSettings($role);

        // Get users and brokers for recipient selection
        $users = User::where('is_active', true)->orderBy('username')->get();
        $brokers = Broker::where('verification_status', 'verified')
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get();

        return view('admin.announcements.create', [
            'announcement' => new Announcement(),
            'settings' => $settings,
            'canUsePopupSettings' => $canUsePopupSettings,
            'users' => $users,
            'brokers' => $brokers,
        ]);
    }

    /**
     * Store a newly created announcement.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        $role = $user->role;

        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to create announcements.');
        }

        $settings = AnnouncementSetting::getSettings();
        $canUsePopupSettings = AnnouncementSetting::canUsePopupSettings($role);

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'recipient_roles' => 'nullable|array',
            'recipient_roles.*' => 'string|in:admin,manager,broker,crm',
            'recipient_user_ids' => 'nullable|array',
            'recipient_broker_ids' => 'nullable|array',
            'status' => 'required|in:draft,published,archived',
            'expires_at' => 'nullable|date',
            'popup_enabled' => 'boolean',
            'popup_frequency' => 'nullable|in:once,n_times,next_n_logins,every_x_hours,until_acknowledged',
            'popup_frequency_value' => 'nullable|integer|min:1|max:99',
            'popup_max_shows_per_user' => 'nullable|integer|min:1',
            'popup_sticky_until_acknowledged' => 'boolean',
            'popup_start_datetime' => 'nullable|date',
            'popup_end_datetime' => 'nullable|date|after:popup_start_datetime',
            'send_notification' => 'boolean',
            'send_email' => 'boolean',
        ]);

        // Check popup feature enabled
        if ($request->popup_enabled && !$settings->popup_feature_enabled) {
            return back()->withErrors(['popup_enabled' => 'Popup feature is disabled by admin.'])->withInput();
        }

        // Check if user can use popup settings
        if ($request->popup_enabled && !$canUsePopupSettings) {
            return back()->withErrors(['popup_enabled' => 'You do not have permission to use popup settings.'])->withInput();
        }

        $data = $request->all();
        $data['created_by'] = $user->id;
        $data['created_by_role'] = $role;

        // Set published_at if status is published
        if ($request->status === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    /**
     * Display the specified announcement.
     */
    public function show($id)
    {
        $announcement = Announcement::with('creator', 'userTrackings.user')->findOrFail($id);
        
        return view('admin.announcements.show', [
            'announcement' => $announcement,
        ]);
    }

    /**
     * Show the form for editing the specified announcement.
     */
    public function edit($id)
    {
        $user = auth()->user();
        $role = $user->role;

        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to edit announcements.');
        }

        $announcement = Announcement::findOrFail($id);
        $settings = AnnouncementSetting::getSettings();
        $canUsePopupSettings = AnnouncementSetting::canUsePopupSettings($role);

        // Get users and brokers for recipient selection
        $users = User::where('is_active', true)->orderBy('username')->get();
        $brokers = Broker::where('verification_status', 'verified')
            ->where('status', 'active')
            ->orderBy('company_name')
            ->get();

        return view('admin.announcements.edit', [
            'announcement' => $announcement,
            'settings' => $settings,
            'canUsePopupSettings' => $canUsePopupSettings,
            'users' => $users,
            'brokers' => $brokers,
        ]);
    }

    /**
     * Update the specified announcement.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $role = $user->role;

        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to update announcements.');
        }

        $announcement = Announcement::findOrFail($id);
        $settings = AnnouncementSetting::getSettings();
        $canUsePopupSettings = AnnouncementSetting::canUsePopupSettings($role);

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'recipient_roles' => 'nullable|array',
            'recipient_roles.*' => 'string|in:admin,manager,broker,crm',
            'recipient_user_ids' => 'nullable|array',
            'recipient_broker_ids' => 'nullable|array',
            'status' => 'required|in:draft,published,archived',
            'expires_at' => 'nullable|date',
            'popup_enabled' => 'boolean',
            'popup_frequency' => 'nullable|in:once,n_times,next_n_logins,every_x_hours,until_acknowledged',
            'popup_frequency_value' => 'nullable|integer|min:1|max:99',
            'popup_max_shows_per_user' => 'nullable|integer|min:1',
            'popup_sticky_until_acknowledged' => 'boolean',
            'popup_start_datetime' => 'nullable|date',
            'popup_end_datetime' => 'nullable|date|after:popup_start_datetime',
            'send_notification' => 'boolean',
            'send_email' => 'boolean',
            'reset_tracking_on_update' => 'boolean',
        ]);

        // Check popup feature enabled
        if ($request->popup_enabled && !$settings->popup_feature_enabled) {
            return back()->withErrors(['popup_enabled' => 'Popup feature is disabled by admin.'])->withInput();
        }

        // Check if user can use popup settings
        if ($request->popup_enabled && !$canUsePopupSettings) {
            return back()->withErrors(['popup_enabled' => 'You do not have permission to use popup settings.'])->withInput();
        }

        $data = $request->all();

        // Set published_at if status is published and wasn't published before
        if ($request->status === 'published' && !$announcement->published_at) {
            $data['published_at'] = now();
        }

        // Reset tracking if requested
        if ($request->reset_tracking_on_update) {
            $announcement->userTrackings()->delete();
        }

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    /**
     * Remove the specified announcement.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $role = $user->role;

        if (!AnnouncementSetting::canCreate($role)) {
            abort(403, 'You do not have permission to delete announcements.');
        }

        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    /**
     * Show announcement settings page.
     */
    public function settings()
    {
        $user = auth()->user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Only admin can access announcement settings.');
        }

        $settings = AnnouncementSetting::getSettings();

        return view('admin.announcements.settings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Update announcement settings.
     */
    public function updateSettings(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Only admin can update announcement settings.');
        }

        $request->validate([
            'announcements_module_enabled' => 'boolean',
            'popup_feature_enabled' => 'boolean',
            'allowed_creator_roles' => 'required|array',
            'allowed_creator_roles.*' => 'string|in:admin,manager,crm',
            'popup_settings_access' => 'required|in:all_creators,admin_only,admin_manager',
            'default_popup_frequency' => 'required|in:once,n_times,next_n_logins,every_x_hours,until_acknowledged',
            'default_popup_frequency_value' => 'nullable|integer|min:1|max:99',
            'global_max_shows_per_user' => 'nullable|integer|min:1',
            'min_interval_between_popups_minutes' => 'required|integer|min:1',
            'default_send_email' => 'boolean',
        ]);

        $settings = AnnouncementSetting::getSettings();
        $settings->update($request->all());

        return redirect()->route('admin.announcements.settings')
            ->with('success', 'Announcement settings updated successfully.');
    }
}