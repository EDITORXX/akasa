<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardLayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'layout_name',
        'description',
        'widget_positions',
        'visible_to_roles',
        'is_default',
        'is_active',
    ];

    protected $casts = [
        'widget_positions' => 'array',
        'visible_to_roles' => 'array',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get users assigned to this layout.
     */
    public function assignedUsers()
    {
        return $this->belongsToMany(User::class, 'dashboard_layout_assignments')
            ->withTimestamps();
    }

    /**
     * Get layout assignments.
     */
    public function assignments()
    {
        return $this->hasMany(DashboardLayoutAssignment::class);
    }

    /**
     * Get layout for a specific user/role.
     */
    public static function getLayoutForUser($user)
    {
        $role = $user->role;
        
        // Check user-specific assignment first
        $userAssignment = DashboardLayoutAssignment::where('user_id', $user->id)
            ->whereHas('layout', function($query) {
                $query->where('is_active', true);
            })
            ->first();
        
        if ($userAssignment) {
            return $userAssignment->layout;
        }
        
        // Check role-specific assignment
        $roleAssignment = DashboardLayoutAssignment::where('role', $role)
            ->whereNull('user_id')
            ->whereHas('layout', function($query) {
                $query->where('is_active', true);
            })
            ->first();
        
        if ($roleAssignment) {
            return $roleAssignment->layout;
        }
        
        // Check if layout has visible_to_roles set (and no specific assignments)
        $roleBasedLayout = static::where('is_active', true)
            ->whereJsonContains('visible_to_roles', $role)
            ->whereDoesntHave('assignments')
            ->first();
        
        if ($roleBasedLayout) {
            return $roleBasedLayout;
        }
        
        // Return default layout for this role
        return static::where('is_active', true)
            ->where('is_default', true)
            ->where(function($query) use ($role) {
                $query->whereNull('visible_to_roles')
                      ->orWhereJsonContains('visible_to_roles', $role);
            })
            ->first();
    }

    /**
     * Get widgets for this layout.
     */
    public function getWidgets()
    {
        if (empty($this->widget_positions)) {
            return collect();
        }

        $widgetIds = collect($this->widget_positions)->pluck('id')->toArray();
        
        return DashboardWidget::whereIn('id', $widgetIds)
            ->where('is_enabled', true)
            ->get()
            ->sortBy(function($widget) {
                $position = collect($this->widget_positions)->firstWhere('id', $widget->id);
                return $position ? ($position['position_y'] ?? 0) : 9999;
            })
            ->values();
    }

    /**
     * Relationship with widgets via pivot table.
     */
    public function widgets()
    {
        return $this->belongsToMany(DashboardWidget::class, 'dashboard_layout_widget')
            ->withPivot('position_x', 'position_y', 'width', 'height', 'display_order')
            ->withTimestamps()
            ->orderByPivot('display_order');
    }
}
