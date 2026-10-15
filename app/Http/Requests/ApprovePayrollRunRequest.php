<?php

namespace App\Http\Requests;

use App\Models\PayrollRun;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class ApprovePayrollRunRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Prepare request data.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'payroll_run_id' => $this->route('payrollRun')?->id,
        ]);
    }

    /**
     * Get validation rules.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'payroll_run_id' => [
                'required',
                'integer',
                'exists:payroll_runs,id',
            ],
        ];
    }

    /**
     * Validate approval workflow state.
     */
    protected function passedValidation(): void
    {
        $payrollRun = $this->route('payrollRun');

        if (! $payrollRun instanceof PayrollRun) {
            throw ValidationException::withMessages([
                'payroll_run' => 'The selected payroll run could not be found.',
            ]);
        }

        if ($payrollRun->status !== PayrollRun::STATUS_REVIEWED) {
            throw ValidationException::withMessages([
                'payroll_run' => sprintf(
                    'Only a reviewed payroll run can be approved. Current status: %s.',
                    $this->statusLabel($payrollRun->status)
                ),
            ]);
        }

        if (! $payrollRun->reviewed_at || ! $payrollRun->reviewed_by) {
            throw ValidationException::withMessages([
                'payroll_run' => 'The payroll run does not have a valid review record.',
            ]);
        }
    }

    /**
     * Get the payroll run from the route.
     */
    public function payrollRun(): PayrollRun
    {
        return $this->route('payrollRun');
    }

    /**
     * Convert status to a readable label.
     */
    protected function statusLabel(?string $status): string
    {
        return match ($status) {
            PayrollRun::STATUS_DRAFT => 'Draft',
            PayrollRun::STATUS_PROCESSING => 'Processing',
            PayrollRun::STATUS_PROCESSED => 'Processed',
            PayrollRun::STATUS_REVIEWED => 'Reviewed',
            PayrollRun::STATUS_APPROVED => 'Approved',
            PayrollRun::STATUS_POSTED => 'Posted',
            PayrollRun::STATUS_CANCELLED => 'Cancelled',
            default => ucfirst((string) $status),
        };
    }

    /**
     * Validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'payroll_run_id.required' => 'A payroll run is required.',
            'payroll_run_id.integer' => 'The payroll run ID must be valid.',
            'payroll_run_id.exists' => 'The selected payroll run no longer exists.',
        ];
    }
}