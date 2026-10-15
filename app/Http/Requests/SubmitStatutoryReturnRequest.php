<?php

namespace App\Http\Requests;

use App\Models\StatutoryReturn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitStatutoryReturnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the statutory return being submitted.
     */
    protected function statutoryReturn(): ?StatutoryReturn
    {
        $return = $this->route('statutoryReturn');

        return $return instanceof StatutoryReturn
            ? $return
            : null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $statutoryReturn = $this->statutoryReturn();

        return [
            'submission_reference' => [
                'required',
                'string',
                'max:150',
                'min:2',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
             * The submission action is only valid for a reviewed return.
             * The controller/service remains responsible for the final
             * workflow transition check.
             */
            'status' => [
                'sometimes',
                'nullable',
                'string',
                Rule::in([
                    'reviewed',
                ]),
            ],
        ];
    }

    /**
     * Prepare request data before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('submission_reference')) {
            $data['submission_reference'] = trim(
                (string) $this->input('submission_reference')
            );
        }

        if ($this->has('notes')) {
            $notes = $this->input('notes');

            $data['notes'] = is_string($notes)
                ? trim($notes)
                : $notes;
        }

        if ($data !== []) {
            $this->merge($data);
        }
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'submission_reference.required' =>
                'A submission reference is required before the statutory return can be submitted.',

            'submission_reference.min' =>
                'The submission reference must contain at least 2 characters.',

            'submission_reference.max' =>
                'The submission reference may not exceed 150 characters.',

            'submission_reference.string' =>
                'The submission reference must be a valid text value.',

            'notes.string' =>
                'The notes must be a valid text value.',

            'notes.max' =>
                'The notes may not exceed 2,000 characters.',

            'status.in' =>
                'The statutory return must be in reviewed status before submission.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $statutoryReturn = $this->statutoryReturn();

            if (! $statutoryReturn) {
                $validator->errors()->add(
                    'statutoryReturn',
                    'The statutory return could not be identified.'
                );

                return;
            }

            if ($statutoryReturn->status !== 'reviewed') {
                $validator->errors()->add(
                    'status',
                    'Only a reviewed statutory return can be submitted.'
                );
            }

            /*
             * A return must have a valid liability amount before submission.
             */
            $totalAmount = round(
                (float) $statutoryReturn->total_amount,
                2
            );

            if ($totalAmount < 0) {
                $validator->errors()->add(
                    'total_amount',
                    'The statutory return has an invalid liability amount.'
                );
            }

            /*
             * Submission must happen before the return is paid or filed.
             */
            if (
                $statutoryReturn->submitted_at !== null &&
                $statutoryReturn->submission_reference !== null
            ) {
                $validator->errors()->add(
                    'submission_reference',
                    'This statutory return has already been submitted.'
                );
            }
        });
    }

    /**
     * Get validated submission reference.
     */
    public function submissionReference(): string
    {
        return trim(
            (string) $this->validated('submission_reference')
        );
    }

    /**
     * Get optional notes.
     */
    public function submissionNotes(): ?string
    {
        $notes = $this->validated('notes');

        if ($notes === null || trim((string) $notes) === '') {
            return null;
        }

        return trim((string) $notes);
    }
}