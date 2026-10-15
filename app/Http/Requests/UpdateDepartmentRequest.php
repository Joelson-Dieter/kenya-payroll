<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isAdministrator();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $department = $this->route('department');

        $departmentId = $department?->id;

        $companyId = $this->integer('company_id');

        return [
            'company_id' => [
                'required',
                'integer',
                'exists:companies,id',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'code' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('departments', 'code')
                    ->ignore($departmentId)
                    ->where(function ($query) use ($companyId) {
                        return $query->where('company_id', $companyId);
                    }),
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
             * The Employee relationship will be connected after
             * the Employees module is created.
             */
            'department_head_id' => [
                'nullable',
                'integer',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /**
     * Prepare input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->filled('name')
                ? trim((string) $this->name)
                : null,

            'code' => $this->filled('code')
                ? strtoupper(trim((string) $this->code))
                : null,

            'description' => $this->filled('description')
                ? trim((string) $this->description)
                : null,

            'notes' => $this->filled('notes')
                ? trim((string) $this->notes)
                : null,
        ]);
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'company_id.required' => 'Please select the company for this department.',

            'company_id.exists' => 'The selected company does not exist.',

            'name.required' => 'Please enter the department name.',

            'name.max' => 'The department name may not exceed 150 characters.',

            'code.required' => 'Please enter a department code.',

            'code.regex' => 'The department code may only contain letters, numbers, hyphens and underscores.',

            'code.unique' => 'This department code is already in use by the selected company.',

            'status.required' => 'Please select the department status.',

            'status.in' => 'The selected department status is invalid.',
        ];
    }

    /**
     * Custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'company_id' => 'company',
            'department_head_id' => 'department head',
        ];
    }
}