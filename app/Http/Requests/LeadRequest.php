<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Lead Request
 * 
 * Form validation for lead creation and updates.
 * Validates all fields required for customer/lead registration.
 */
class LeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * 
     * @return bool
     */
    public function authorize()
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     * 
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules()
    {
        $rules = [
            'registration_type' => 'required|in:company,individual',
            'client_name' => 'required|string|max:255',
            'client_contact_number' => 'required|string|max:20',
            'occupation' => 'nullable|string|max:255',
            'current_living_city' => 'nullable|string|max:255',
            'visit_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
            'preferred_size' => 'nullable|string|max:100',
            'client_budget' => 'nullable|numeric|min:0',
            'budget_currency' => 'nullable|in:lakhs,cr',
            'finalize_time_period' => 'nullable|string|max:100',
            'purpose' => 'nullable|in:investor,end_user',
            'remark' => 'nullable|string',
            'broker_id' => 'nullable|exists:brokers,id',
            'employee_id' => 'nullable|exists:broker_employees,id',
            'status' => 'nullable|string|max:50',
            'is_direct_visit' => 'nullable|boolean',
            'assigned_manager_id' => 'nullable|exists:users,id',
            'direct_visit_source' => 'nullable|string|max:255',
        ];

        // For updates, make some fields optional
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['registration_type'] = 'sometimes|required|in:company,individual';
            $rules['client_name'] = 'sometimes|required|string|max:255';
            $rules['client_contact_number'] = 'sometimes|required|string|max:20';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     * 
     * @return array
     */
    public function messages()
    {
        return [
            'registration_type.required' => 'Registration type is required.',
            'registration_type.in' => 'Registration type must be either company or individual.',
            'client_name.required' => 'Client name is required.',
            'client_contact_number.required' => 'Client contact number is required.',
            'image.image' => 'Uploaded file must be an image.',
            'image.mimes' => 'Image must be jpeg, png, jpg, gif, or webp.',
            'image.max' => 'Image size must not exceed 5MB.',
            'broker_id.exists' => 'Selected broker does not exist.',
            'employee_id.exists' => 'Selected employee does not exist.',
            'assigned_manager_id.exists' => 'Selected manager does not exist.',
        ];
    }
}

