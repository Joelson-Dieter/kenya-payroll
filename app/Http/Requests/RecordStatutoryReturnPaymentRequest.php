<?php

namespace App\Http\Requests;

use App\Models\StatutoryReturn;
use Illuminate\Foundation\Http\FormRequest;

class RecordStatutoryReturnPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the statutory return being paid.
     */
    protected function statutoryReturn(): ?StatutoryReturn
    {
        $return = $this->route('statutoryReturn');

        return $return instanceof StatutoryReturn
            ? $return
            : null;
    }

    /**
     * Prepare request data before validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('payment_reference')) {
            $data['payment_reference'] = trim(
                (string) $this->input('payment_reference')
            );
        }

        if ($this->has('paid_amount')) {
            $amount = $this->input('paid_amount');

            if ($amount !== null && $amount !== '') {
                $data['paid_amount'] = is_numeric($amount)
                    ? round((float) $amount, 2)
                    : $amount;
            }
        }

        if ($this->has('paid_at')) {
            $data['paid_at'] = $this->input('paid_at');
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
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'paid_amount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
            ],

            'payment_reference' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],

            'paid_at' => [
                'nullable',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'paid_amount.required' =>
                'The payment amount is required.',

            'paid_amount.numeric' =>
                'The payment amount must be a valid number.',

            'paid_amount.gt' =>
                'The payment amount must be greater than zero.',

            'paid_amount.decimal' =>
                'The payment amount may contain a maximum of two decimal places.',

            'payment_reference.required' =>
                'A payment reference is required.',

            'payment_reference.min' =>
                'The payment reference must contain at least 2 characters.',

            'payment_reference.max' =>
                'The payment reference may not exceed 150 characters.',

            'paid_at.date' =>
                'The payment date must be a valid date.',

            'notes.max' =>
                'The notes may not exceed 2,000 characters.',
        ];
    }

    /**
     * Configure additional validation rules.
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

            /*
             * Payment is only allowed after submission.
             *
             * A partially paid return remains submitted and may be paid
             * again until the full liability has been cleared.
             */
            if ($statutoryReturn->status !== 'submitted') {
                $validator->errors()->add(
                    'status',
                    'Only a submitted statutory return can receive payment.'
                );
            }

            $totalAmount = round(
                (float) $statutoryReturn->total_amount,
                2
            );

            $alreadyPaid = round(
                (float) ($statutoryReturn->paid_amount ?? 0),
                2
            );

            $outstanding = round(
                max(0, $totalAmount - $alreadyPaid),
                2
            );

            if ($outstanding <= 0) {
                $validator->errors()->add(
                    'paid_amount',
                    'This statutory return has already been fully paid.'
                );

                return;
            }

            /*
             * Validate against the actual outstanding liability.
             */
            $requestedAmount = $this->input('paid_amount');

            if (
                is_numeric($requestedAmount) &&
                (float) $requestedAmount > $outstanding
            ) {
                $validator->errors()->add(
                    'paid_amount',
                    sprintf(
                        'The payment cannot exceed the outstanding amount of KSh %s.',
                        number_format($outstanding, 2)
                    )
                );
            }

            /*
             * A payment date cannot be in the future.
             */
            if ($this->filled('paid_at')) {
                try {
                    $paidAt = \Carbon\Carbon::parse(
                        $this->input('paid_at')
                    );

                    if ($paidAt->isFuture()) {
                        $validator->errors()->add(
                            'paid_at',
                            'The payment date cannot be in the future.'
                        );
                    }
                } catch (\Throwable) {
                    /*
                     * The normal date validation rule handles malformed
                     * dates, so no additional error is required here.
                     */
                }
            }

            /*
             * A payment reference should not be reused for another
             * statutory return.
             */
            $paymentReference = trim(
                (string) $this->input('payment_reference')
            );

            if ($paymentReference !== '') {
                $duplicate = StatutoryReturn::query()
                    ->where('payment_reference', $paymentReference)
                    ->whereKey('!=', $statutoryReturn->getKey())
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add(
                        'payment_reference',
                        'This payment reference has already been used on another statutory return.'
                    );
                }
            }
        });
    }

    /**
     * Get the validated payment amount.
     */
    public function paidAmount(): float
    {
        return round(
            (float) $this->validated('paid_amount'),
            2
        );
    }

    /**
     * Get the validated payment reference.
     */
    public function paymentReference(): string
    {
        return trim(
            (string) $this->validated('payment_reference')
        );
    }

    /**
     * Get the validated payment date.
     */
    public function paidAt(): ?string
    {
        $paidAt = $this->validated('paid_at');

        if (! $paidAt) {
            return null;
        }

        return $paidAt;
    }

    /**
     * Get optional payment notes.
     */
    public function paymentNotes(): ?string
    {
        $notes = $this->validated('notes');

        if ($notes === null || trim((string) $notes) === '') {
            return null;
        }

        return trim((string) $notes);
    }

    /**
     * Get the current outstanding amount.
     */
    public function outstandingAmount(): float
    {
        $statutoryReturn = $this->statutoryReturn();

        if (! $statutoryReturn) {
            return 0.00;
        }

        $totalAmount = round(
            (float) $statutoryReturn->total_amount,
            2
        );

        $alreadyPaid = round(
            (float) ($statutoryReturn->paid_amount ?? 0),
            2
        );

        return round(
            max(0, $totalAmount - $alreadyPaid),
            2
        );
    }
}