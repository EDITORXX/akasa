<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DashboardWidget;
use Illuminate\Http\Request;

class DashboardWidgetController extends Controller
{
    /**
     * Display widget management page.
     */
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;
        
        // Filter widgets based on role
        $widgets = DashboardWidget::orderBy('display_order')->get();
        
        // If manager, only show widgets visible to manager
        if ($role === 'manager') {
            $widgets = $widgets->filter(function($widget) {
                return $widget->visible_to_roles === null || in_array('manager', $widget->visible_to_roles ?? []);
            });
        }
        
        // If broker, only show widgets visible to broker
        if ($role === 'broker') {
            $widgets = $widgets->filter(function($widget) {
                return $widget->visible_to_roles === null || in_array('broker', $widget->visible_to_roles ?? []);
            });
        }
        
        return view('admin.dashboard-widgets.index', [
            'widgets' => $widgets,
        ]);
    }

    /**
     * Show form for creating/editing widget.
     */
    public function create()
    {
        return view('admin.dashboard-widgets.form', [
            'widget' => new DashboardWidget(),
        ]);
    }

    /**
     * Store a new widget.
     */
    public function store(Request $request)
    {
        $request->validate([
            'widget_key' => 'required|string|unique:dashboard_widgets|max:255',
            'widget_title' => 'required|string|max:255',
            'widget_type' => 'required|in:bar,line,pie,doughnut,area,funnel,radar,heatmap,gauge,stacked_bar,combo,card,table,comparison',
            'data_source' => 'required|string|max:255',
            'visible_to_roles' => 'nullable|array',
            'visible_to_roles.*' => 'string|in:admin,manager,broker,crm',
            'is_enabled' => 'boolean',
            'display_order' => 'integer',
            'row_number' => 'integer|min:1',
            'start_new_row' => 'boolean',
            'column_width' => 'integer|min:1|max:12',
            'chart_config' => 'nullable|array',
            'chart_config.card_style' => 'nullable|string|in:featured,simple',
            'chart_config.background_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'chart_config.text_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'filters' => 'nullable|array',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $user = auth()->user();
        $role = $user->role;
        
        $data = $request->all();
        // Ensure chart_config is properly structured as array
        if ($request->has('chart_config') && is_array($request->chart_config)) {
            $data['chart_config'] = $request->chart_config;
        }
        
        // If manager, ensure widget is visible to manager role
        if ($role === 'manager') {
            if (!isset($data['visible_to_roles']) || !is_array($data['visible_to_roles'])) {
                $data['visible_to_roles'] = ['manager'];
            } elseif (!in_array('manager', $data['visible_to_roles'])) {
                $data['visible_to_roles'][] = 'manager';
            }
        }
        
        // If broker, ensure widget is visible to broker role
        if ($role === 'broker') {
            if (!isset($data['visible_to_roles']) || !is_array($data['visible_to_roles'])) {
                $data['visible_to_roles'] = ['broker'];
            } elseif (!in_array('broker', $data['visible_to_roles'])) {
                $data['visible_to_roles'][] = 'broker';
            }
        }

        DashboardWidget::create($data);

        return redirect()->route('admin.widgets.index')
            ->with('success', 'Widget created successfully.');
    }

    /**
     * Show form for editing widget.
     */
    public function edit($id)
    {
        $widget = DashboardWidget::findOrFail($id);
        
        return view('admin.dashboard-widgets.form', [
            'widget' => $widget,
        ]);
    }

    /**
     * Update widget.
     */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $role = $user->role;
        $widget = DashboardWidget::findOrFail($id);
        
        // Check if manager can edit this widget (only if visible to manager)
        if ($role === 'manager') {
            if ($widget->visible_to_roles === null || !in_array('manager', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only edit widgets visible to Manager role.');
            }
        }
        
        // Check if broker can edit this widget (only if visible to broker)
        if ($role === 'broker') {
            if ($widget->visible_to_roles === null || !in_array('broker', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only edit widgets visible to Channel Partner role.');
            }
        }
        
        $request->validate([
            'widget_key' => 'required|string|max:255|unique:dashboard_widgets,widget_key,' . $id,
            'widget_title' => 'required|string|max:255',
            'widget_type' => 'required|in:bar,line,pie,doughnut,area,funnel,radar,heatmap,gauge,stacked_bar,combo,card,table,comparison',
            'data_source' => 'required|string|max:255',
            'visible_to_roles' => 'nullable|array',
            'visible_to_roles.*' => 'string|in:admin,manager,broker,crm',
            'is_enabled' => 'boolean',
            'display_order' => 'integer',
            'row_number' => 'integer|min:1',
            'start_new_row' => 'boolean',
            'column_width' => 'integer|min:1|max:12',
            'chart_config' => 'nullable|array',
            'chart_config.card_style' => 'nullable|string|in:featured,simple',
            'chart_config.background_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'chart_config.text_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'filters' => 'nullable|array',
            'icon' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();
        // Ensure chart_config is properly structured as array
        if ($request->has('chart_config') && is_array($request->chart_config)) {
            $data['chart_config'] = $request->chart_config;
        }
        
        // If manager, ensure widget remains visible to manager role
        if ($role === 'manager') {
            if (!isset($data['visible_to_roles']) || !is_array($data['visible_to_roles'])) {
                $data['visible_to_roles'] = ['manager'];
            } elseif (!in_array('manager', $data['visible_to_roles'])) {
                $data['visible_to_roles'][] = 'manager';
            }
        }
        
        // If broker, ensure widget remains visible to broker role
        if ($role === 'broker') {
            if (!isset($data['visible_to_roles']) || !is_array($data['visible_to_roles'])) {
                $data['visible_to_roles'] = ['broker'];
            } elseif (!in_array('broker', $data['visible_to_roles'])) {
                $data['visible_to_roles'][] = 'broker';
            }
        }

        $widget->update($data);

        return redirect()->route('admin.widgets.index')
            ->with('success', 'Widget updated successfully.');
    }

    /**
     * Toggle widget enabled/disabled.
     */
    public function toggle($id)
    {
        $user = auth()->user();
        $role = $user->role;
        $widget = DashboardWidget::findOrFail($id);
        
        // Check if manager can toggle this widget (only if visible to manager)
        if ($role === 'manager') {
            if ($widget->visible_to_roles === null || !in_array('manager', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only toggle widgets visible to Manager role.');
            }
        }
        
        // Check if broker can toggle this widget (only if visible to broker)
        if ($role === 'broker') {
            if ($widget->visible_to_roles === null || !in_array('broker', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only toggle widgets visible to Channel Partner role.');
            }
        }
        
        $widget->is_enabled = !$widget->is_enabled;
        $widget->save();

        return back()->with('success', 'Widget ' . ($widget->is_enabled ? 'enabled' : 'disabled') . ' successfully.');
    }

    /**
     * Delete widget.
     */
    public function destroy($id)
    {
        $user = auth()->user();
        $role = $user->role;
        $widget = DashboardWidget::findOrFail($id);
        
        // Check if manager can delete this widget (only if visible to manager)
        if ($role === 'manager') {
            if ($widget->visible_to_roles === null || !in_array('manager', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only delete widgets visible to Manager role.');
            }
        }
        
        // Check if broker can delete this widget (only if visible to broker)
        if ($role === 'broker') {
            if ($widget->visible_to_roles === null || !in_array('broker', $widget->visible_to_roles ?? [])) {
                abort(403, 'You can only delete widgets visible to Channel Partner role.');
            }
        }
        
        $widget->delete();
        
        return back()->with('success', 'Widget deleted successfully.');
    }

    /**
     * Show drag-and-drop layout designer.
     */
    public function layoutDesigner()
    {
        $user = auth()->user();
        $role = $user->role;
        
        // Get all enabled widgets (not just cards - all types: charts, graphs, cards, etc.)
        $widgets = DashboardWidget::where('is_enabled', true)
            ->orderBy('display_order')
            ->get();
        
        // If manager, only show widgets visible to manager
        if ($role === 'manager') {
            $widgets = $widgets->filter(function($widget) {
                return $widget->visible_to_roles === null || in_array('manager', $widget->visible_to_roles ?? []);
            });
        }
        
        // If broker, only show widgets visible to broker
        if ($role === 'broker') {
            $widgets = $widgets->filter(function($widget) {
                return $widget->visible_to_roles === null || in_array('broker', $widget->visible_to_roles ?? []);
            });
        }
        
        return view('admin.dashboard-widgets.layout-designer', [
            'widgets' => $widgets,
        ]);
    }

    /**
     * Update widget position.
     */
    public function updatePosition(Request $request, $id)
    {
        $widget = DashboardWidget::findOrFail($id);
        
        $request->validate([
            'position_x' => 'required|integer|min:0',
            'position_y' => 'required|integer|min:0',
            'use_custom_position' => 'boolean',
        ]);

        $widget->update([
            'position_x' => $request->position_x,
            'position_y' => $request->position_y,
            'use_custom_position' => $request->boolean('use_custom_position', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Widget position updated successfully.',
        ]);
    }

    /**
     * Update multiple widget positions (for drag-and-drop).
     */
    public function updatePositions(Request $request)
    {
        $request->validate([
            'positions' => 'required|array',
            'positions.*.id' => 'required|exists:dashboard_widgets,id',
            'positions.*.position_x' => 'required|integer|min:0',
            'positions.*.position_y' => 'required|integer|min:0',
            'positions.*.width' => 'nullable|integer|min:200',
            'positions.*.height' => 'nullable|integer|min:150',
        ]);

        foreach ($request->positions as $position) {
            $updateData = [
                'position_x' => $position['position_x'],
                'position_y' => $position['position_y'],
                'use_custom_position' => true,
            ];
            
            // Update chart_config with width and height if provided
            $widget = DashboardWidget::find($position['id']);
            if ($widget) {
                $chartConfig = $widget->chart_config ?? [];
                if (isset($position['width'])) {
                    $chartConfig['width'] = $position['width'];
                }
                if (isset($position['height'])) {
                    $chartConfig['height'] = $position['height'];
                }
                $updateData['chart_config'] = $chartConfig;
            }
            
            DashboardWidget::where('id', $position['id'])->update($updateData);
        }

        return response()->json([
            'success' => true,
            'message' => 'Widget positions updated successfully.',
        ]);
    }

    /**
     * Save layout as template.
     */
    public function saveTemplate(Request $request)
    {
        $request->validate([
            'template_name' => 'required|string|max:255|unique:dashboard_layouts,layout_name',
            'description' => 'nullable|string|max:1000',
            'widget_positions' => 'required|array',
            'widget_positions.*.id' => 'required|exists:dashboard_widgets,id',
            'widget_positions.*.position_x' => 'required|integer|min:0',
            'widget_positions.*.position_y' => 'required|integer|min:0',
        ]);

        // First, update widget positions
        foreach ($request->widget_positions as $position) {
            DashboardWidget::where('id', $position['id'])->update([
                'position_x' => $position['position_x'],
                'position_y' => $position['position_y'],
                'use_custom_position' => true,
            ]);
        }

        // Create template
        $layout = \App\Models\DashboardLayout::create([
            'layout_name' => $request->template_name,
            'description' => $request->description,
            'widget_positions' => $request->widget_positions,
            'visible_to_roles' => null, // Will be assigned separately
            'is_default' => false,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template saved successfully! You can now assign it to roles/users.',
            'template_id' => $layout->id,
        ]);
    }

    /**
     * Get layout lock status.
     */
    public function getLayoutLockStatus()
    {
        // Check if dashboard layout is locked in general settings (key-value structure)
        $isLocked = false;
        
        if (class_exists(\App\Models\GeneralSetting::class)) {
            try {
                $lockedValue = \App\Models\GeneralSetting::getValue('dashboard_layout_locked', '0');
                $isLocked = $lockedValue === '1' || $lockedValue === 1 || $lockedValue === true;
            } catch (\Exception $e) {
                // If table doesn't exist or error, default to unlocked
                $isLocked = false;
            }
        }
        
        return response()->json([
            'locked' => $isLocked,
        ]);
    }

    /**
     * Toggle layout lock status.
     */
    public function toggleLayoutLock(Request $request)
    {
        $request->validate([
            'locked' => 'required|boolean',
        ]);

        // Update general setting for dashboard layout lock (key-value structure)
        if (class_exists(\App\Models\GeneralSetting::class)) {
            try {
                \App\Models\GeneralSetting::setValue('dashboard_layout_locked', $request->locked ? '1' : '0');
                
                return response()->json([
                    'success' => true,
                    'message' => $request->locked ? 'Layout locked successfully.' : 'Layout unlocked successfully.',
                    'locked' => $request->locked,
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update lock status: ' . $e->getMessage(),
                ], 500);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'General settings not available.',
        ], 500);
    }

    /**
     * Show layout assignments page.
     */
    public function assignments()
    {
        $layouts = \App\Models\DashboardLayout::where('is_active', true)->get();
        $roles = ['admin', 'manager', 'broker', 'crm'];
        $users = \App\Models\User::whereIn('role', $roles)->get();
        
        // Get current assignments
        $userAssignments = \App\Models\DashboardLayoutAssignment::whereNotNull('user_id')
            ->with(['layout', 'user'])
            ->get()
            ->keyBy('user_id');
        
        $roleAssignments = \App\Models\DashboardLayoutAssignment::whereNotNull('role')
            ->whereNull('user_id')
            ->with('layout')
            ->get()
            ->keyBy('role');
        
        return view('admin.dashboard-widgets.assignments', [
            'layouts' => $layouts,
            'roles' => $roles,
            'users' => $users,
            'userAssignments' => $userAssignments,
            'roleAssignments' => $roleAssignments,
        ]);
    }

    /**
     * Assign layout to role.
     */
    public function assignToRole(Request $request)
    {
        $request->validate([
            'layout_id' => 'required|exists:dashboard_layouts,id',
            'role' => 'required|in:admin,manager,broker,crm',
        ]);

        try {
            // Remove existing assignment for this role
            \App\Models\DashboardLayoutAssignment::where('role', $request->role)
                ->whereNull('user_id')
                ->delete();
            
            // Create new assignment
            \App\Models\DashboardLayoutAssignment::create([
                'layout_id' => $request->layout_id,
                'role' => $request->role,
                'user_id' => null,
            ]);

            return back()->with('success', "Layout assigned to {$request->role} role successfully.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to assign layout: ' . $e->getMessage()]);
        }
    }

    /**
     * Assign layout to user.
     */
    public function assignToUser(Request $request)
    {
        $request->validate([
            'layout_id' => 'required|exists:dashboard_layouts,id',
            'user_id' => 'required|exists:users,id',
        ]);

        try {
            // Remove existing assignment for this user
            \App\Models\DashboardLayoutAssignment::where('user_id', $request->user_id)
                ->delete();
            
            // Create new assignment
            \App\Models\DashboardLayoutAssignment::create([
                'layout_id' => $request->layout_id,
                'user_id' => $request->user_id,
                'role' => null,
            ]);

            return back()->with('success', 'Layout assigned to user successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to assign layout: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove layout assignment.
     */
    public function removeAssignment(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:dashboard_layout_assignments,id',
        ]);

        try {
            \App\Models\DashboardLayoutAssignment::findOrFail($request->assignment_id)->delete();
            return back()->with('success', 'Layout assignment removed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to remove assignment: ' . $e->getMessage()]);
        }
    }

    /**
     * List all dashboard layouts.
     */
    public function layouts()
    {
        $layouts = \App\Models\DashboardLayout::orderBy('created_at', 'desc')->get();
        
        return view('admin.dashboard-widgets.layouts', [
            'layouts' => $layouts,
        ]);
    }
}
