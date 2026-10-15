<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\EmployeeSalaryStructure;
use App\Models\SalaryStructure;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class EmployeeBulkImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    private array $results = [
        'imported' => 0,
        'failed' => 0,
        'errors' => [],
    ];

    /**
     * Identifiers successfully imported from this workbook.
     */
    private array $seen = [];

    /**
     * Process each non-empty employee row independently.
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = is_numeric($index)
                ? (int) $index + 2
                : 2;

            $data = $this->normalizeRow($row->toArray());

            if ($this->isEmptyRow($data)) {
                continue;
            }

            try {
                $this->importRow($data, $rowNumber);

                $this->results['imported']++;
            } catch (\Throwable $exception) {
                $this->results['failed']++;

                $this->results['errors'][] = [
                    'row' => $rowNumber,
                    'message' => $exception->getMessage(),
                ];
            }
        }
    }

    /**
     * Validate and import one employee with a salary structure assignment.
     */
    private function importRow(array $data, int $rowNumber): void
    {
        $data = $this->normalizeDates($data);

        $validator = Validator::make($data, [
            'employee_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'employee_number'),
            ],

            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'other_name' => ['nullable', 'string', 'max:100'],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other']),
            ],

            'date_of_birth' => [
                'nullable',
                'date',
                'before:today',
            ],

            'national_id' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'national_id'),
            ],

            'passport_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'passport_number'),
            ],

            'phone' => ['nullable', 'string', 'max:30'],
            'alternative_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'physical_address' => ['nullable', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'county' => ['nullable', 'string', 'max:100'],

            'employment_date' => ['required', 'date'],

            'probation_end_date' => [
                'nullable',
                'date',
                'after_or_equal:employment_date',
            ],

            'confirmation_date' => [
                'nullable',
                'date',
                'after_or_equal:employment_date',
            ],

            'employment_type' => [
                'nullable',
                Rule::in([
                    'permanent',
                    'contract',
                    'casual',
                    'part_time',
                    'intern',
                    'apprentice',
                    'temporary',
                ]),
            ],

            'department' => ['nullable', 'string', 'max:150'],
            'job_title' => ['nullable', 'string', 'max:150'],
            'work_location' => ['nullable', 'string', 'max:150'],
            'supervisor' => ['nullable', 'string', 'max:150'],

            'basic_salary' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999999.99',
            ],

            'pay_frequency' => [
                'nullable',
                Rule::in(['monthly', 'weekly', 'bi_weekly', 'daily']),
            ],

            'overtime_eligible' => [
                'nullable',
                Rule::in([0, 1, '0', '1', true, false]),
            ],

            'kra_pin' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'kra_pin'),
            ],

            'nssf_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'nssf_number'),
            ],

            'sha_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees', 'sha_number'),
            ],

            'paye_applicable' => [
                'nullable',
                Rule::in([0, 1, '0', '1', true, false]),
            ],

            'tax_relief_applicable' => [
                'nullable',
                Rule::in([0, 1, '0', '1', true, false]),
            ],

            'pension_applicable' => [
                'nullable',
                Rule::in([0, 1, '0', '1', true, false]),
            ],

            'employee_pension_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'employer_pension_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'payment_method' => [
                'nullable',
                Rule::in(['bank', 'mpesa', 'cash']),
            ],

            'bank_name' => ['nullable', 'string', 'max:150'],
            'bank_branch' => ['nullable', 'string', 'max:150'],
            'bank_account_name' => ['nullable', 'string', 'max:150'],
            'bank_account_number' => ['nullable', 'string', 'max:100'],
            'mpesa_phone' => ['nullable', 'string', 'max:30'],

            'next_of_kin_name' => ['nullable', 'string', 'max:150'],
            'next_of_kin_relationship' => ['nullable', 'string', 'max:100'],
            'next_of_kin_phone' => ['nullable', 'string', 'max:30'],
            'next_of_kin_address' => ['nullable', 'string', 'max:1000'],

            'status' => [
                'nullable',
                Rule::in([
                    'active',
                    'inactive',
                    'suspended',
                    'terminated',
                    'resigned',
                    'retired',
                ]),
            ],

            'exit_date' => ['nullable', 'date'],
            'exit_reason' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:5000'],

            'salary_structure_code' => [
                'required',
                'string',
                'max:255',
            ],

            'salary_structure_effective_from' => [
                'required',
                'date',
            ],
        ]);

        if ($validator->fails()) {
            throw new \RuntimeException(
                implode(' ', $validator->errors()->all())
            );
        }

        $data = $validator->validated();

        /*
         * Reject duplicates within this workbook before saving.
         * Identifiers are added to $seen only after a successful transaction.
         */
        $this->checkDuplicateInWorkbook(
            'employee_number',
            $data['employee_number'],
            $rowNumber
        );

        foreach ([
            'national_id',
            'passport_number',
            'kra_pin',
            'nssf_number',
            'sha_number',
        ] as $field) {
            if (!empty($data[$field])) {
                $this->checkDuplicateInWorkbook(
                    $field,
                    $data[$field],
                    $rowNumber
                );
            }
        }

        $effectiveDate = Carbon::parse(
            $data['salary_structure_effective_from']
        )->toDateString();

        $structureCode = trim($data['salary_structure_code']);

        $structure = SalaryStructure::query()
            ->where('code', $structureCode)
            ->first();

        if (!$structure) {
            throw new \RuntimeException(
                "Salary structure code '{$structureCode}' was not found."
            );
        }

        if ($structure->status !== 'active') {
            throw new \RuntimeException(
                "Salary structure '{$structure->code}' is not active."
            );
        }

        if (
            $structure->effective_date &&
            $structure->effective_date->toDateString() > $effectiveDate
        ) {
            throw new \RuntimeException(
                "Salary structure '{$structure->code}' is not effective by {$effectiveDate}."
            );
        }

        /*
         * Both records must be saved successfully.
         * If either save fails, the transaction rolls back.
         */
        DB::transaction(function () use ($data, $structure, $effectiveDate) {
            $employeeData = [
                'employee_number' => strtoupper(trim($data['employee_number'])),
                'first_name' => trim($data['first_name']),
                'middle_name' => $this->nullableValue($data, 'middle_name'),
                'last_name' => trim($data['last_name']),
                'other_name' => $this->nullableValue($data, 'other_name'),

                'gender' => $this->nullableValue($data, 'gender'),
                'date_of_birth' => $this->nullableValue($data, 'date_of_birth'),
                'national_id' => $this->nullableValue($data, 'national_id'),
                'passport_number' => $this->nullableValue($data, 'passport_number'),

                'phone' => $this->nullableValue($data, 'phone'),
                'alternative_phone' => $this->nullableValue($data, 'alternative_phone'),
                'email' => $this->nullableValue($data, 'email'),
                'physical_address' => $this->nullableValue($data, 'physical_address'),
                'city' => $this->nullableValue($data, 'city'),
                'county' => $this->nullableValue($data, 'county'),

                'employment_date' => $data['employment_date'],
                'probation_end_date' => $this->nullableValue($data, 'probation_end_date'),
                'confirmation_date' => $this->nullableValue($data, 'confirmation_date'),

                'employment_type' => $data['employment_type'] ?? 'permanent',
                'department' => $this->nullableValue($data, 'department'),
                'job_title' => $this->nullableValue($data, 'job_title'),
                'work_location' => $this->nullableValue($data, 'work_location'),
                'supervisor' => $this->nullableValue($data, 'supervisor'),

                'basic_salary' => $data['basic_salary'],
                'pay_frequency' => $data['pay_frequency'] ?? 'monthly',

                'overtime_eligible' => $this->booleanValue(
                    $data,
                    'overtime_eligible',
                    true
                ),

                'kra_pin' => $this->normalizedIdentifier($data, 'kra_pin'),
                'nssf_number' => $this->nullableValue($data, 'nssf_number'),
                'sha_number' => $this->nullableValue($data, 'sha_number'),

                'paye_applicable' => $this->booleanValue(
                    $data,
                    'paye_applicable',
                    true
                ),

                'tax_relief_applicable' => $this->booleanValue(
                    $data,
                    'tax_relief_applicable',
                    true
                ),

                'pension_applicable' => $this->booleanValue(
                    $data,
                    'pension_applicable',
                    false
                ),

                'employee_pension_rate' => $data['employee_pension_rate'] ?? 0,
                'employer_pension_rate' => $data['employer_pension_rate'] ?? 0,

                'payment_method' => $data['payment_method'] ?? 'bank',

                'bank_name' => $this->nullableValue($data, 'bank_name'),
                'bank_branch' => $this->nullableValue($data, 'bank_branch'),
                'bank_account_name' => $this->nullableValue($data, 'bank_account_name'),
                'bank_account_number' => $this->nullableValue($data, 'bank_account_number'),
                'mpesa_phone' => $this->nullableValue($data, 'mpesa_phone'),

                'next_of_kin_name' => $this->nullableValue($data, 'next_of_kin_name'),
                'next_of_kin_relationship' => $this->nullableValue($data, 'next_of_kin_relationship'),
                'next_of_kin_phone' => $this->nullableValue($data, 'next_of_kin_phone'),
                'next_of_kin_address' => $this->nullableValue($data, 'next_of_kin_address'),

                'status' => $data['status'] ?? 'active',
                'exit_date' => $this->nullableValue($data, 'exit_date'),
                'exit_reason' => $this->nullableValue($data, 'exit_reason'),
                'notes' => $this->nullableValue($data, 'notes'),
            ];

            $employee = new Employee();
            $employee->forceFill($employeeData);
            $employee->save();

            $assignment = new EmployeeSalaryStructure();

            $assignment->forceFill([
                'employee_id' => $employee->id,
                'salary_structure_id' => $structure->id,
                'effective_from' => $effectiveDate,
                'effective_to' => null,
                'basic_salary' => $data['basic_salary'],
                'notes' => 'Created through bulk employee import.',
                'status' => 'active',
            ]);

            $assignment->save();
        });

        /*
         * Mark identifiers as seen only after both records are saved.
         */
        $this->seen['employee_number'][strtolower(
            trim($data['employee_number'])
        )] = true;

        foreach ([
            'national_id',
            'passport_number',
            'kra_pin',
            'nssf_number',
            'sha_number',
        ] as $field) {
            if (!empty($data[$field])) {
                $this->seen[$field][strtolower(
                    trim((string) $data[$field])
                )] = true;
            }
        }
    }

    /**
     * Normalize heading names and convert blank strings to null.
     */
    private function normalizeRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $key = strtolower(trim((string) $key));

            if (is_string($value)) {
                $value = trim($value);
                $value = $value === '' ? null : $value;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }

    /**
     * Convert Excel date serials and recognizable date values to Y-m-d.
     */
    private function normalizeDates(array $data): array
    {
        $fields = [
            'date_of_birth',
            'employment_date',
            'probation_end_date',
            'confirmation_date',
            'exit_date',
            'salary_structure_effective_from',
        ];

        foreach ($fields as $field) {
            if (
                !array_key_exists($field, $data) ||
                $data[$field] === null ||
                $data[$field] === ''
            ) {
                $data[$field] = null;
                continue;
            }

            try {
                $value = $data[$field];

                if (is_numeric($value) && (float) $value > 1000) {
                    $data[$field] = ExcelDate::excelToDateTimeObject(
                        (float) $value
                    )->format('Y-m-d');
                } else {
                    $data[$field] = Carbon::parse($value)->toDateString();
                }
            } catch (\Throwable) {
                /*
                 * Keep the original value so validation can report the error.
                 */
            }
        }

        return $data;
    }

    /**
     * Reject a duplicate identifier already imported from this workbook.
     */
    private function checkDuplicateInWorkbook(
        string $field,
        mixed $value,
        int $rowNumber
    ): void {
        if ($value === null || trim((string) $value) === '') {
            return;
        }

        $value = trim((string) $value);
        $key = strtolower($value);

        if (isset($this->seen[$field][$key])) {
            throw new \RuntimeException(
                "Duplicate {$field} '{$value}' appears more than once in this workbook."
            );
        }
    }

    /**
     * Return a nullable field value.
     */
    private function nullableValue(array $data, string $key): mixed
    {
        if (!array_key_exists($key, $data)) {
            return null;
        }

        $value = $data[$key];

        if ($value === null || $value === '') {
            return null;
        }

        return $value;
    }

    /**
     * Normalize identifier fields that are conventionally uppercase.
     */
    private function normalizedIdentifier(array $data, string $key): ?string
    {
        $value = $this->nullableValue($data, $key);

        return $value === null
            ? null
            : strtoupper(trim((string) $value));
    }

    /**
     * Convert accepted spreadsheet values to boolean values.
     */
    private function booleanValue(
        array $data,
        string $key,
        bool $default
    ): bool {
        if (
            !array_key_exists($key, $data) ||
            $data[$key] === null ||
            $data[$key] === ''
        ) {
            return $default;
        }

        return in_array($data[$key], [1, '1', true], true);
    }

    /**
     * Determine whether the row contains no meaningful values.
     */
    private function isEmptyRow(array $data): bool
    {
        foreach ($data as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Return the import summary for the controller.
     */
    public function results(): array
    {
        return $this->results;
    }
}