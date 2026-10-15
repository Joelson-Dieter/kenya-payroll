{{-- resources/views/employee-salary-structures/show.blade.php --}}

<x-app-layout title="Salary Structure Assignment Details">

    @php
        /*
        |--------------------------------------------------------------------------
        | Assignment Data
        |--------------------------------------------------------------------------
        */

        $assignment = $employeeSalaryStructure;

        $employee = $assignment->employee;
        $structure = $assignment->salaryStructure;

        /*
        |--------------------------------------------------------------------------
        | Employee
        |--------------------------------------------------------------------------
        */

        $employeeName = trim(implode(' ', array_filter([
            $employee?->first_name,
            $employee?->middle_name,
            $employee?->last_name,
        ])));

        $employeeName = $employeeName !== ''
            ? $employeeName
            : ($employee?->name ?? 'Employee');

        $employeeNumber =
            $employee?->employee_number
            ?? $employee?->employee_no
            ?? '—';

        $departmentName =
            $employee?->department?->name
            ?? $employee?->department_name
            ?? '—';

        $positionName =
            $employee?->position?->name
            ?? $employee?->position_name
            ?? $employee?->job_title
            ?? '—';

        /*
        |--------------------------------------------------------------------------
        | Structure
        |--------------------------------------------------------------------------
        */

        $structureName = $structure?->name ?? 'Salary Structure';

        $structureCode = $structure?->code ?? '—';

        /*
        |--------------------------------------------------------------------------
        | Assignment Status
        |--------------------------------------------------------------------------
        */

        $status = $assignment->status ?? 'active';

        $isCurrent = method_exists($assignment, 'isCurrent')
            ? $assignment->isCurrent()
            : false;

        $isExpired = method_exists($assignment, 'isExpired')
            ? $assignment->isExpired()
            : false;

        if ($isCurrent) {
            $statusLabel = 'Current';
            $statusClass = 'active';
        } elseif ($isExpired) {
            $statusLabel = 'Expired';
            $statusClass = 'inactive';
        } elseif ($status === 'active') {
            $statusLabel = 'Active';
            $statusClass = 'active';
        } else {
            $statusLabel = $assignment->status_label ?? ucfirst($status);
            $statusClass = 'inactive';
        }

        /*
        |--------------------------------------------------------------------------
        | Dates
        |--------------------------------------------------------------------------
        */

        $effectiveFrom = $assignment->effective_from
            ? $assignment->effective_from->format('d M Y')
            : '—';

        $effectiveTo = $assignment->effective_to
            ? $assignment->effective_to->format('d M Y')
            : 'Open-ended';

        /*
        |--------------------------------------------------------------------------
        | Salary
        |--------------------------------------------------------------------------
        */

        $assignmentOverride =
            $assignment->basic_salary
            ?? $assignment->salary
            ?? $assignment->override_basic_salary
            ?? null;

        $effectiveBasicSalary =
            $assignment->effective_basic_salary
            ?? $assignmentOverride
            ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Payroll Components
        |--------------------------------------------------------------------------
        */

        $components = $assignment->enabledComponents();

        $earnings = $assignment->earningComponents();

        $deductions = $assignment->deductionComponents();

        $employerContributions = $assignment->employerComponents();

        /*
        |--------------------------------------------------------------------------
        | Component Helpers
        |--------------------------------------------------------------------------
        */

        $componentCalculationLabel = function ($component) {
            return $component->calculation_type_label
                ?? $component->calculation_type
                ?? $component->calculation
                ?? 'Fixed';
        };

        $componentValue = function ($component) {

            if (isset($component->formatted_value)) {
                return $component->formatted_value;
            }

            $value = $component->value ?? 0;

            $calculationType = strtolower(
                (string) (
                    $component->calculation_type
                    ?? $component->calculation
                    ?? ''
                )
            );

            if (
                str_contains($calculationType, 'percent')
                || str_contains($calculationType, '%')
            ) {
                return number_format((float) $value, 2) . '%';
            }

            return 'KES ' . number_format((float) $value, 2);
        };

        $isTaxable = function ($component) {
            return (bool) (
                $component->is_taxable
                ?? $component->taxable
                ?? false
            );
        };

        $isPensionable = function ($component) {
            return (bool) (
                $component->is_pensionable
                ?? $component->pensionable
                ?? false
            );
        };
    @endphp


    <div class="kp-assignment-show">

        {{-- ================================================================
            PAGE HEADER
        ================================================================= --}}
        <div class="page-header">

            <div class="page-header-left">

                <div class="breadcrumb">

                    <a href="{{ route('employee-salary-structures.index') }}">
                        Payroll
                    </a>

                    <span>/</span>

                    <a href="{{ route('employee-salary-structures.index') }}">
                        Employee Salary Structures
                    </a>

                    <span>/</span>

                    <strong>Assignment Details</strong>

                </div>

                <div class="title-row">

                    <div class="title-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <rect x="3" y="4" width="18" height="16" rx="2"/>

                            <path d="M8 9h8"/>
                            <path d="M8 13h5"/>

                            <circle cx="17" cy="15" r="2"/>

                        </svg>

                    </div>

                    <div>

                        <h1>
                            {{ $employeeName }}
                        </h1>

                        <p>
                            View and manage the salary structure assignment,
                            salary basis, effective dates and payroll components.
                        </p>

                    </div>

                </div>

            </div>


            <div class="page-actions">

                <a
                    href="{{ route('employee-salary-structures.index') }}"
                    class="btn btn-light"
                >

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M19 12H5"/>
                        <path d="M12 19l-7-7 7-7"/>

                    </svg>

                    Back

                </a>


                <a
                    href="{{ route('employee-salary-structures.edit', $assignment) }}"
                    class="btn btn-primary"
                >

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <path d="M12 20h9"/>

                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>

                    </svg>

                    Edit Assignment

                </a>

            </div>

        </div>


        {{-- ================================================================
            SUMMARY
        ================================================================= --}}
        <div class="summary-grid">

            {{-- Employee --}}
            <div class="summary-card">

                <div class="summary-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="8" r="3"/>

                        <path d="M5 21c.8-4 3.1-6 7-6s6.2 2 7 6"/>

                    </svg>

                </div>

                <div>

                    <span class="summary-label">
                        Employee
                    </span>

                    <strong>
                        {{ $employeeName }}
                    </strong>

                </div>

            </div>


            {{-- Structure --}}
            <div class="summary-card">

                <div class="summary-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M3 21h18"/>

                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>

                        <path d="M9 7h1"/>
                        <path d="M14 7h1"/>

                        <path d="M9 11h1"/>
                        <path d="M14 11h1"/>

                        <path d="M9 15h1"/>
                        <path d="M14 15h1"/>

                    </svg>

                </div>

                <div>

                    <span class="summary-label">
                        Salary Structure
                    </span>

                    <strong>
                        {{ $structureName }}
                    </strong>

                </div>

            </div>


            {{-- Status --}}
            <div class="summary-card">

                <div class="summary-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M8 12l2.5 2.5L16 9"/>

                    </svg>

                </div>

                <div>

                    <span class="summary-label">
                        Status
                    </span>

                    <strong class="status-text {{ $statusClass }}">
                        {{ $statusLabel }}
                    </strong>

                </div>

            </div>


            {{-- Basic Salary --}}
            <div class="summary-card">

                <div class="summary-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M12 2v20"/>

                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>

                    </svg>

                </div>

                <div>

                    <span class="summary-label">
                        Effective Basic Salary
                    </span>

                    <strong>
                        KES {{ number_format((float) $effectiveBasicSalary, 2) }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- ================================================================
            EMPLOYEE INFORMATION
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="12" cy="8" r="3"/>

                        <path d="M5 21c.8-4 3.1-6 7-6s6.2 2 7 6"/>

                    </svg>

                </div>

                <div>

                    <h2>
                        Employee Information
                    </h2>

                    <p>
                        Employee details associated with this salary structure assignment.
                    </p>

                </div>

            </div>


            <div class="details-grid">

                <div class="detail-item">

                    <span>
                        Employee Name
                    </span>

                    <strong>
                        {{ $employeeName }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Employee Number
                    </span>

                    <strong>
                        {{ $employeeNumber }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Position
                    </span>

                    <strong>
                        {{ $positionName }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Department
                    </span>

                    <strong>
                        {{ $departmentName }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- ================================================================
            ASSIGNMENT DETAILS
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="3" y="4" width="18" height="17" rx="2"/>

                        <path d="M16 2v4"/>
                        <path d="M8 2v4"/>

                        <path d="M3 10h18"/>

                        <path d="M8 14h3"/>
                        <path d="M8 17h6"/>

                    </svg>

                </div>

                <div>

                    <h2>
                        Assignment Details
                    </h2>

                    <p>
                        Salary structure and effective period configuration.
                    </p>

                </div>

            </div>


            <div class="details-grid">

                <div class="detail-item">

                    <span>
                        Salary Structure
                    </span>

                    <strong>
                        {{ $structureName }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Structure Code
                    </span>

                    <strong>
                        {{ $structureCode }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Assignment Status
                    </span>

                    @if($statusClass === 'active')

                        <span class="status-badge active">
                            <span></span>
                            {{ $statusLabel }}
                        </span>

                    @else

                        <span class="status-badge inactive">
                            <span></span>
                            {{ $statusLabel }}
                        </span>

                    @endif

                </div>


                <div class="detail-item">

                    <span>
                        Effective From
                    </span>

                    <strong>
                        {{ $effectiveFrom }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Effective To
                    </span>

                    <strong>
                        {{ $effectiveTo }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Created
                    </span>

                    <strong>
                        {{ $assignment->created_at?->format('d M Y, H:i') ?: '—' }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- ================================================================
            SALARY BASIS
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <path d="M12 2v20"/>

                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"/>

                    </svg>

                </div>

                <div>

                    <h2>
                        Salary Basis
                    </h2>

                    <p>
                        Basic salary values used by payroll calculations.
                    </p>

                </div>

            </div>


            <div class="details-grid">

                <div class="detail-item">

                    <span>
                        Effective Basic Salary
                    </span>

                    <strong class="money-value">
                        KES {{ number_format((float) $effectiveBasicSalary, 2) }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Assignment Override
                    </span>

                    <strong class="money-value">

                        @if($assignmentOverride !== null)
                            KES {{ number_format((float) $assignmentOverride, 2) }}
                        @else
                            —
                        @endif

                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Salary Structure
                    </span>

                    <strong>
                        {{ $structureName }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span>
                        Structure Code
                    </span>

                    <strong>
                        {{ $structureCode }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- ================================================================
            PAYROLL COMPONENTS
        ================================================================= --}}
        <div class="section-card">

            <div class="section-heading">

                <div class="section-heading-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <rect x="3" y="4" width="18" height="16" rx="2"/>

                        <path d="M7 8h10"/>
                        <path d="M7 12h4"/>
                        <path d="M7 16h6"/>

                    </svg>

                </div>

                <div>

                    <h2>
                        Payroll Components
                    </h2>

                    <p>
                        Earnings, deductions and employer contributions enabled for this assignment.
                    </p>

                </div>

            </div>


            <div class="component-content">


                {{-- ========================================================
                    EARNINGS
                ========================================================= --}}

                <div class="component-section">

                    <div class="component-section-header">

                        <div>

                            <h3>
                                Earnings
                            </h3>

                            <p>
                                Income components included in the employee's payroll.
                            </p>

                        </div>

                        <span class="component-count">
                            {{ $earnings->count() }}
                        </span>

                    </div>


                    @if($earnings->count())

                        <div class="component-table-wrap">

                            <table class="component-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Component
                                        </th>

                                        <th>
                                            Calculation
                                        </th>

                                        <th>
                                            Flags
                                        </th>

                                        <th class="amount-column">
                                            Value
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($earnings as $component)

                                        <tr>

                                            <td>

                                                <strong class="component-name">
                                                    {{ $component->name ?? 'Unnamed Component' }}
                                                </strong>

                                                @if(!empty($component->code))

                                                    <span class="component-code">
                                                        {{ $component->code }}
                                                    </span>

                                                @endif

                                            </td>


                                            <td>
                                                {{ $componentCalculationLabel($component) }}
                                            </td>


                                            <td>

                                                <div class="component-flags">

                                                    @if($isTaxable($component))

                                                        <span class="flag active">
                                                            Taxable
                                                        </span>

                                                    @else

                                                        <span class="flag">
                                                            Non-taxable
                                                        </span>

                                                    @endif


                                                    @if($isPensionable($component))

                                                        <span class="flag active">
                                                            Pensionable
                                                        </span>

                                                    @endif

                                                </div>

                                            </td>


                                            <td class="amount-column">

                                                <strong>
                                                    {{ $componentValue($component) }}
                                                </strong>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-components">
                            No earnings are enabled for this assignment.
                        </div>

                    @endif

                </div>


                {{-- ========================================================
                    DEDUCTIONS
                ========================================================= --}}

                <div class="component-section">

                    <div class="component-section-header">

                        <div>

                            <h3>
                                Deductions
                            </h3>

                            <p>
                                Employee deductions applied during payroll processing.
                            </p>

                        </div>

                        <span class="component-count">
                            {{ $deductions->count() }}
                        </span>

                    </div>


                    @if($deductions->count())

                        <div class="component-table-wrap">

                            <table class="component-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Component
                                        </th>

                                        <th>
                                            Calculation
                                        </th>

                                        <th>
                                            Flags
                                        </th>

                                        <th class="amount-column">
                                            Value
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($deductions as $component)

                                        <tr>

                                            <td>

                                                <strong class="component-name">
                                                    {{ $component->name ?? 'Unnamed Component' }}
                                                </strong>

                                                @if(!empty($component->code))

                                                    <span class="component-code">
                                                        {{ $component->code }}
                                                    </span>

                                                @endif

                                            </td>


                                            <td>
                                                {{ $componentCalculationLabel($component) }}
                                            </td>


                                            <td>

                                                <div class="component-flags">

                                                    @if($isTaxable($component))

                                                        <span class="flag active">
                                                            Taxable
                                                        </span>

                                                    @else

                                                        <span class="flag">
                                                            Non-taxable
                                                        </span>

                                                    @endif


                                                    @if($isPensionable($component))

                                                        <span class="flag active">
                                                            Pensionable
                                                        </span>

                                                    @endif

                                                </div>

                                            </td>


                                            <td class="amount-column">

                                                <strong>
                                                    {{ $componentValue($component) }}
                                                </strong>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-components">
                            No deductions are enabled for this assignment.
                        </div>

                    @endif

                </div>


                {{-- ========================================================
                    EMPLOYER CONTRIBUTIONS
                ========================================================= --}}

                <div class="component-section">

                    <div class="component-section-header">

                        <div>

                            <h3>
                                Employer Contributions
                            </h3>

                            <p>
                                Employer-funded payroll contributions associated with the assignment.
                            </p>

                        </div>

                        <span class="component-count">
                            {{ $employerContributions->count() }}
                        </span>

                    </div>


                    @if($employerContributions->count())

                        <div class="component-table-wrap">

                            <table class="component-table">

                                <thead>

                                    <tr>

                                        <th>
                                            Component
                                        </th>

                                        <th>
                                            Calculation
                                        </th>

                                        <th>
                                            Flags
                                        </th>

                                        <th class="amount-column">
                                            Value
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach($employerContributions as $component)

                                        <tr>

                                            <td>

                                                <strong class="component-name">
                                                    {{ $component->name ?? 'Unnamed Component' }}
                                                </strong>

                                                @if(!empty($component->code))

                                                    <span class="component-code">
                                                        {{ $component->code }}
                                                    </span>

                                                @endif

                                            </td>


                                            <td>
                                                {{ $componentCalculationLabel($component) }}
                                            </td>


                                            <td>

                                                <div class="component-flags">

                                                    @if($isTaxable($component))

                                                        <span class="flag active">
                                                            Taxable
                                                        </span>

                                                    @else

                                                        <span class="flag">
                                                            Non-taxable
                                                        </span>

                                                    @endif


                                                    @if($isPensionable($component))

                                                        <span class="flag active">
                                                            Pensionable
                                                        </span>

                                                    @endif

                                                </div>

                                            </td>


                                            <td class="amount-column">

                                                <strong>
                                                    {{ $componentValue($component) }}
                                                </strong>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-components">
                            No employer contributions are enabled for this assignment.
                        </div>

                    @endif

                </div>


            </div>

        </div>


        {{-- ================================================================
            ASSIGNMENT NOTES
        ================================================================= --}}
        @if(!empty($assignment->notes))

            <div class="section-card">

                <div class="section-heading">

                    <div class="section-heading-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8">

                            <path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5Z"/>

                            <path d="M8 8h8"/>
                            <path d="M8 12h8"/>
                            <path d="M8 16h5"/>

                        </svg>

                    </div>

                    <div>

                        <h2>
                            Assignment Notes
                        </h2>

                        <p>
                            Additional information recorded for this assignment.
                        </p>

                    </div>

                </div>


                <div class="notes-content">
                    {{ $assignment->notes }}
                </div>

            </div>

        @endif


        {{-- ================================================================
            BOTTOM ACTIONS
        ================================================================= --}}
        <div class="bottom-actions">

            <a
                href="{{ route('employee-salary-structures.index') }}"
                class="btn btn-light"
            >

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <path d="M19 12H5"/>
                    <path d="M12 19l-7-7 7-7"/>

                </svg>

                Back to Assignments

            </a>


            <a
                href="{{ route('employee-salary-structures.edit', $assignment) }}"
                class="btn btn-primary"
            >

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <path d="M12 20h9"/>

                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>

                </svg>

                Edit Assignment

            </a>

        </div>


    </div>


    {{-- ================================================================
        PAGE STYLES
    ================================================================= --}}
    <style>

        .kp-assignment-show {
            width: 100%;
            max-width: none;
            padding: 18px 20px 40px;
            font-size: 16px;
            color: #24343b;
        }


        /* ------------------------------------------------------------
           HEADER
        ------------------------------------------------------------ */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 18px;
        }

        .page-header-left {
            min-width: 0;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 10px;
            color: #7a8b92;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #0d4154;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb strong {
            color: #55666d;
            font-weight: 600;
        }

        .title-row {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .title-icon {
            width: 46px;
            height: 46px;
            flex: 0 0 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #0d4154;
            background: #e9f2f5;
            border: 1px solid #cddfe5;
            border-radius: 12px;
        }

        .title-icon svg {
            width: 23px;
            height: 23px;
        }

        .title-row h1 {
            margin: 0;
            color: #163944;
            font-size: 25px;
            line-height: 1.2;
            font-weight: 750;
            letter-spacing: -0.3px;
        }

        .title-row p {
            margin: 4px 0 0;
            color: #72838a;
            font-size: 15px;
        }

        .page-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 9px;
            flex-shrink: 0;
        }


        /* ------------------------------------------------------------
           BUTTONS
        ------------------------------------------------------------ */

        .btn {
            min-height: 40px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 9px 15px;

            border-radius: 8px;
            border: 1px solid transparent;

            text-decoration: none;

            font-size: 15px;
            font-weight: 650;

            cursor: pointer;

            transition:
                transform .15s ease,
                box-shadow .15s ease,
                background .15s ease;
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            color: #fff;
            background: #0d4154;
            border-color: #0d4154;
            box-shadow: 0 3px 8px rgba(13, 65, 84, .16);
        }

        .btn-primary:hover {
            background: #0a3545;
            box-shadow: 0 5px 12px rgba(13, 65, 84, .20);
        }

        .btn-light {
            color: #334950;
            background: #fff;
            border-color: #d7e1e4;
        }

        .btn-light:hover {
            background: #f6f9fa;
            border-color: #bfcfd4;
        }


        /* ------------------------------------------------------------
           SUMMARY
        ------------------------------------------------------------ */

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-card {
            position: relative;

            min-height: 84px;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 14px 16px;

            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 10px;

            box-shadow:
                0 2px 4px rgba(22, 57, 68, .04),
                0 7px 18px rgba(22, 57, 68, .045);

            overflow: hidden;
        }

        .summary-card::before {
            content: "";

            position: absolute;

            left: 0;
            top: 0;
            bottom: 0;

            width: 4px;

            background: #0d4154;
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            flex: 0 0 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #0d4154;
            background: #edf5f7;
            border-radius: 9px;
        }

        .summary-icon svg {
            width: 20px;
            height: 20px;
        }

        .summary-label {
            display: block;

            margin-bottom: 3px;

            color: #7a8b92;

            font-size: 13px;
            font-weight: 600;
        }

        .summary-card strong {
            display: block;

            color: #1b3b45;

            font-size: 15px;
            line-height: 1.3;
            font-weight: 750;

            word-break: break-word;
        }

        .summary-card .status-text.active {
            color: #16805b;
        }

        .summary-card .status-text.inactive {
            color: #a84848;
        }


        /* ------------------------------------------------------------
           SECTION CARDS
        ------------------------------------------------------------ */

        .section-card {
            position: relative;

            margin-bottom: 15px;
            padding: 0;

            background: #fff;
            border: 1px solid #dbe5e8;
            border-radius: 11px;

            box-shadow:
                0 2px 4px rgba(22, 57, 68, .035),
                0 8px 22px rgba(22, 57, 68, .045);

            overflow: hidden;
        }

        .section-card::after {
            content: "";

            position: absolute;

            left: 8px;
            right: 8px;
            bottom: -4px;

            height: 4px;

            border-radius: 0 0 8px 8px;

            background: #e8f0f2;

            z-index: -1;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 15px 18px;

            border-bottom: 1px solid #e4ecee;

            background: linear-gradient(
                90deg,
                #f8fbfc 0%,
                #ffffff 100%
            );
        }

        .section-heading-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #0d4154;
            background: #e9f3f5;
            border: 1px solid #d1e2e6;
            border-radius: 9px;
        }

        .section-heading-icon svg {
            width: 19px;
            height: 19px;
        }

        .section-heading h2 {
            margin: 0;

            color: #183d49;

            font-size: 17px;
            line-height: 1.25;
            font-weight: 750;
        }

        .section-heading p {
            margin: 3px 0 0;

            color: #7b8b91;

            font-size: 14px;
        }


        /* ------------------------------------------------------------
           DETAILS
        ------------------------------------------------------------ */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
        }

        .detail-item {
            min-width: 0;

            padding: 14px 18px;

            border-right: 1px solid #edf1f2;
            border-bottom: 1px solid #edf1f2;
        }

        .detail-item:nth-child(4n) {
            border-right: 0;
        }

        .detail-item:nth-last-child(-n + 4) {
            border-bottom: 0;
        }

        .detail-item span:first-child {
            display: block;

            margin-bottom: 5px;

            color: #829198;

            font-size: 13px;
            font-weight: 600;
        }

        .detail-item strong {
            display: block;

            color: #243f48;

            font-size: 15px;
            line-height: 1.45;
            font-weight: 650;

            overflow-wrap: anywhere;
        }

        .money-value {
            color: #0d4154 !important;
            font-weight: 750 !important;
        }


        /* ------------------------------------------------------------
           STATUS
        ------------------------------------------------------------ */

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            width: fit-content;

            padding: 5px 9px;

            border-radius: 999px;

            font-size: 13px;
            font-weight: 700;
        }

        .status-badge > span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-badge.active {
            color: #167252;
            background: #e8f7f0;
        }

        .status-badge.active > span {
            background: #1d9b6c;
        }

        .status-badge.inactive {
            color: #9a4141;
            background: #faecec;
        }

        .status-badge.inactive > span {
            background: #c45555;
        }


        /* ------------------------------------------------------------
           COMPONENTS
        ------------------------------------------------------------ */

        .component-content {
            padding: 18px;
        }

        .component-section + .component-section {
            margin-top: 22px;
        }

        .component-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;

            margin-bottom: 9px;
        }

        .component-section-header h3 {
            margin: 0;

            color: #183d49;

            font-size: 15px;
            line-height: 1.3;
            font-weight: 750;
        }

        .component-section-header p {
            margin: 3px 0 0;

            color: #7b8b91;

            font-size: 13px;
        }

        .component-count {
            min-width: 28px;
            height: 25px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 0 8px;

            color: #0d4154;
            background: #e9f3f5;
            border: 1px solid #d1e2e6;

            border-radius: 999px;

            font-size: 12px;
            font-weight: 750;
        }

        .component-table-wrap {
            width: 100%;

            overflow-x: auto;

            border: 1px solid #dbe5e8;
            border-radius: 8px;
        }

        .component-table {
            width: 100%;
            min-width: 700px;

            border-collapse: collapse;

            font-size: 14px;
        }

        .component-table th {
            padding: 10px 12px;

            color: #71838a;
            background: #f7fafb;

            border-bottom: 1px solid #dbe5e8;

            text-align: left;

            font-size: 12px;
            font-weight: 750;

            text-transform: uppercase;
            letter-spacing: .03em;
        }

        .component-table td {
            padding: 11px 12px;

            color: #30474f;

            border-bottom: 1px solid #edf1f2;

            vertical-align: middle;
        }

        .component-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .component-table tbody tr:hover td {
            background: #fbfdfe;
        }

        .component-name {
            display: block;

            color: #183d49;

            font-size: 14px;
            font-weight: 700;
        }

        .component-code {
            display: block;

            margin-top: 2px;

            color: #84939a;

            font-size: 12px;
        }

        .component-flags {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .flag {
            display: inline-flex;
            align-items: center;

            padding: 4px 7px;

            color: #718087;
            background: #f4f7f8;

            border: 1px solid #e1e8ea;

            border-radius: 5px;

            font-size: 11px;
            line-height: 1.2;
            font-weight: 650;
        }

        .flag.active {
            color: #167252;
            background: #e9f7f1;
            border-color: #c9e8d9;
        }

        .amount-column {
            text-align: right !important;
            white-space: nowrap;
        }

        .amount-column strong {
            color: #183d49;
            font-size: 14px;
            font-weight: 750;
        }

        .empty-components {
            padding: 18px;

            color: #7b8b91;
            background: #f9fbfc;

            border: 1px dashed #cedcdf;
            border-radius: 8px;

            text-align: center;

            font-size: 14px;
        }


        /* ------------------------------------------------------------
           NOTES
        ------------------------------------------------------------ */

        .notes-content {
            padding: 17px 18px;

            color: #344b53;
            background: #fff;

            font-size: 15px;
            line-height: 1.65;

            white-space: pre-line;
        }


        /* ------------------------------------------------------------
           BOTTOM ACTIONS
        ------------------------------------------------------------ */

        .bottom-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;

            gap: 9px;

            padding-top: 3px;
        }


        /* ------------------------------------------------------------
           RESPONSIVE
        ------------------------------------------------------------ */

        @media (max-width: 1200px) {

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .details-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-item:nth-child(4n) {
                border-right: 1px solid #edf1f2;
            }

            .detail-item:nth-child(2n) {
                border-right: 0;
            }

            .detail-item:nth-last-child(-n + 4) {
                border-bottom: 1px solid #edf1f2;
            }

            .detail-item:nth-last-child(-n + 2) {
                border-bottom: 0;
            }
        }


        @media (max-width: 800px) {

            .kp-assignment-show {
                padding: 14px 12px 30px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .title-row h1 {
                font-size: 22px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .detail-item,
            .detail-item:nth-child(2n),
            .detail-item:nth-child(4n) {
                border-right: 0;
                border-bottom: 1px solid #edf1f2;
            }

            .detail-item:last-child {
                border-bottom: 0;
            }

            .section-heading {
                padding: 14px;
            }

            .detail-item {
                padding: 13px 14px;
            }

            .component-content {
                padding: 14px;
            }
        }


        @media (max-width: 520px) {

            .page-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .page-actions .btn,
            .bottom-actions .btn {
                width: 100%;
            }

            .bottom-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .title-icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }

            .title-row {
                align-items: flex-start;
            }

            .title-row h1 {
                font-size: 20px;
            }

            .component-table {
                min-width: 620px;
            }
        }

    </style>

</x-app-layout>