<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_type',
        'field_key',
        'field_label',
        'field_type',
        'is_required',
        'is_visible',
        'display_order',
        'placeholder',
        'help_text',
        'options',
        'validation_rules',
        'section',
        'default_value',
        'conditional_logic',
        'min_value',
        'max_value',
        'step_value',
        'accept_file_types',
        'max_file_size',
        'allow_multiple',
        'component_config',
        'icon',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_visible' => 'boolean',
        'display_order' => 'integer',
        'options' => 'array',
        'validation_rules' => 'array',
        'conditional_logic' => 'array',
        'component_config' => 'array',
        'allow_multiple' => 'boolean',
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'step_value' => 'decimal:2',
    ];

    /**
     * Get fields for a specific form type.
     */
    public static function getFieldsForForm(string $formType)
    {
        return static::where('form_type', $formType)
            ->where('is_visible', true)
            ->orderBy('display_order')
            ->get();
    }

    /**
     * Get fields grouped by section.
     */
    public static function getFieldsGroupedBySection(string $formType)
    {
        return static::where('form_type', $formType)
            ->where('is_visible', true)
            ->orderBy('display_order')
            ->get()
            ->groupBy('section');
    }
}
