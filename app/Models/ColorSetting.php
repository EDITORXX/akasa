<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ColorSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_name',
        'color_value',
        'category',
        'description',
        'display_order',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Get all color settings as associative array (key => color)
     */
    public static function getAllAsArray()
    {
        return static::where('is_enabled', true)
            ->pluck('color_value', 'setting_key')
            ->toArray();
    }

    /**
     * Get color by key with fallback
     */
    public static function getColor($key, $fallback = '#FFFFFF')
    {
        $setting = static::where('setting_key', $key)
            ->where('is_enabled', true)
            ->first();
        
        return $setting ? $setting->color_value : $fallback;
    }

    /**
     * Get colors grouped by category
     */
    public static function getColorsByCategory()
    {
        return static::where('is_enabled', true)
            ->orderBy('display_order')
            ->orderBy('setting_name')
            ->get()
            ->groupBy('category');
    }
}
