<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DashboardWidget;

class DashboardWidgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Default widgets that match current dashboard
        $defaultWidgets = [
            // Admin Dashboard Metric Cards (Row 1)
            [
                'widget_key' => 'total_brokers',
                'widget_title' => 'Total Brokers',
                'widget_type' => 'card',
                'data_source' => 'total_brokers',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 1,
                'display_order' => 1,
                'start_new_row' => true,
                'column_width' => 3,
                'icon' => 'bi-people',
                'chart_config' => [
                    'card_style' => 'simple',
                    'background_color' => '#ffffff',
                    'text_color' => '#0d6efd',
                ],
                'description' => 'Total number of brokers',
            ],
            [
                'widget_key' => 'pending_brokers',
                'widget_title' => 'Pending Brokers',
                'widget_type' => 'card',
                'data_source' => 'pending_brokers',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 1,
                'display_order' => 2,
                'start_new_row' => false,
                'column_width' => 3,
                'icon' => 'bi-clock-history',
                'chart_config' => [
                    'card_style' => 'simple',
                    'background_color' => '#ffffff',
                    'text_color' => '#ffc107',
                ],
                'description' => 'Brokers pending verification',
            ],
            [
                'widget_key' => 'verified_brokers',
                'widget_title' => 'Verified Brokers',
                'widget_type' => 'card',
                'data_source' => 'verified_brokers',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 1,
                'display_order' => 3,
                'start_new_row' => false,
                'column_width' => 3,
                'icon' => 'bi-check-circle',
                'chart_config' => [
                    'card_style' => 'simple',
                    'background_color' => '#ffffff',
                    'text_color' => '#198754',
                ],
                'description' => 'Verified brokers count',
            ],
            [
                'widget_key' => 'duplicate_leads',
                'widget_title' => 'Duplicate Leads',
                'widget_type' => 'card',
                'data_source' => 'duplicate_leads',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 1,
                'display_order' => 4,
                'start_new_row' => false,
                'column_width' => 3,
                'icon' => 'bi-files',
                'chart_config' => [
                    'card_style' => 'simple',
                    'background_color' => '#ffffff',
                    'text_color' => '#dc3545',
                ],
                'description' => 'Total duplicate leads',
            ],
            // Admin Dashboard Charts (Row 2)
            [
                'widget_key' => 'total_leads_by_status',
                'widget_title' => 'Total Leads by Status',
                'widget_type' => 'doughnut',
                'data_source' => 'leads_by_status',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 1,
                'start_new_row' => true,
                'column_width' => 4,
                'icon' => 'bi-pie-chart',
                'description' => 'Shows distribution of leads by status',
            ],
            [
                'widget_key' => 'top_brokers_wins',
                'widget_title' => 'Top Brokers (Wins)',
                'widget_type' => 'doughnut',
                'data_source' => 'top_brokers_wins',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 2,
                'start_new_row' => false,
                'column_width' => 4,
                'icon' => 'bi-trophy',
                'description' => 'Top performing brokers by customer wins',
            ],
            [
                'widget_key' => 'top_brokers_visits',
                'widget_title' => 'Top Brokers (Visits)',
                'widget_type' => 'doughnut',
                'data_source' => 'top_brokers_visits',
                'visible_to_roles' => ['admin'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 3,
                'start_new_row' => false,
                'column_width' => 4,
                'icon' => 'bi-calendar-check',
                'description' => 'Top brokers by number of visits',
            ],
            [
                'widget_key' => 'total_leads_card',
                'widget_title' => 'Total Leads',
                'widget_type' => 'card',
                'data_source' => 'total_leads',
                'visible_to_roles' => ['admin', 'manager', 'broker'],
                'is_enabled' => true,
                'row_number' => 1,
                'display_order' => 4,
                'start_new_row' => false,
                'column_width' => 3,
                'icon' => 'bi-graph-up',
                'description' => 'Total number of leads',
            ],
            [
                'widget_key' => 'booked_customers_card',
                'widget_title' => 'Booked Customers',
                'widget_type' => 'card',
                'data_source' => 'booked_customers',
                'visible_to_roles' => ['admin', 'manager', 'broker'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 1,
                'start_new_row' => true,
                'column_width' => 6,
                'icon' => 'bi-check-circle',
                'description' => 'Total booked customers',
            ],
            [
                'widget_key' => 'lost_leads_card',
                'widget_title' => 'Lost Leads',
                'widget_type' => 'card',
                'data_source' => 'lost_leads',
                'visible_to_roles' => ['admin', 'manager', 'broker'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 2,
                'start_new_row' => false,
                'column_width' => 6,
                'icon' => 'bi-x-circle',
                'description' => 'Total lost leads',
            ],
            [
                'widget_key' => 'locked_customers_card',
                'widget_title' => 'Locked Customers',
                'widget_type' => 'card',
                'data_source' => 'locked_customers',
                'visible_to_roles' => ['admin', 'manager', 'broker'],
                'is_enabled' => true,
                'row_number' => 2,
                'display_order' => 3,
                'start_new_row' => false,
                'column_width' => 6,
                'icon' => 'bi-lock',
                'description' => 'Total customers with active lock-in period',
            ],
            [
                'widget_key' => 'broker_wise_visits',
                'widget_title' => 'Broker Wise Visits (By Agent)',
                'widget_type' => 'bar',
                'data_source' => 'broker_wise_visits',
                'visible_to_roles' => ['admin', 'manager'],
                'is_enabled' => true,
                'row_number' => 3,
                'display_order' => 1,
                'start_new_row' => true,
                'column_width' => 12,
                'icon' => 'bi-people',
                'description' => 'Shows visits by each agent/employee',
            ],
        ];

        foreach ($defaultWidgets as $widget) {
            DashboardWidget::updateOrCreate(
                ['widget_key' => $widget['widget_key']],
                $widget
            );
        }
    }
}
