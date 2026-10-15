<?php

namespace App\Http\Requests;

use App\Models\SalaryComponent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSalaryComponentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the salary component being updated.
     */
    protected function salaryComponent(): ?SalaryComponent
    {
        // Support common Laravel resource route parameter names.
        foreach (['salaryComponent', 'salary_component'] as $parameter) {
            $component = $this->route($parameter);

            if ($component instanceof SalaryComponent) {
                return $component;
            }
        }

        // Fallback: inspect all route parameters for the bound model.
        foreach ($this->route()?->parameters() ?? [] as $parameter) {
            if ($parameter instanceof SalaryComponent) {
                return $parameter;
            }
        }

        return null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $salaryComponent = $this->salaryComponent();

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('salary_components', 'code')
                    ->ignore($salaryComponent?->getKey()),
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'type' => [
                'required',
                Rule::in([
                    'earning',
                    'deduction',
                    'employer',
                ]),
            ],

            'calculation_type' => [
                'required',
                Rule::in([
                    'fixed',
                    'percentage',
                    'percentage_of_basic',
                ]),
            ],

            'default_value' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'taxable' => [
                'nullable',
                'boolean',
            ],

            'pensionable' => [
                'nullable',
                'boolean',
            ],

            'statutory' => [
                'nullable',
                'boolean',
            ],

            'recurring' => [
                'nullable',
                'boolean',
            ],

            'minimum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
            ],

            'maximum_value' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999999.99',
                'gte:minimum_value',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:999999',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => $this->filled('code')
                ? strtoupper(trim((string) $this->input('code')))
                : null,

            'name' => $this->filled('name')
                ? trim((string) $this->input('name'))
                : null,

            'description' => $this->filled('description')
                ? trim((string) $this->input('description'))
                : null,

            'default_value' => $this->filled('default_value')
                ? $this->input('default_value')
                : 0,

            'sort_order' => $this->filled('sort_order')
                ? $this->input('sort_order')
                : 0,

            'taxable' => $this->boolean('taxable'),

            'pensionable' => $this->boolean('pensionable'),

            'statutory' => $this->boolean('statutory'),

            'recurring' => $this->has('recurring')
                ? $this->boolean('recurring')
                : true,
        ]);
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'Please enter the salary component name.',

            'code.required' =>
                'Please enter a unique component code.',

            'code.alpha_dash' =>
                'The component code may only contain letters, numbers, dashes and underscores.',

            'code.unique' =>
                'This component code is already in use.',

            'type.required' =>
                'Please select the component type.',

            'type.in' =>
                'The selected component type is invalid.',

            'calculation_type.required' =>
                'Please select how this component is calculated.',

            'calculation_type.in' =>
                'The selected calculation method is invalid.',

            'default_value.required' =>
                'Please enter the default value or rate.',

            'default_value.numeric' =>
                'The default value must be a valid number.',

            'default_value.min' =>
                'The default value cannot be negative.',

            'minimum_value.numeric' =>
                'The minimum value must be a valid number.',

            'maximum_value.numeric' =>
                'The maximum value must be a valid number.',

            'maximum_value.gte' =>
                'The maximum value must be greater than or equal to the minimum value.',

            'status.required' =>
                'Please select the component status.',

            'status.in' =>
                'The selected status is invalid.',
        ];
    }

    /**
     * Get custom attribute names for validation errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'component name',
            'code' => 'component code',
            'default_value' => 'default value',
            'calculation_type' => 'calculation method',
            'minimum_value' => 'minimum value',
            'maximum_value' => 'maximum value',
            'sort_order' => 'display order',
        ];
    }
}