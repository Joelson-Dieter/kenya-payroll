<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | Company Identity
            |--------------------------------------------------------------------------
            */
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'trading_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'registration_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'business_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Kenyan Statutory Registration
            |--------------------------------------------------------------------------
            */
            'kra_pin' => [
                'nullable',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9\-]+$/',
            ],

            'nssf_employer_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'sha_employer_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'nita_employer_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'alternative_phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'website' => [
                'nullable',
                'url',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | Address
            |--------------------------------------------------------------------------
            */
            'physical_address' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'postal_address' => [
                'nullable',
                'string',
                'max:255',
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            'county' => [
                'nullable',
                'string',
                'max:100',
            ],

            'country' => [
                'required',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payroll Configuration
            |--------------------------------------------------------------------------
            */
            'payroll_frequency' => [
                'required',
                Rule::in([
                    'weekly',
                    'biweekly',
                    'semimonthly',
                    'monthly',
                ]),
            ],

            'currency' => [
                'required',
                'string',
                'size:3',
            ],

            'payroll_start_day' => [
                'required',
                'integer',
                'between:1,31',
            ],

            'financial_year_start' => [
                'required',
                'date_format:m-d',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payslip Configuration
            |--------------------------------------------------------------------------
            */
            'payslip_prefix' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9\-_]+$/',
            ],

            'payslip_footer' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Banking
            |--------------------------------------------------------------------------
            */
            'bank_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bank_branch' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bank_account_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'bank_account_number' => [
                'nullable',
                'string',
                'max:100',
            ],

            'bank_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            'branch_code' => [
                'nullable',
                'string',
                'max:20',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payment Information
            |--------------------------------------------------------------------------
            */
            'mpesa_paybill' => [
                'nullable',
                'string',
                'max:50',
            ],

            'mpesa_till' => [
                'nullable',
                'string',
                'max:50',
            ],

            /*
            |--------------------------------------------------------------------------
            | Branding
            |--------------------------------------------------------------------------
            | The uploaded image is received through the "logo" field.
            | The controller stores its path in the "logo_path" database column.
            |--------------------------------------------------------------------------
            */
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'logo_path' => [
                'nullable',
                'string',
                'max:500',
            ],

            'primary_color' => [
                'required',
                'string',
                'max:20',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The company name is required.',

            'kra_pin.regex' => 'The KRA PIN may only contain letters, numbers and hyphens.',

            'website.url' => 'Please enter a valid website URL.',

            'payroll_frequency.in' => 'Please select a valid payroll frequency.',

            'currency.size' => 'The currency code must contain exactly 3 characters.',

            'payroll_start_day.between' => 'The payroll start day must be between 1 and 31.',

            'financial_year_start.date_format' => 'The financial year start must use the MM-DD format, for example 01-01.',

            'payslip_prefix.regex' => 'The payslip prefix may only contain letters, numbers, hyphens and underscores.',

            'logo.image' => 'The company logo must be a valid image.',

            'logo.mimes' => 'The company logo must be a JPG, JPEG, PNG or WEBP image.',

            'logo.max' => 'The company logo must not exceed 2 MB.',

            'primary_color.regex' => 'The primary color must be a valid 6-digit hexadecimal color, for example #0d4154.',
        ];
    }

    /**
     * Prepare input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'country' => $this->input('country', 'Kenya'),
            'currency' => strtoupper($this->input('currency', 'KES')),
            'payslip_prefix' => strtoupper($this->input('payslip_prefix', 'PS')),
            'primary_color' => $this->input('primary_color', '#0d4154'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}