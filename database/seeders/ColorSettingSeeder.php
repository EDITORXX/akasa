<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ColorSetting;

class ColorSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colorSettings = [
            // Header Colors
            [
                'setting_key' => 'header_text_color',
                'setting_name' => 'Header Text Color',
                'color_value' => '#FFFFFF',
                'category' => 'header',
                'description' => 'Color for all text in the header/navigation bar',
                'display_order' => 1,
                'is_enabled' => true,
            ],
            [
                'setting_key' => 'header_background_color',
                'setting_name' => 'Header Background Color',
                'color_value' => '#D22027',
                'category' => 'header',
                'description' => 'Background color of the header/navigation bar',
                'display_order' => 2,
                'is_enabled' => true,
            ],
            
            // Primary Colors
            [
                'setting_key' => 'primary_color',
                'setting_name' => 'Primary Color',
                'color_value' => '#D22027',
                'category' => 'primary',
                'description' => 'Main brand/primary color used throughout the application',
                'display_order' => 1,
                'is_enabled' => true,
            ],
            [
                'setting_key' => 'primary_hover_color',
                'setting_name' => 'Primary Hover Color',
                'color_value' => '#E43A3E',
                'category' => 'primary',
                'description' => 'Color when hovering over primary elements',
                'display_order' => 2,
                'is_enabled' => true,
            ],
            
            // Link Colors
            [
                'setting_key' => 'link_color',
                'setting_name' => 'Link Color',
                'color_value' => '#D22027',
                'category' => 'links',
                'description' => 'Default color for all links',
                'display_order' => 1,
                'is_enabled' => true,
            ],
            [
                'setting_key' => 'link_hover_color',
                'setting_name' => 'Link Hover Color',
                'color_value' => '#B01D23',
                'category' => 'links',
                'description' => 'Color when hovering over links',
                'display_order' => 2,
                'is_enabled' => true,
            ],
            
            // Button Colors
            [
                'setting_key' => 'button_primary_color',
                'setting_name' => 'Primary Button Color',
                'color_value' => '#D22027',
                'category' => 'buttons',
                'description' => 'Background color for primary buttons',
                'display_order' => 1,
                'is_enabled' => true,
            ],
            [
                'setting_key' => 'button_primary_hover_color',
                'setting_name' => 'Primary Button Hover Color',
                'color_value' => '#E43A3E',
                'category' => 'buttons',
                'description' => 'Background color when hovering over primary buttons',
                'display_order' => 2,
                'is_enabled' => true,
            ],
            
            // General Colors
            [
                'setting_key' => 'text_color',
                'setting_name' => 'Text Color',
                'color_value' => '#333333',
                'category' => 'general',
                'description' => 'Default text color for content',
                'display_order' => 1,
                'is_enabled' => true,
            ],
            [
                'setting_key' => 'background_color',
                'setting_name' => 'Background Color',
                'color_value' => '#FFFFFF',
                'category' => 'general',
                'description' => 'Default background color for pages',
                'display_order' => 2,
                'is_enabled' => true,
            ],
        ];

        foreach ($colorSettings as $setting) {
            ColorSetting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                $setting
            );
        }

        $this->command->info('Color settings seeded successfully!');
    }
}

