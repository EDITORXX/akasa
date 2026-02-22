<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;

class ReportTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->command->warn('No admin user found. Creating reports with user_id = 1');
            $adminId = 1;
        } else {
            $adminId = $admin->id;
        }

        $prebuiltTemplates = [
            [
                'template_key' => 'daily_site_visit_summary',
                'template_name' => 'Daily Site Visit Summary',
                'description' => 'Quick daily snapshot of visits done today',
                'selected_columns' => [
                    'visit_id',
                    'registration_date',
                    'visit_date',
                    'customer_name',
                    'customer_mobile',
                    'project_name',
                    'broker_name',
                    'assigned_agent',
                    'visit_status',
                    'visit_result',
                    'remarks',
                ],
                'filters' => [
                    [
                        'field' => 'visit_date',
                        'operator' => 'equals',
                        'value' => date('Y-m-d'), // Today
                    ],
                ],
                'grouping' => null,
                'aggregations' => null,
                'sorting' => [
                    ['field' => 'visit_date', 'direction' => 'desc'],
                ],
                'visibility' => 'global',
                'shared_with_roles' => ['admin', 'manager'],
                'is_prebuilt' => true,
                'default_format' => 'csv',
                'include_photos' => false,
                'include_full_notes' => false,
            ],
            [
                'template_key' => 'weekly_broker_performance',
                'template_name' => 'Weekly Broker Performance',
                'description' => 'Broker-level KPIs for the week',
                'selected_columns' => [
                    'broker_name',
                    'broker_id',
                    'visit_id',
                    'visit_status',
                    'visit_result',
                ],
                'filters' => [
                    [
                        'field' => 'created_at',
                        'operator' => 'between',
                        'value' => [
                            'from' => now()->subDays(7)->format('Y-m-d'),
                            'to' => now()->format('Y-m-d'),
                        ],
                    ],
                ],
                'grouping' => ['group_by' => 'broker_id'],
                'aggregations' => [
                    ['field' => 'visit_id', 'function' => 'count', 'alias' => 'total_visits'],
                ],
                'sorting' => [
                    ['field' => 'total_visits', 'direction' => 'desc'],
                ],
                'visibility' => 'global',
                'shared_with_roles' => ['admin', 'manager'],
                'is_prebuilt' => true,
                'default_format' => 'xlsx',
                'include_photos' => false,
                'include_full_notes' => false,
            ],
            [
                'template_key' => 'follow_up_lockin_reminder',
                'template_name' => 'Follow-up & Lock-in Reminder',
                'description' => 'Pending follow-ups & lock-in expiring',
                'selected_columns' => [
                    'customer_name',
                    'customer_mobile',
                    'lead_owner',
                    'next_follow_up_date',
                    'project_name',
                    'visit_status',
                    'remarks',
                ],
                'filters' => [
                    [
                        'field' => 'visit_status',
                        'operator' => 'in',
                        'value' => ['follow-up', 'negotiation'],
                    ],
                ],
                'grouping' => null,
                'aggregations' => null,
                'sorting' => [
                    ['field' => 'next_follow_up_date', 'direction' => 'asc'],
                ],
                'visibility' => 'global',
                'shared_with_roles' => ['admin', 'manager', 'broker', 'crm'],
                'is_prebuilt' => true,
                'default_format' => 'csv',
                'include_photos' => false,
                'include_full_notes' => true,
            ],
            [
                'template_key' => 'lost_deals_analysis',
                'template_name' => 'Lost Deals Analysis',
                'description' => 'Why customers lost; categorize reasons',
                'selected_columns' => [
                    'customer_name',
                    'customer_mobile',
                    'project_name',
                    'visit_date',
                    'visit_result',
                    'broker_name',
                    'assigned_agent',
                    'remarks',
                ],
                'filters' => [
                    [
                        'field' => 'visit_result',
                        'operator' => 'equals',
                        'value' => 'lost',
                    ],
                ],
                'grouping' => null,
                'aggregations' => null,
                'sorting' => [
                    ['field' => 'visit_date', 'direction' => 'desc'],
                ],
                'visibility' => 'global',
                'shared_with_roles' => ['admin', 'manager'],
                'is_prebuilt' => true,
                'default_format' => 'xlsx',
                'include_photos' => false,
                'include_full_notes' => true,
            ],
            [
                'template_key' => 'broker_wise_visits_report',
                'template_name' => 'Broker Wise Visits Report',
                'description' => 'Detailed visits by broker and agent',
                'selected_columns' => [
                    'visit_id',
                    'visit_date',
                    'customer_name',
                    'customer_mobile',
                    'broker_name',
                    'assigned_agent',
                    'project_name',
                    'visit_status',
                    'visit_result',
                    'remarks',
                ],
                'filters' => null,
                'grouping' => null,
                'aggregations' => null,
                'sorting' => [
                    ['field' => 'visit_date', 'direction' => 'desc'],
                ],
                'visibility' => 'global',
                'shared_with_roles' => ['admin', 'manager'],
                'is_prebuilt' => true,
                'default_format' => 'xlsx',
                'include_photos' => false,
                'include_full_notes' => false,
            ],
        ];

        foreach ($prebuiltTemplates as $template) {
            Report::updateOrCreate(
                ['template_key' => $template['template_key']],
                array_merge($template, ['created_by' => $adminId])
            );
        }

        $this->command->info('Pre-built report templates created successfully!');
    }
}
