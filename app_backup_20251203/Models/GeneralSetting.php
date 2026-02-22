<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    use HasFactory;

    protected $table = 'general_settings';

    protected $fillable = [
        'setting_key',
        'setting_name',
        'setting_value',
        'description',
        'is_enabled',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];

    /**
     * Get setting value by key.
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('setting_key', $key)
            ->where('is_enabled', true)
            ->first();
        
        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Check if phone masking is enabled.
     */
    public static function isPhoneMaskingEnabled(): bool
    {
        return static::getValue('phone_masking_enabled', '0') === '1';
    }

    /**
     * Update setting value.
     */
    public static function setValue(string $key, $value): void
    {
        static::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value]
        );
    }
}
