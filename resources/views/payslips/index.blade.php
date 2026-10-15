<x-app-layout title="Payslips">



@php

    $totalPayslips = \App\Models\Payslip::count();



    $matchingPayslips = isset($payslips) && method_exists($payslips, 'total')

        ? $payslips->total()

        : (isset($payslips) ? $payslips->count() : 0);



    $issuedCount = \App\Models\Payslip::where('status', \App\Models\Payslip::STATUS_ISSUED)->count();

    $draftCount = \App\Models\Payslip::where('status', \App\Models\Payslip::STATUS_DRAFT)->count();

    $generatedCount = \App\Models\Payslip::where('status', 'generated')->count();

    $cancelledCount = \App\Models\Payslip::where('status', \App\Models\Payslip::STATUS_CANCELLED)->count();



    $notYetIssuedCount = $draftCount + $generatedCount;



    $issuedNetPay = (float) \App\Models\Payslip::where(

        'status',

        \App\Models\Payslip::STATUS_ISSUED

    )->sum('net_pay');



    $hasFilters = request()->hasAny([

        'search', 'status', 'payroll_run_id', 'employee_id', 'from_date', 'to_date',

    ]);



    $selectedRun = isset($payrollRuns)

        ? $payrollRuns->firstWhere('id', request('payroll_run_id'))

        : null;

@endphp



