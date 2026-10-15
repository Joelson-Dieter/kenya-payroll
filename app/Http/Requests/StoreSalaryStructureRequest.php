<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalaryStructureRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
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
                'unique:salary_structures,code',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'inactive',
                ]),
            ],

            'effective_date' => [
                'nullable',
                'date',
            ],
        ];
    }

    /**
     * Prepare the input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name)
                ? trim($this->name)
                : $this->name,

            'code' => is_string($this->code)
                ? strtoupper(trim($this->code))
                : $this->code,
        ]);
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' =>
                'The salary structure name is required.',

            'name.max' =>
                'The salary structure name may not exceed 255 characters.',

            'code.required' =>
                'The salary structure code is required.',

            'code.alpha_dash' =>
                'The salary structure code may only contain letters, numbers, dashes and underscores.',

            'code.unique' =>
                'This salary structure code is already in use.',

            'status.required' =>
                'Please select a salary structure status.',

            'status.in' =>
                'The salary structure status must be active or inactive.',

            'effective_date.date' =>
                'The effective date must be a valid date.',
        ];
    }

    /**
     * Get validated data with normalized values.
     */
    public function validatedData(): array
    {
        $validated = $this->validated();

        if (isset($validated['name'])) {
            $validated['name'] = trim($validated['name']);
        }

        if (isset($validated['code'])) {
            $validated['code'] = strtoupper(
                trim($validated['code'])
            );
        }

        if (
            array_key_exists(
                'description',
                $validated
            )
            && is_string($validated['description'])
        ) {
            $validated['description'] = trim(
                $validated['description']
            );
        }

        return $validated;
    }
}