<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DashboardWidget;
use App\Models\DashboardLayout;

class DashboardLayoutTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all enabled widgets for admin
        $adminWidgets = DashboardWidget::where('is_enabled', true)
            ->where(function($query) {
                $query->whereJsonContains('visible_to_roles', 'admin')
                      ->orWhereNull('visible_to_roles');
            })
            ->orderBy('display_order')
            ->get();

        if ($adminWidgets->isEmpty()) {
            $this->command->warn('No admin widgets found. Please create widgets first.');
            return;
        }

        // Arrange widgets in grid without blank spaces
        $widgetPositions = [];
        $startX = 20;
        $startY = 20;
        $cardWidth = 280; // Card width including gap
        $cardHeight = 170; // Card height including gap
        $chartWidth = 380; // Chart width including gap (for 2 per row)
        $chartHeight = 280; // Chart height including gap
        
        $currentRow = 0;
        $currentCol = 0;
        $currentRowHeight = 0;

        foreach ($adminWidgets as $widget) {
            // Determine dimensions based on widget type
            if ($widget->widget_type === 'card') {
                $width = $widget->chart_config['width'] ?? 280;
                $height = $widget->chart_config['height'] ?? 170;
                $maxCols = 3; // 3 cards per row
                $colWidth = $cardWidth;
            } else {
                // Charts need more space
                $width = $widget->chart_config['width'] ?? 360;
                $height = $widget->chart_config['height'] ?? 280;
                $maxCols = 2; // 2 charts per row
                $colWidth = $chartWidth;
            }
            
            // Check if widget fits in current row
            $requiredWidth = ($currentCol * $colWidth) + $width;
            
            // If doesn't fit, move to next row
            if ($currentCol > 0 && $requiredWidth > 1200) {
                $currentRow++;
                $currentCol = 0;
                $currentRowHeight = 0;
            }
            
            // Calculate position
            $x = $startX + ($currentCol * $colWidth);
            $y = $startY;
            
            // Stack vertically based on row
            foreach ($widgetPositions as $pos) {
                if ($pos['position_x'] == $x && $pos['position_y'] >= $y) {
                    $y = max($y, $pos['position_y'] + ($pos['height'] ?? 170) + 20);
                }
            }
            
            $widgetPositions[] = [
                'id' => $widget->id,
                'position_x' => $x,
                'position_y' => $y,
                'width' => $width,
                'height' => $height
            ];
            
            // Update widget positions in database
            $widget->update([
                'position_x' => $x,
                'position_y' => $y,
                'use_custom_position' => true, // Use absolute positioning from template
            ]);
            
            // Move to next column
            if ($widget->widget_type === 'card') {
                $currentCol++;
                if ($currentCol >= $maxCols) {
                    $currentCol = 0;
                    $currentRow++;
                }
            } else {
                $currentCol++;
                if ($currentCol >= $maxCols) {
                    $currentCol = 0;
                    $currentRow++;
                }
            }
        }

        // Create or update default admin layout template
        $layout = DashboardLayout::updateOrCreate(
            [
                'layout_name' => 'Default Admin Dashboard',
            ],
            [
                'description' => 'Default dashboard layout for admin users with all widgets properly arranged without blank spaces',
                'widget_positions' => $widgetPositions,
                'visible_to_roles' => ['admin'],
                'is_default' => true,
                'is_active' => true,
            ]
        );

        $this->command->info('Default Admin Dashboard Layout created successfully with ' . count($widgetPositions) . ' widgets.');
    }
}
