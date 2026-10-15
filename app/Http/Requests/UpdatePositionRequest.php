<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePositionRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        /*
        |--------------------------------------------------------------------------
        | Resolve Current Position
        |--------------------------------------------------------------------------
        */

        $positionId = $this->route('position')?->id
            ?? $this->route('position');

        return [
            /*
            |--------------------------------------------------------------------------
            | Organizational Assignment
            |--------------------------------------------------------------------------
            */

            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],

            'department_id' => [
                'nullable',
                'integer',
                Rule::exists('departments', 'id')
                    ->where(function ($query) {
                        $query->where('company_id', $this->company_id);
                    }),
            ],

            /*
            |--------------------------------------------------------------------------
            | Position Identity
            |--------------------------------------------------------------------------
            */

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9][A-Za-z0-9\-_]*$/',
                Rule::unique('positions', 'code')
                    ->where(function ($query) {
                        return $query->where(
                            'company_id',
                            $this->company_id
                        );
                    })
                    ->ignore($positionId),
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            /*
            |--------------------------------------------------------------------------
            | Job Classification
            |--------------------------------------------------------------------------
            */

            'job_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'employment_category' => [
                'required',
                Rule::in([
                    'permanent',
                    'contract',
                    'temporary',
                    'casual',
                    'intern',
                    'part_time',
                ]),
            ],

            /*
            |--------------------------------------------------------------------------
            | Salary Range
            |--------------------------------------------------------------------------
            */

            'minimum_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'maximum_salary' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999999999.99',
                'gte:minimum_salary',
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

            /*
            |--------------------------------------------------------------------------
            | Additional Information
            |--------------------------------------------------------------------------
            */

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    /**
     * Prepare the input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => $this->filled('code')
                ? strtoupper(trim($this->code))
                : null,

            'title' => $this->filled('title')
                ? trim($this->title)
                : $this->title,

            'job_level' => $this->filled('job_level')
                ? trim($this->job_level)
                : $this->job_level,

            'minimum_salary' => $this->filled('minimum_salary')
                ? $this->minimum_salary
                : null,

            'maximum_salary' => $this->filled('maximum_salary')
                ? $this->maximum_salary
                : null,
        ]);
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'company_id.required' =>
                'Please select a company for this position.',

            'company_id.exists' =>
                'The selected company does not exist.',

            'department_id.exists' =>
                'The selected department does not belong to the selected company.',

            'title.required' =>
                'Please enter the position title.',

            'code.unique' =>
                'This position code is already in use by another position in this company.',

            'code.regex' =>
                'The position code may contain only letters, numbers, hyphens and underscores.',

            'employment_category.required' =>
                'Please select an employment category.',

            'employment_category.in' =>
                'Please select a valid employment category.',

            'minimum_salary.numeric' =>
                'The minimum salary must be a valid number.',

            'maximum_salary.numeric' =>
                'The maximum salary must be a valid number.',

            'maximum_salary.gte' =>
                'The maximum salary must be greater than or equal to the minimum salary.',
        ];
    }

    /**
     * Custom attribute names for validation.
     */
    public function attributes(): array
    {
        return [
            'company_id' => 'company',
            'department_id' => 'department',
            'title' => 'position title',
            'code' => 'position code',
            'job_level' => 'job level',
            'employment_category' => 'employment category',
            'minimum_salary' => 'minimum salary',
            'maximum_salary' => 'maximum salary',
            'is_active' => 'status',
        ];
    }
}