<style>

    /*

    |--------------------------------------------------------------------------

    | Compact Payslips Page

    |--------------------------------------------------------------------------

    | The negative top margin offsets excess spacing from the main layout.

    | If your navigation layout changes, adjust --kp-top-offset below.

    */

    .kp-page {
        width: 100%;
        max-width: none;
        /* Keep a visible gap below the top navigation/sidebar area. */
        margin: 0;
        padding: 16px 12px 24px;
        color: #17313b;
        font-size: 16px;
        box-sizing: border-box;
    }



    .kp-page *,

    .kp-page *::before,

    .kp-page *::after {

        box-sizing: border-box;

    }



    .kp-page a { text-decoration: none; }

    .kp-page a:hover { text-decoration: none; }



    .kp-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 0px;

        padding: 13px 17px;

        margin: 0 0 11px;

        background: #fff;

        border: 1px solid #d7e3e7;

        border-left: 4px solid #0d4154;

        border-radius: 9px;

        box-shadow: 0 2px 7px rgba(13,65,84,.04);

    }



    .kp-header-content { min-width: 0; flex: 1; }

    .kp-breadcrumb { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 4px; color: #6b7d85; font-size: 14px; }

    .kp-breadcrumb a { color: #0d4154; font-weight: 700; }

    .kp-eyebrow { color: #1f6b83; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; }

    .kp-title { margin: 3px 0; color: #092f3d; font-size: 25px; font-weight: 800; line-height: 1.2; }

    .kp-subtitle { margin: 4px 0 0; color: #6b7d85; font-size: 14px; line-height: 1.45; }

    .kp-header-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; }



    .kp-btn {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 7px;

        min-height: 37px;

        padding: 7px 12px;

        border: 1px solid #d7e3e7;

        border-radius: 6px;

        font: inherit;

        font-size: 14px;

        font-weight: 700;

        cursor: pointer;

        white-space: nowrap;

    }



    .kp-btn-primary { color: #fff; background: #0d4154; border-color: #0d4154; }

    .kp-btn-primary:hover { color: #fff; background: #092f3d; }

    .kp-btn-light { color: #0d4154; background: #fff; }

    .kp-btn-light:hover { background: #eaf3f6; }

    .kp-btn-success { color: #fff; background: #16794a; border-color: #16794a; }

    .kp-btn-success:hover { color: #fff; background: #12613d; }

    .kp-header-actions form { margin: 0; }



    .kp-alert { margin-bottom: 10px; padding: 10px 13px; border-radius: 7px; font-size: 14px; }

    .kp-alert-success { color: #155b3a; background: #eaf7f0; border: 1px solid #cce9d8; }

    .kp-alert-danger { color: #8c1d16; background: #fff0ef; border: 1px solid #f0cbc7; }



    .kp-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 11px; }

    .kp-stat { position: relative; overflow: hidden; min-width: 0; padding: 13px 15px; background: #fff; border: 1px solid #d7e3e7; border-radius: 8px; box-shadow: 0 2px 7px rgba(13,65,84,.04); }

    .kp-stat::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: var(--stat-color, #0d4154); }

    .kp-stat-label { color: #6b7d85; font-size: 12px; font-weight: 800; letter-spacing: .035em; text-transform: uppercase; }

    .kp-stat-value { margin-top: 6px; color: var(--stat-color, #092f3d); font-size: 23px; line-height: 1.2; font-weight: 800; overflow-wrap: anywhere; }

    .kp-stat-note { margin-top: 4px; color: #6b7d85; font-size: 12px; line-height: 1.4; }

    .kp-stat-blue { --stat-color: #0d4154; background: linear-gradient(135deg, #fff, #f0f7fa); }

    .kp-stat-green { --stat-color: #16794a; background: linear-gradient(135deg, #fff, #effaf3); }

    .kp-stat-orange { --stat-color: #a86400; background: linear-gradient(135deg, #fff, #fff8eb); }

    .kp-stat-purple { --stat-color: #6941a5; background: linear-gradient(135deg, #fff, #f7f2ff); }



    .kp-card { overflow: hidden; width: 100%; min-width: 0; margin-bottom: 11px; background: #fff; border: 1px solid #d7e3e7; border-radius: 8px; box-shadow: 0 2px 9px rgba(13,65,84,.04); }

    .kp-card-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 9px; padding: 11px 14px; border-bottom: 1px solid #e7eef1; }

    .kp-card-title { margin: 0; color: #092f3d; font-size: 16px; font-weight: 800; }

    .kp-card-description { margin: 3px 0 0; color: #6b7d85; font-size: 13px; line-height: 1.4; }

    .kp-count { color: #526a73; font-size: 13px; font-weight: 700; }

    .kp-filter { padding: 12px 14px; background: #fbfdfe; }

    .kp-filter-grid { display: grid; grid-template-columns: minmax(190px, 1.6fr) repeat(3, minmax(140px, 1fr)); gap: 10px; align-items: end; }

    .kp-field { min-width: 0; }

    .kp-label { display: block; margin-bottom: 4px; color: #38515b; font-size: 13px; font-weight: 700; }

    .kp-input, .kp-select { width: 100%; min-width: 0; min-height: 38px; padding: 7px 9px; color: #17313b; background: #fff; border: 1px solid #cddce1; border-radius: 6px; font: inherit; font-size: 14px; }

    .kp-input:focus, .kp-select:focus { outline: 2px solid rgba(31,107,131,.15); border-color: #1f6b83; }

    .kp-filter-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; grid-column: 1 / -1; }



    .kp-table-wrap { width: 100%; overflow-x: auto; }

    .kp-table { width: 100%; min-width: 1100px; border-collapse: collapse; }

    .kp-table th { padding: 10px 11px; color: #526a73; background: #f6fafb; border-bottom: 1px solid #d7e3e7; text-align: left; font-size: 12px; font-weight: 800; letter-spacing: .035em; text-transform: uppercase; white-space: nowrap; }

    .kp-table td { padding: 10px 11px; border-bottom: 1px solid #edf2f4; vertical-align: middle; font-size: 14px; }

    .kp-table tbody tr:hover { background: #f8fbfc; }

    .kp-table tbody tr:last-child td { border-bottom: 0; }

    .kp-primary-text { color: #17313b; font-weight: 750; }

    .kp-secondary-text { margin-top: 3px; color: #6b7d85; font-size: 12px; }

    .kp-link { color: #0d4154; font-weight: 750; }

    .kp-link:hover { text-decoration: underline !important; }

    .kp-money { color: #17313b; font-weight: 750; white-space: nowrap; font-variant-numeric: tabular-nums; }

    .kp-net { color: #0d4154; font-weight: 800; }



    .kp-status { display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px; border-radius: 999px; font-size: 12px; font-weight: 750; white-space: nowrap; }

    .kp-status-dot { width: 6px; height: 6px; flex-shrink: 0; border-radius: 50%; background: currentColor; }

    .kp-status-issued { color: #16794a; background: #eaf7f0; }

    .kp-status-generated { color: #175e88; background: #eaf4fb; }

    .kp-status-draft { color: #a86400; background: #fff7e7; }

    .kp-status-cancelled { color: #b42318; background: #fff0ef; }

    .kp-status-default { color: #53666e; background: #eef2f4; }



    .kp-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; min-width: 240px; }

    .kp-action { display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 6px 8px; color: #0d4154; background: #f2f7f8; border: 1px solid #d7e3e7; border-radius: 5px; font-size: 12px; font-weight: 700; white-space: nowrap; }

    .kp-action:hover { color: #fff; background: #0d4154; border-color: #0d4154; }



    .kp-empty { padding: 34px 18px; text-align: center; }

    .kp-empty-icon { display: inline-flex; align-items: center; justify-content: center; width: 50px; height: 50px; margin-bottom: 10px; color: #0d4154; background: #eaf3f6; border-radius: 50%; font-size: 21px; }

    .kp-empty-title { margin: 0; color: #092f3d; font-size: 17px; font-weight: 800; }

    .kp-empty-text { max-width: 600px; margin: 7px auto 0; color: #6b7d85; font-size: 14px; line-height: 1.6; }

    .kp-pagination { padding: 12px 14px; border-top: 1px solid #e7eef1; }



    .kp-workflow { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 9px; padding: 12px; }

    .kp-workflow-item { padding: 11px; background: linear-gradient(135deg, #f7fbfc, #fff); border: 1px solid #e7eef1; border-radius: 7px; }

    .kp-workflow-number { display: inline-flex; align-items: center; justify-content: center; width: 27px; height: 27px; margin-bottom: 7px; color: #fff; background: #0d4154; border-radius: 6px; font-weight: 800; }

    .kp-workflow-title { color: #092f3d; font-size: 14px; font-weight: 800; }

    .kp-workflow-text { margin-top: 4px; color: #6b7d85; font-size: 12px; line-height: 1.5; }



    @media (max-width: 1100px) {

        .kp-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }

        .kp-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }

        .kp-workflow { grid-template-columns: repeat(2, minmax(0, 1fr)); }

    }



    @media (max-width: 650px) {

        .kp-page { margin-top: 0; padding: 14px 8px 18px; }

        .kp-header { align-items: flex-start; flex-direction: column; padding: 12px; }

        .kp-header-actions { width: 100%; }

        .kp-header-actions .kp-btn { white-space: normal; }

        .kp-stats, .kp-filter-grid, .kp-workflow { grid-template-columns: 1fr; }

        .kp-filter-actions { grid-column: auto; }

        .kp-stat-value { font-size: 22px; }

        .kp-count { width: 100%; }

    }



    @media print {

        .kp-page { margin: 0; padding: 0; }

        .kp-header-actions, .kp-filter, .kp-stats, .kp-actions, .kp-pagination, .kp-workflow-card { display: none !important; }

        .kp-card { border: 0; box-shadow: none; }

        .kp-table { min-width: 0; }

    }

</style>



<div class="kp-page">



    @if(session('success'))

        <div class="kp-alert kp-alert-success">

            <i class="fa-solid fa-circle-check"></i>

            {{ session('success') }}

        </div>

    @endif



    @if(session('error'))

        <div class="kp-alert kp-alert-danger">

            <i class="fa-solid fa-circle-exclamation"></i>

            {{ session('error') }}

        </div>

    @endif



    <div class="kp-header">

        <div class="kp-header-content">

            <div class="kp-breadcrumb">

                <a href="{{ route('dashboard') }}">Dashboard</a>

                <span>/</span><span>Payroll</span><span>/</span><span>Payslips</span>

            </div>



            <div class="kp-eyebrow">Payroll Documents</div>

            <h1 class="kp-title">Payslips</h1>

            <p class="kp-subtitle">

                View, generate and manage employee payslips from posted payroll runs.

                Open a payroll run to review its payslips and issue any that are still pending.

            </p>

        </div>



        <div class="kp-header-actions">

            <a href="{{ route('payroll-runs.index') }}" class="kp-btn kp-btn-light">

                <i class="fa-solid fa-calculator"></i> Payroll Runs

            </a>



            @if(isset($payrollRuns) && $payrollRuns->isNotEmpty())

                <a href="{{ route('payslips.payroll-run', $payrollRuns->first()) }}" class="kp-btn kp-btn-primary">

                    <i class="fa-solid fa-folder-open"></i> Open Latest Payroll Run

                </a>

            @endif



            @if($selectedRun && $selectedRun->status === \App\Models\PayrollRun::STATUS_POSTED)

                <form method="POST"

                      action="{{ route('payslips.generate.payroll-run', $selectedRun) }}"

                      onsubmit="return confirm('Generate or retrieve payslips for eligible employees in this posted payroll run?');">

                    @csrf

                    <button type="submit" class="kp-btn kp-btn-success">

                        <i class="fa-solid fa-file-circle-plus"></i> Generate Run Payslips

                    </button>

                </form>

            @endif

        </div>

    </div>



    <div class="kp-stats">

        <div class="kp-stat kp-stat-blue">

            <div class="kp-stat-label">Total Payslips</div>

            <div class="kp-stat-value">{{ number_format($totalPayslips) }}</div>

            <div class="kp-stat-note">All historical payslip records</div>

        </div>



        <div class="kp-stat kp-stat-green">

            <div class="kp-stat-label">Issued</div>

            <div class="kp-stat-value">{{ number_format($issuedCount) }}</div>

            <div class="kp-stat-note">Payslips formally issued</div>

        </div>



        <div class="kp-stat kp-stat-orange">

            <div class="kp-stat-label">Not Yet Issued</div>

            <div class="kp-stat-value">{{ number_format($notYetIssuedCount) }}</div>

            <div class="kp-stat-note">

                {{ number_format($generatedCount) }} generated · {{ number_format($draftCount) }} draft

            </div>

        </div>



        <div class="kp-stat kp-stat-purple">

            <div class="kp-stat-label">Issued Net Pay</div>

            <div class="kp-stat-value">KSh {{ number_format($issuedNetPay, 2) }}</div>

            <div class="kp-stat-note">Combined net pay for issued payslips</div>

        </div>

    </div>



    <div class="kp-card">

        <div class="kp-card-header">

            <div>

                <h2 class="kp-card-title"><i class="fa-solid fa-filter"></i> Search &amp; Filter</h2>

                <p class="kp-card-description">Find payslips by employee, payroll run, status or pay date.</p>

            </div>

        </div>



        <form method="GET" action="{{ route('payslips.index') }}" class="kp-filter">

            <div class="kp-filter-grid">

                <div class="kp-field">

                    <label for="search" class="kp-label">Search</label>

                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="kp-input" placeholder="Payslip number, employee or period">

                </div>



                <div class="kp-field">

                    <label for="payroll_run_id" class="kp-label">Payroll Run</label>

                    <select id="payroll_run_id" name="payroll_run_id" class="kp-select">

                        <option value="">All Posted Runs</option>

                        @foreach($payrollRuns as $run)

                            <option value="{{ $run->id }}" @selected((string) request('payroll_run_id') === (string) $run->id)>

                                {{ $run->run_number }}

                                @if($run->payrollPeriod)

                                    — {{ $run->payrollPeriod->name ?? $run->payrollPeriod->code ?? '' }}

                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>



                <div class="kp-field">

                    <label for="employee_id" class="kp-label">Employee</label>

                    <select id="employee_id" name="employee_id" class="kp-select">

                        <option value="">All Employees</option>

                        @foreach($employees as $employee)

                            @php

                                $employeeDisplayName = trim(

                                    ($employee->first_name ?? '') . ' ' .

                                    ($employee->middle_name ?? '') . ' ' .

                                    ($employee->last_name ?? '')

                                );



                                if ($employeeDisplayName === '') {

                                    $employeeDisplayName = $employee->name

                                        ?? $employee->full_name

                                        ?? $employee->employee_number

                                        ?? ('Employee #' . $employee->id);

                                }

                            @endphp

                            <option value="{{ $employee->id }}" @selected((string) request('employee_id') === (string) $employee->id)>

                                {{ $employee->employee_number ?? '—' }} — {{ $employeeDisplayName }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <div class="kp-field">

                    <label for="status" class="kp-label">Status</label>

                    <select id="status" name="status" class="kp-select">

                        <option value="">All Statuses</option>

                        @foreach($statuses as $statusValue => $statusLabel)

                            <option value="{{ $statusValue }}" @selected(request('status') === $statusValue)>

                                {{ $statusLabel }}

                            </option>

                        @endforeach

                        @if(!array_key_exists('generated', $statuses))

                            <option value="generated" @selected(request('status') === 'generated')>Generated</option>

                        @endif

                    </select>

                </div>



                <div class="kp-field">

                    <label for="from_date" class="kp-label">Pay Date From</label>

                    <input type="date" id="from_date" name="from_date" value="{{ request('from_date') }}" class="kp-input">

                </div>



                <div class="kp-field">

                    <label for="to_date" class="kp-label">Pay Date To</label>

                    <input type="date" id="to_date" name="to_date" value="{{ request('to_date') }}" class="kp-input">

                </div>



                <div class="kp-filter-actions">

                    <button type="submit" class="kp-btn kp-btn-primary">

                        <i class="fa-solid fa-magnifying-glass"></i> Apply Filters

                    </button>

                    <a href="{{ route('payslips.index') }}" class="kp-btn kp-btn-light">

                        <i class="fa-solid fa-rotate-left"></i> Clear Filters

                    </a>

                </div>

            </div>

        </form>

    </div>



    <div class="kp-card">

        <div class="kp-card-header">

            <div>

                <h2 class="kp-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> Payslip Register</h2>

                <p class="kp-card-description">Generated, issued and historical employee payslips.</p>

            </div>

            <div class="kp-count">

                {{ number_format($matchingPayslips) }} matching current filter{{ $matchingPayslips === 1 ? '' : 's' }}

            </div>

        </div>



        @if($payslips->count())

            <div class="kp-table-wrap">

                <table class="kp-table">

                    <thead>

                        <tr>

                            <th>Payslip</th><th>Employee</th><th>Payroll Run</th>

                            <th>Pay Period</th><th>Pay Date</th><th>Gross Pay</th>

                            <th>Deductions</th><th>Net Pay</th><th>Status</th><th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($payslips as $payslip)

                            @php

                                $status = (string) $payslip->status;



                                $statusClass = match ($status) {

                                    \App\Models\Payslip::STATUS_ISSUED => 'kp-status-issued',

                                    \App\Models\Payslip::STATUS_CANCELLED => 'kp-status-cancelled',

                                    \App\Models\Payslip::STATUS_DRAFT => 'kp-status-draft',

                                    'generated' => 'kp-status-generated',

                                    default => 'kp-status-default',

                                };



                                $employeeName = $payslip->employee_name

                                    ?? trim(($payslip->employee?->first_name ?? '') . ' ' .

                                        ($payslip->employee?->last_name ?? ''));



                                $employeeName = trim($employeeName) !== '' ? $employeeName : 'Employee';



                                $periodName = $payslip->payroll_period_name

                                    ?? $payslip->payrollRun?->payrollPeriod?->name

                                    ?? $payslip->payrollRun?->payrollPeriod?->code

                                    ?? '—';



                                $periodStart = $payslip->period_start ?? $payslip->pay_period_start ?? null;

                                $periodEnd = $payslip->period_end ?? $payslip->pay_period_end ?? null;

                                $statusLabel = ucwords(str_replace(['_', '-'], ' ', $status));

                            @endphp



                            <tr>

                                <td>

                                    <a href="{{ route('payslips.show', $payslip) }}" class="kp-link">

                                        {{ $payslip->payslip_number ?? ('PS-' . $payslip->id) }}

                                    </a>

                                    <div class="kp-secondary-text">{{ strtoupper($payslip->currency ?? 'KES') }}</div>

                                </td>

                                <td>

                                    <div class="kp-primary-text">{{ $employeeName }}</div>

                                    <div class="kp-secondary-text">

                                        {{ $payslip->employee_number ?? $payslip->employee?->employee_number ?? 'No employee number' }}

                                    </div>

                                </td>

                                <td>

                                    @if($payslip->payrollRun)

                                        <a href="{{ route('payslips.payroll-run', $payslip->payrollRun) }}" class="kp-link">

                                            {{ $payslip->payrollRun->run_number ?? ('Run #' . $payslip->payroll_run_id) }}

                                        </a>

                                        <div class="kp-secondary-text">Open run payslips</div>

                                    @else

                                        —

                                    @endif

                                </td>

                                <td>

                                    <div class="kp-primary-text">{{ $periodName }}</div>

                                    @if($periodStart || $periodEnd)

                                        <div class="kp-secondary-text">

                                            {{ $periodStart ? \Illuminate\Support\Carbon::parse($periodStart)->format('d M Y') : '—' }}

                                            –

                                            {{ $periodEnd ? \Illuminate\Support\Carbon::parse($periodEnd)->format('d M Y') : '—' }}

                                        </div>

                                    @endif

                                </td>

                                <td>

                                    {{ $payslip->pay_date ? \Illuminate\Support\Carbon::parse($payslip->pay_date)->format('d M Y') : '—' }}

                                </td>

                                <td class="kp-money">KSh {{ number_format((float) ($payslip->gross_pay ?? 0), 2) }}</td>

                                <td class="kp-money">KSh {{ number_format((float) ($payslip->total_deductions ?? 0), 2) }}</td>

                                <td class="kp-money kp-net">KSh {{ number_format((float) ($payslip->net_pay ?? 0), 2) }}</td>

                                <td>

                                    <span class="kp-status {{ $statusClass }}">

                                        <span class="kp-status-dot"></span>{{ $statusLabel }}

                                    </span>

                                </td>

                                <td>

                                    <div class="kp-actions">

                                        <a href="{{ route('payslips.show', $payslip) }}" class="kp-action" title="View payslip">

                                            <i class="fa-solid fa-eye"></i> View

                                        </a>

                                        <a href="{{ route('payslips.print', $payslip) }}" target="_blank" rel="noopener" class="kp-action" title="Print payslip">

                                            <i class="fa-solid fa-print"></i> Print

                                        </a>

                                        @if($payslip->employee)

                                            <a href="{{ route('payslips.employee', $payslip->employee) }}" class="kp-action" title="Employee payslip history">

                                                <i class="fa-solid fa-clock-rotate-left"></i> History

                                            </a>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>



            @if($payslips->hasPages())

                <div class="kp-pagination">

                    {{ $payslips->withQueryString()->links() }}

                </div>

            @endif

        @else

            <div class="kp-empty">

                <div class="kp-empty-icon"><i class="fa-solid fa-file-invoice"></i></div>

                <h3 class="kp-empty-title">No Payslips Found</h3>

                <p class="kp-empty-text">

                    There are no payslips matching the current filters.

                    Clear the filters or generate payslips from a posted payroll run.

                </p>

                @if($hasFilters)

                    <div style="margin-top: 14px;">

                        <a href="{{ route('payslips.index') }}" class="kp-btn kp-btn-light">

                            <i class="fa-solid fa-rotate-left"></i> Clear Filters

                        </a>

                    </div>

                @endif

            </div>

        @endif

    </div>



    <div class="kp-card kp-workflow-card">

        <div class="kp-card-header">

            <div>

                <h2 class="kp-card-title"><i class="fa-solid fa-route"></i> Payslip Workflow</h2>

                <p class="kp-card-description">Follow these steps to create and distribute accurate payroll documents.</p>

            </div>

        </div>



        <div class="kp-workflow">

            <div class="kp-workflow-item">

                <div class="kp-workflow-number">1</div>

                <div class="kp-workflow-title">Process Payroll</div>

                <div class="kp-workflow-text">Calculate and review employee payroll results.</div>

            </div>

            <div class="kp-workflow-item">

                <div class="kp-workflow-number">2</div>

                <div class="kp-workflow-title">Post Payroll</div>

                <div class="kp-workflow-text">Finalize the payroll run as the official historical record.</div>

            </div>

            <div class="kp-workflow-item">

                <div class="kp-workflow-number">3</div>

                <div class="kp-workflow-title">Generate Payslips</div>

                <div class="kp-workflow-text">Capture each employee's payroll values in a payslip snapshot.</div>

            </div>

            <div class="kp-workflow-item">

                <div class="kp-workflow-number">4</div>

                <div class="kp-workflow-title">Issue Payslips</div>

                <div class="kp-workflow-text">Open the relevant payroll run and issue payslips that are still pending.</div>

            </div>

        </div>

    </div>



</div>



</x-app-layout>
