<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormConfiguration;

class FormConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Customer Registration Form Fields
        $customerFields = [
            // Section 1: Company/Individual Selection
            [
                'form_type' => 'customer_registration',
                'field_key' => 'registration_type',
                'field_label' => 'Lead Type / Source',
                'field_type' => 'select',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 1,
                'section' => 'Company/Individual Selection',
                'options' => [
                    ['value' => 'direct_visit', 'label' => 'Direct Visit'],
                    ['value' => 'associate_firm', 'label' => 'Associate Firm'],
                    ['value' => 'individual', 'label' => 'Individual'],
                ],
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'broker_id',
                'field_label' => 'Select Firm/Individual',
                'field_type' => 'select',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 2,
                'section' => 'Company/Individual Selection',
                'placeholder' => 'Select',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'employee_id',
                'field_label' => 'Select Employee',
                'field_type' => 'select',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 3,
                'section' => 'Company/Individual Selection',
                'placeholder' => 'Select Employee',
            ],
            
            // Section 2: Customer Details
            [
                'form_type' => 'customer_registration',
                'field_key' => 'client_name',
                'field_label' => 'Client Name',
                'field_type' => 'text',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 10,
                'section' => 'Customer Details',
                'placeholder' => 'Enter client name',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'client_contact_number',
                'field_label' => 'Client Contact Number',
                'field_type' => 'tel',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 11,
                'section' => 'Customer Details',
                'placeholder' => 'Enter contact number',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'occupation',
                'field_label' => 'Occupation',
                'field_type' => 'text',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 12,
                'section' => 'Customer Details',
                'placeholder' => 'Enter occupation',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'current_living_city',
                'field_label' => 'Current Living City',
                'field_type' => 'text',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 13,
                'section' => 'Customer Details',
                'placeholder' => 'Enter city',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'visit_date',
                'field_label' => 'Visit Date',
                'field_type' => 'date',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 14,
                'section' => 'Customer Details',
                'default_value' => date('Y-m-d'),
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'preferred_size',
                'field_label' => 'Preferred Size',
                'field_type' => 'text',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 15,
                'section' => 'Customer Details',
                'placeholder' => 'e.g., 2BHK, 3BHK, Villa',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'client_budget',
                'field_label' => 'Client Budget',
                'field_type' => 'number',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 16,
                'section' => 'Customer Details',
                'placeholder' => 'Enter amount',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'budget_currency',
                'field_label' => 'Budget Currency',
                'field_type' => 'select',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 17,
                'section' => 'Customer Details',
                'options' => [
                    ['value' => 'lakhs', 'label' => 'Lakhs'],
                    ['value' => 'cr', 'label' => 'CR'],
                ],
                'default_value' => 'lakhs',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'finalize_time_period',
                'field_label' => 'Finalize Time Period',
                'field_type' => 'select',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 18,
                'section' => 'Customer Details',
                'options' => [
                    ['value' => '1 month', 'label' => '1 Month'],
                    ['value' => '3 months', 'label' => '3 Months'],
                    ['value' => '6 months', 'label' => '6 Months'],
                    ['value' => '1 year', 'label' => '1 Year'],
                ],
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'purpose',
                'field_label' => 'Purpose',
                'field_type' => 'select',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 19,
                'section' => 'Customer Details',
                'options' => [
                    ['value' => 'Investments', 'label' => 'Investments'],
                    ['value' => 'End Use', 'label' => 'End Use'],
                ],
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'image',
                'field_label' => 'Image Upload',
                'field_type' => 'file',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 20,
                'section' => 'Customer Details',
            ],
            [
                'form_type' => 'customer_registration',
                'field_key' => 'remark',
                'field_label' => 'Remark',
                'field_type' => 'textarea',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 21,
                'section' => 'Customer Details',
                'placeholder' => 'Additional notes or remarks',
            ],
        ];

        // Broker Registration Form Fields
        $brokerFields = [
            [
                'form_type' => 'broker_registration',
                'field_key' => 'registration_type',
                'field_label' => 'Registration Type',
                'field_type' => 'select',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 1,
                'section' => 'Basic Information',
                'options' => [
                    ['value' => 'firm', 'label' => 'Firm'],
                    ['value' => 'individual', 'label' => 'Individual'],
                ],
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'company_name',
                'field_label' => 'Company Name',
                'field_type' => 'text',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 2,
                'section' => 'Basic Information',
                'placeholder' => 'Enter company name',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'address',
                'field_label' => 'Address',
                'field_type' => 'textarea',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 3,
                'section' => 'Basic Information',
                'placeholder' => 'Enter full address',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'contact_number',
                'field_label' => 'Contact Number',
                'field_type' => 'tel',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 4,
                'section' => 'Basic Information',
                'placeholder' => 'Enter contact number',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'email',
                'field_label' => 'Email',
                'field_type' => 'email',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 5,
                'section' => 'Basic Information',
                'placeholder' => 'Enter email address',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'gst',
                'field_label' => 'GST Number',
                'field_type' => 'text',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 6,
                'section' => 'Basic Information',
                'placeholder' => 'Enter GST number',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'rera_reg_no',
                'field_label' => 'RERA Registration Number',
                'field_type' => 'text',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 7,
                'section' => 'Basic Information',
                'placeholder' => 'Enter RERA registration number',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'account_details',
                'field_label' => 'Account Details',
                'field_type' => 'textarea',
                'is_required' => false,
                'is_visible' => true,
                'display_order' => 8,
                'section' => 'Basic Information',
                'placeholder' => 'Enter bank account details',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'username',
                'field_label' => 'Username',
                'field_type' => 'text',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 9,
                'section' => 'Login Credentials',
                'placeholder' => 'Choose a username',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'phone_number',
                'field_label' => 'Phone Number',
                'field_type' => 'tel',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 10,
                'section' => 'Login Credentials',
                'placeholder' => 'Enter phone number',
            ],
            [
                'form_type' => 'broker_registration',
                'field_key' => 'pin',
                'field_label' => 'PIN',
                'field_type' => 'text',
                'is_required' => true,
                'is_visible' => true,
                'display_order' => 11,
                'section' => 'Login Credentials',
                'placeholder' => 'Enter 4-digit PIN',
            ],
        ];

        // Insert customer fields
        foreach ($customerFields as $field) {
            FormConfiguration::create($field);
        }

        // Insert broker fields
        foreach ($brokerFields as $field) {
            FormConfiguration::create($field);
        }

        $this->command->info('Form configurations seeded successfully!');
    }
}
