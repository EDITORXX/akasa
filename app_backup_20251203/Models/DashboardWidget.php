<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardWidget extends Model
{
    use HasFactory;

    protected $fillable = [
        'widget_key',
        'widget_title',
        'widget_type',
        'data_source',
        'visible_to_roles',
        'is_enabled',
        'display_order',
        'row_number',
        'start_new_row',
        'column_width',
        'position_x',
        'position_y',
        'use_custom_position',
        'layout_locked',
        'chart_config',
        'filters',
        'icon',
        'description',
        'width',
        'height',
    ];

    protected $casts = [
        'visible_to_roles' => 'array',
        'is_enabled' => 'boolean',
        'chart_config' => 'array',
        'filters' => 'array',
        'display_order' => 'integer',
        'row_number' => 'integer',
        'start_new_row' => 'boolean',
        'column_width' => 'integer',
        'position_x' => 'integer',
        'position_y' => 'integer',
        'use_custom_position' => 'boolean',
        'layout_locked' => 'boolean',
    ];

    /**
     * Get widgets visible to a specific role, grouped by row.
     */
    public static function getVisibleWidgets(string $role)
    {
        $widgets = static::where('is_enabled', true)
            ->where(function($query) use ($role) {
                $query->whereNull('visible_to_roles')
                    ->orWhereJsonContains('visible_to_roles', $role);
            })
            ->orderBy('row_number')
            ->orderBy('display_order')
            ->get();
        
        // Group by row_number
        return $widgets->groupBy('row_number');
    }
}
