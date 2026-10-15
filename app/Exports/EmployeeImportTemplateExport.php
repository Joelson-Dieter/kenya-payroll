<?php

namespace App\Exports;

use App\Models\SalaryStructure;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Employee bulk-import workbook.
 */
class EmployeeImportTemplateExport implements Export, WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new EmployeeTemplateSheet(),
            new EmployeeImportInstructionsSheet(),
            new AvailableSalaryStructuresSheet(),
        ];
    }
}

/**
 * Employee data entry worksheet.
 */
class EmployeeTemplateSheet implements
    FromArray,
    WithHeadings,
    WithTitle,
    ShouldAutoSize,
    WithStyles
{
    public function headings(): array
    {
        return [
            'employee_number',
            'first_name',
            'middle_name',
            'last_name',
            'other_name',
            'gender',
            'date_of_birth',
            'national_id',
            'passport_number',
            'phone',
            'alternative_phone',
            'email',
            'physical_address',
            'city',
            'county',
            'employment_date',
            'probation_end_date',
            'confirmation_date',
            'employment_type',
            'department',
            'job_title',
            'work_location',
            'supervisor',
            'basic_salary',
            'pay_frequency',
            'overtime_eligible',
            'kra_pin',
            'nssf_number',
            'sha_number',
            'paye_applicable',
            'tax_relief_applicable',
            'pension_applicable',
            'employee_pension_rate',
            'employer_pension_rate',
            'payment_method',
            'bank_name',
            'bank_branch',
            'bank_account_name',
            'bank_account_number',
            'mpesa_phone',
            'next_of_kin_name',
            'next_of_kin_relationship',
            'next_of_kin_phone',
            'next_of_kin_address',
            'status',
            'notes',
            'salary_structure_code',
            'salary_structure_effective_from',
        ];
    }

    public function array(): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Employees';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        $sheet->setAutoFilter(
            'A1:' . $sheet->getHighestColumn() . '1'
        );

        $sheet->getRowDimension(1)->setRowHeight(32);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '0D4154',
                    ],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'wrapText' => true,
                ],
            ],
        ];
    }
}

/**
 * Instructions worksheet.
 */
class EmployeeImportInstructionsSheet implements
    FromArray,
    WithHeadings,
    WithTitle,
    ShouldAutoSize,
    WithStyles
{
    public function headings(): array
    {
        return [
            'Field',
            'Instructions',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Required fields',
                'employee_number, first_name, last_name, employment_date, basic_salary, salary_structure_code and salary_structure_effective_from.',
            ],
            [
                'Employee number',
                'Must be unique. Do not reuse an existing employee number.',
            ],
            [
                'Names',
                'Enter first_name and last_name. Other name fields are optional.',
            ],
            [
                'Dates',
                'Use YYYY-MM-DD format, for example 2026-10-01.',
            ],
            [
                'Gender',
                'Use male, female or other. Leave blank if not provided.',
            ],
            [
                'Employment type',
                'Use permanent, contract, casual, part_time, intern, apprentice or temporary.',
            ],
            [
                'Pay frequency',
                'Use monthly, weekly, bi_weekly or daily.',
            ],
            [
                'Basic salary',
                'Enter a non-negative amount in KES, for example 35000.00. Do not include commas or currency symbols.',
            ],
            [
                'Overtime eligible',
                'Use 1 for yes or 0 for no.',
            ],
            [
                'PAYE applicable',
                'Use 1 for yes or 0 for no.',
            ],
            [
                'Tax relief applicable',
                'Use 1 for yes or 0 for no.',
            ],
            [
                'Pension applicable',
                'Use 1 for yes or 0 for no.',
            ],
            [
                'Pension rates',
                'Enter percentage rates as numbers, for example 5 for 5%. Leave at 0 if not applicable.',
            ],
            [
                'Payment method',
                'Use bank, mpesa or cash.',
            ],
            [
                'Employee status',
                'Use active for a new employee unless you have a specific reason to use another supported status.',
            ],
            [
                'Salary structure code',
                'Enter the exact code from the Salary Structures worksheet. The structure must be active and available on the effective date.',
            ],
            [
                'Salary structure effective date',
                'Enter the date this salary structure assignment should begin, using YYYY-MM-DD format.',
            ],
            [
                'Optional fields',
                'Leave optional fields blank when unknown. Do not delete or rename the column headings.',
            ],
            [
                'Unique identifiers',
                'Employee number must be unique. National ID, passport number, KRA PIN, NSSF number and SHA number must not duplicate existing records or other rows.',
            ],
            [
                'Existing employees',
                'This template is intended for new employees. Existing employee records should not be overwritten by the import.',
            ],
            [
                'Before uploading',
                'Check for missing required values, duplicate identifiers, incorrect dates and invalid salary structure codes.',
            ],
        ];
    }

    public function title(): string
    {
        return 'Instructions';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(100);
        $sheet->getStyle('B:B')->getAlignment()->setWrapText(true);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '0D4154',
                    ],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'wrapText' => true,
                ],
            ],
        ];
    }
}

/**
 * Salary structure lookup worksheet.
 */
class AvailableSalaryStructuresSheet implements
    FromCollection,
    WithHeadings,
    WithTitle,
    ShouldAutoSize,
    WithStyles
{
    public function headings(): array
    {
        return [
            'code',
            'name',
            'status',
            'effective_date',
        ];
    }

    public function collection(): Enumerable
    {
        return SalaryStructure::query()
            ->orderBy('code')
            ->get([
                'code',
                'name',
                'status',
                'effective_date',
            ])
            ->map(function (SalaryStructure $structure): array {
                return [
                    'code' => $structure->code,
                    'name' => $structure->name,
                    'status' => $structure->status,
                    'effective_date' => $structure->effective_date
                        ? $structure->effective_date->format('Y-m-d')
                        : '',
                ];
            });
    }

    public function title(): string
    {
        return 'Salary Structures';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->freezePane('A2');

        $sheet->setAutoFilter(
            'A1:' . $sheet->getHighestColumn() . '1'
        );

        $sheet->getRowDimension(1)->setRowHeight(28);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '0D4154',
                    ],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'wrapText' => true,
                ],
            ],
        ];
    }
}
