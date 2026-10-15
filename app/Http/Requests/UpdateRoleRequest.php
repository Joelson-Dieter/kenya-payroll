<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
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
        $role = $this->route('role');

        $roleId = is_object($role)
            ? $role->id
            : $role;

        return [
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:150',
                'alpha_dash',
                Rule::unique('roles', 'slug')->ignore($roleId),
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'permissions' => [
                'nullable',
                'array',
            ],

            'permissions.*' => [
                'integer',
                'distinct',
                'exists:permissions,id',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->name),

            'slug' => filled($this->slug)
                ? strtolower(trim((string) $this->slug))
                : null,
        ]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a role name.',

            'slug.alpha_dash' => 'The role slug may only contain letters, numbers, dashes and underscores.',
            'slug.unique' => 'This role slug is already in use.',

            'permissions.array' => 'The selected permissions are invalid.',
            'permissions.*.exists' => 'One or more selected permissions do not exist.',
        ];
    }
}