<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPermissionService;
use App\Models\ColorSetting;
use Illuminate\Http\Request;

class ColorSettingController extends Controller
{
    protected $adminPermissionService;

    public function __construct(AdminPermissionService $adminPermissionService)
    {
        $this->adminPermissionService = $adminPermissionService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        
        // Check if Admin user has permission to access this section
        if (!$this->adminPermissionService->canAccessSection($user, 'color_settings')) {
            abort(403, 'You do not have permission to access Color Settings.');
        }
        
        $colors = ColorSetting::orderBy('category')
            ->orderBy('display_order')
            ->get()
            ->groupBy('category');
        
        return view('admin.color-settings.index', [
            'colors' => $colors,
            'canUpdate' => $this->adminPermissionService->canPerformAction($user, 'color_settings', 'update'),
            'canUpdateBulk' => $this->adminPermissionService->canPerformAction($user, 'color_settings', 'update_bulk'),
            'canReset' => $this->adminPermissionService->canPerformAction($user, 'color_settings', 'reset'),
        ]);
    }

    /**
     * Update all colors in bulk.
     */
    public function updateBulk(Request $request)
    {
        $user = auth()->user();
        
        // Check if Admin user can update bulk settings
        if (!$this->adminPermissionService->canPerformAction($user, 'color_settings', 'update_bulk')) {
            abort(403, 'You do not have permission to update color settings in bulk.');
        }
        
        $request->validate([
            'colors' => 'required|array',
            'colors.*' => 'required|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
        ]);

        foreach ($request->colors as $key => $color) {
            ColorSetting::where('setting_key', $key)
                ->update(['color_value' => $color]);
        }

        // Clear cache
        cache()->forget('color_settings');
        cache()->forget('app.color_settings');

        return redirect()->route('admin.color-settings.index')
            ->with('success', 'Color settings updated successfully!');
    }

    /**
     * Update a single color setting.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'color_value' => 'required|regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/',
        ]);

        $setting = ColorSetting::findOrFail($id);
        $setting->update([
            'color_value' => $request->color_value,
        ]);

        // Clear cache
        cache()->forget('color_settings');
        cache()->forget('app.color_settings');

        return response()->json([
            'success' => true,
            'message' => 'Color updated successfully!',
            'color' => $setting->color_value,
        ]);
    }

    /**
     * Reset all colors to default.
     */
    public function reset()
    {
        // Default colors
        $defaults = [
            'header_text_color' => '#FFFFFF',
            'header_background_color' => '#D22027',
            'primary_color' => '#D22027',
            'primary_hover_color' => '#E43A3E',
            'link_color' => '#D22027',
            'link_hover_color' => '#B01D23',
            'button_primary_color' => '#D22027',
            'button_primary_hover_color' => '#E43A3E',
            'text_color' => '#333333',
            'background_color' => '#FFFFFF',
        ];

        foreach ($defaults as $key => $value) {
            ColorSetting::where('setting_key', $key)
                ->update(['color_value' => $value]);
        }

        // Clear cache
        cache()->forget('color_settings');
        cache()->forget('app.color_settings');

        return redirect()->route('admin.color-settings.index')
            ->with('success', 'All colors reset to default values!');
    }
}
