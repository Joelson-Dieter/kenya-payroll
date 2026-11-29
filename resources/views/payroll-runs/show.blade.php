<x-app-layout title="Payroll Run Details">
    @php
        $status = $payrollRun->status ?? 'draft';

        $statusLabels = [
            'draft' => 'Draft',
            'processing' => 'Processing',
            'processed' => 'Processed',
            'reviewed' => 'Reviewed',
            'approved' => 'Approved',
            'posted' => 'Posted',
            'cancelled' => 'Cancelled',
        ];

        $statusClasses = [
            'draft' => 'neutral',
            'processing' => 'info',
            'processed' => 'info',
            'reviewed' => 'warning',
            'approved' => 'success',
            'posted' => 'success',
            'cancelled' => 'danger',
        ];

        $statusClass = $statusClasses[$status] ?? 'neutral';

        $workflow = [
            ['label' => 'Period', 'description' => 'Select period'],
            ['label' => 'Calculate', 'description' => 'Calculate payroll'],
            ['label' => 'Review', 'description' => 'Check results'],
            ['label' => 'Approve', 'description' => 'Authorize payroll'],
            ['label' => 'Post', 'description' => 'Finalize payroll'],
        ];

        $currentStep = match ($status) {
            'draft' => 1,
            'processing' => 2,
            'processed' => 3,
            'reviewed' => 4,
            'approved', 'posted' => 5,
            default => 0,
        };

        $money = fn ($value) => 'KSh ' . number_format((float) $value, 2);

        $formatDate = fn ($date) => $date
            ? \Illuminate\Support\Carbon::parse($date)->format('d M Y')
            : '—';

        $formatDateTime = fn ($date) => $date
            ? \Illuminate\Support\Carbon::parse($date)->format('d M Y, H:i')
            : '—';

        $itemsCollection = collect($items ?? []);

        if ($itemsCollection->isEmpty()) {
            $itemsCollection = \App\Models\PayrollRunItem::query()
                ->with('employee')
                ->where('payroll_run_id', $payrollRun->id)
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | Individual adjustment deductions
        |--------------------------------------------------------------------------
        | Read the saved snapshot first. The snapshot contains the actual
        | adjustment labels and amounts used when this payroll was processed.
        | No payroll calculations are performed or changed here.
        */

        $getDeductionLines = function ($item) {
            $snapshot = $item->deductions_snapshot
                ?? $item->deductions
                ?? [];

            if (is_string($snapshot)) {
                $decoded = json_decode($snapshot, true);
                $snapshot = is_array($decoded) ? $decoded : [];
            }

            if ($snapshot instanceof \Illuminate\Support\Collection) {
                $snapshot = $snapshot->toArray();
            }

            if (is_object($snapshot)) {
                $snapshot = (array) $snapshot;
            }

            if (! is_array($snapshot)) {
                return [];
            }

            /*
             * Normal payroll snapshots are a list:
             * [
             *   ['code' => 'SACCO', 'type' => 'deduction',
             *    'label' => 'SACCO Contribution', 'amount' => 1000]
             * ]
             *
             * Also support older/nested snapshot structures.
             */
            if (! array_is_list($snapshot)) {
                foreach ([
                    'deduction_lines',
                    'deductions',
                    'components',
                    'deduction_components',
                    'employee_deductions',
                ] as $key) {
                    if (isset($snapshot[$key]) && is_array($snapshot[$key])) {
                        $snapshot = $snapshot[$key];
                        break;
                    }
                }
            }

            if (! array_is_list($snapshot)) {
                return [];
            }

            $lines = [];

            foreach ($snapshot as $line) {
                if (is_object($line)) {
                    $line = (array) $line;
                }

                if (! is_array($line)) {
                    continue;
                }

                $type = strtolower(trim((string) (
                    $line['type'] ?? $line['category'] ?? 'deduction'
                )));

                if (! in_array($type, ['deduction', 'deductions'], true)) {
                    continue;
                }

                $label = trim((string) (
                    $line['label']
                    ?? $line['name']
                    ?? $line['component_name']
                    ?? $line['deduction_name']
                    ?? $line['adjustment_name']
                    ?? $line['title']
                    ?? $line['description']
                    ?? $line['code']
                    ?? ''
                ));

                $amount = (float) (
                    $line['amount']
                    ?? $line['employee_amount']
                    ?? $line['deduction_amount']
                    ?? $line['value']
                    ?? $line['total']
                    ?? 0
                );

                if ($label === '' || $amount <= 0) {
                    continue;
                }

                $normalisedLabel = mb_strtolower(
                    preg_replace('/\s+/', ' ', $label)
                );

                /*
                 * Statutory deductions already have their own columns.
                 * Exclude them here to prevent duplicate display.
                 */
                $statutoryLabels = [
                    'paye',
                    'pay as you earn',
                    'nssf',
                    'shif',
                    'sha',
                    'housing levy',
                    'affordable housing levy',
                ];

                $isStatutory = false;

                foreach ($statutoryLabels as $statutoryLabel) {
                    if (
                        $normalisedLabel === $statutoryLabel
                        || str_contains($normalisedLabel, $statutoryLabel)
                    ) {
                        $isStatutory = true;
                        break;
                    }
                }

                $code = strtoupper(trim((string) ($line['code'] ?? '')));

                if (in_array($code, [
                    'PAYE',
                    'NSSF',
                    'SHIF',
                    'SHA',
                    'HOUSING_LEVY',
                    'AFFORDABLE_HOUSING_LEVY',
                ], true)) {
                    $isStatutory = true;
                }

                if ($isStatutory) {
                    continue;
                }

                $lines[] = [
                    'label' => $label,
                    'key' => $normalisedLabel,
                    'amount' => $amount,
                ];
            }

            return $lines;
        };

        /*
         * Discover every adjustment deduction used by any employee
         * in this payroll run. This creates the table columns dynamically.
         */
        $deductionColumns = collect();

        foreach ($itemsCollection as $payrollItem) {
            foreach ($getDeductionLines($payrollItem) as $line) {
                if (! $deductionColumns->contains('key', $line['key'])) {
                    $deductionColumns->push([
                        'key' => $line['key'],
                        'label' => $line['label'],
                    ]);
                }
            }
        }

        $itemGross = (float) $itemsCollection->sum('gross_pay');
        $itemDeductions = (float) $itemsCollection->sum('total_deductions');
        $itemNet = (float) $itemsCollection->sum('net_pay');

        $employeeCount = (int) ($payrollRun->employee_count ?? 0);

        if ($employeeCount <= 0) {
            $employeeCount = $itemsCollection->count();
        }

        $grossPay = (float) ($payrollRun->gross_pay ?? 0);

        if ($grossPay <= 0) {
            $grossPay = $itemGross;
        }

        $totalDeductions = (float) ($payrollRun->total_deductions ?? 0);

        if ($totalDeductions <= 0) {
            $totalDeductions = $itemDeductions;
        }

        $netPay = (float) ($payrollRun->net_pay ?? 0);

        if ($netPay <= 0) {
            $netPay = $itemNet;
        }

        $employerContributions = (float) ($payrollRun->employer_contributions ?? 0);

        if ($employerContributions <= 0) {
            $employerContributions = (float) $itemsCollection->sum(
                'total_employer_contributions'
            );
        }

        if ($employerContributions <= 0) {
            $employerContributions = (float) $itemsCollection->sum(
                'employer_contributions'
            );
        }

        $totalPayrollCost = (float) ($payrollRun->total_payroll_cost ?? 0);

        if ($totalPayrollCost <= 0) {
            $totalPayrollCost = $grossPay + $employerContributions;
        }

        $payableItems = $itemStats['payable']
            ?? $itemsCollection->where('is_payable', true)->count();

        $excludedItems = $itemStats['excluded']
            ?? $itemsCollection->filter(
                fn ($item) => ! (bool) $item->is_payable
                    || $item->status === 'excluded'
            )->count();

        $calculatedItems = $itemStats['calculated']
            ?? $itemsCollection->whereIn('status', [
                'calculated', 'reviewed', 'approved', 'posted',
            ])->count();

        $canProcess = method_exists($payrollRun, 'canProcess')
            ? $payrollRun->canProcess()
            : $status === 'draft';

        $canRecalculate = method_exists($payrollRun, 'canRecalculate')
            ? $payrollRun->canRecalculate()
            : in_array($status, ['processed', 'reviewed'], true);

        $canReview = method_exists($payrollRun, 'canReview')
            ? $payrollRun->canReview()
            : $status === 'processed';

        $canApprove = method_exists($payrollRun, 'canApprove')
            ? $payrollRun->canApprove()
            : $status === 'reviewed';

        $canPost = method_exists($payrollRun, 'canPost')
            ? $payrollRun->canPost()
            : $status === 'approved';

        $canCancel = method_exists($payrollRun, 'canCancel')
            ? $payrollRun->canCancel()
            : in_array($status, [
                'draft', 'processing', 'processed', 'reviewed', 'approved',
            ], true);

        $canReopen = method_exists($payrollRun, 'canReopen')
            ? $payrollRun->canReopen()
            : in_array($status, ['processed', 'reviewed', 'approved'], true);

        $period = $payrollRun->payrollPeriod;

        $statusDescriptions = [
            'draft' => 'Payroll has not been calculated yet. Calculate it when employee records are ready.',
            'processing' => 'Payroll calculations are in progress.',
            'processed' => 'Calculations are complete. Review the results before approval.',
            'reviewed' => 'The payroll has been reviewed and is awaiting approval.',
            'approved' => 'The payroll is approved and ready to be posted.',
            'posted' => 'The payroll is finalized. You can generate employee payslips.',
            'cancelled' => 'This payroll run has been cancelled.',
        ];

        $statusDescription = $statusDescriptions[$status]
            ?? 'Review the current payroll status before proceeding.';
    @endphp

    <style>
        .kp-run,
        .kp-run * {
            box-sizing: border-box;
        }

        .kp-run {
            --primary: #0d4154;
            --primary-dark: #092f3d;
            --primary-soft: #eaf3f6;
            --text: #17313b;
            --muted: #6b7f87;
            --border: #d9e5e9;
            --surface: #fff;
            --background: #f6f9fa;
            --success: #16794c;
            --success-soft: #eaf7f0;
            --warning: #946200;
            --warning-soft: #fff6e5;
            --danger: #b42318;
            --danger-soft: #fff0ee;
            --info: #155eef;
            --info-soft: #eef4ff;
            display: block;
            width: 100%;
            max-width: none;
            min-width: 0;
            margin: 0;
            padding: 14px 16px 28px;
            color: var(--text);
            font-size: 16px;
            line-height: 1.5;
        }

        .kp-run button,
        .kp-run input,
        .kp-run textarea {
            font: inherit;
        }

        .kp-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 18px;
        }

        .kp-breadcrumb {
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 13px;
        }

        .kp-breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .kp-title {
            margin: 0;
            font-size: 24px;
            line-height: 1.25;
            font-weight: 750;
        }

        .kp-subtitle {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .kp-card,
        .kp-stat,
        .kp-hero {
            min-width: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(13, 65, 84, .045);
        }

        .kp-hero {
            padding: 18px;
            margin-bottom: 16px;
        }

        .kp-hero-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        .kp-run-label,
        .kp-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 650;
        }

        .kp-run-number {
            margin: 0;
            color: var(--primary);
            font-size: 23px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .kp-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px 18px;
            margin-top: 8px;
            color: var(--muted);
            font-size: 13px;
        }

        .kp-meta strong {
            color: var(--text);
        }

        .kp-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            min-width: 0;
        }

        .kp-actions form,
        .kp-payslip-actions form {
            margin: 0;
        }

        .kp-btn {
            min-height: 37px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 7px;
            font-size: 13px;
            line-height: 1.3;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s ease;
        }

        .kp-btn-primary { color: #fff; background: var(--primary); }
        .kp-btn-primary:hover { color: #fff; background: var(--primary-dark); }
        .kp-btn-success { color: #fff; background: var(--success); }
        .kp-btn-warning { color: #fff; background: var(--warning); }
        .kp-btn-danger { color: #fff; background: var(--danger); }
        .kp-btn-info { color: #fff; background: var(--info); }
        .kp-btn-light { color: var(--text); background: #fff; border-color: var(--border); }
        .kp-btn-light:hover { background: var(--background); }
        .kp-btn-soft { color: var(--primary); background: var(--primary-soft); border-color: #c8dce2; }

        .kp-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 750;
            line-height: 1.3;
            white-space: nowrap;
        }

        .kp-status-neutral { color: #475467; background: #f2f4f7; }
        .kp-status-info { color: #155eef; background: var(--info-soft); }
        .kp-status-warning { color: #8a5700; background: var(--warning-soft); }
        .kp-status-success { color: #067647; background: var(--success-soft); }
        .kp-status-danger { color: var(--danger); background: var(--danger-soft); }

        .kp-payslip-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
            padding-top: 13px;
            border-top: 1px solid var(--border);
        }

        .kp-payslip-help {
            flex: 1 1 240px;
            color: var(--muted);
            font-size: 13px;
        }

        .kp-alert {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 14px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
        }

        .kp-alert-success { color: var(--success); background: var(--success-soft); border-color: #b9e2ca; }
        .kp-alert-danger { color: var(--danger); background: var(--danger-soft); border-color: #f1c2bd; }

        .kp-alert ul {
            margin: 5px 0 0;
            padding-left: 20px;
        }

        .kp-card { overflow: hidden; }

        .kp-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
        }

        .kp-card-title { margin: 0; font-size: 16px; font-weight: 750; }

        .kp-card-description {
            margin: 3px 0 0;
            color: var(--muted);
            font-size: 13px;
        }

        .kp-card-body { padding: 16px; }

        .kp-workflow { margin-bottom: 16px; }

        .kp-workflow-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }

        .kp-workflow-heading strong { font-size: 15px; }
        .kp-workflow-heading span { color: var(--muted); font-size: 13px; }

        .kp-steps {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
        }

        .kp-step {
            min-width: 0;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fbfcfd;
        }

        .kp-step.is-complete { background: var(--success-soft); border-color: #b9e2ca; }
        .kp-step.is-active { background: var(--primary-soft); border-color: #a9cad4; }

        .kp-step-number {
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 6px;
            border-radius: 50%;
            background: #e7ecef;
            color: var(--muted);
            font-size: 12px;
            font-weight: 750;
        }

        .kp-step.is-complete .kp-step-number { color: #fff; background: var(--success); }
        .kp-step.is-active .kp-step-number { color: #fff; background: var(--primary); }

        .kp-step-title { display: block; font-size: 13px; font-weight: 750; }
        .kp-step-description { display: block; margin-top: 2px; color: var(--muted); font-size: 11px; }

        .kp-stats {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 11px;
            margin-bottom: 16px;
        }

        .kp-stat { padding: 13px; }
        .kp-stat-label { color: var(--muted); font-size: 12px; font-weight: 650; }

        .kp-stat-value {
            margin-top: 5px;
            font-size: 18px;
            font-weight: 750;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .kp-stat-note { margin-top: 3px; color: var(--muted); font-size: 11px; }

        .kp-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(250px, 290px);
            align-items: start;
            gap: 16px;
            width: 100%;
            min-width: 0;
        }

        .kp-content,
        .kp-run-aside {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .kp-run-aside { width: 100%; }

        .kp-details {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px 22px;
        }

        .kp-detail-value { font-size: 14px; font-weight: 650; overflow-wrap: anywhere; }

        .kp-financial-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .kp-financial-box {
            min-width: 0;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f9fbfc;
        }

        .kp-financial-box.is-primary { background: var(--primary-soft); border-color: #c8dce2; }
        .kp-financial-box.is-success { background: var(--success-soft); border-color: #b9e2ca; }

        .kp-financial-label { color: var(--muted); font-size: 12px; font-weight: 650; }

        .kp-financial-value {
            margin-top: 4px;
            font-size: 16px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .kp-table-wrap { width: 100%; overflow-x: auto; }

        .kp-table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        .kp-table th {
            padding: 10px;
            color: var(--muted);
            background: #f6f9fa;
            border-bottom: 1px solid var(--border);
            font-size: 11px;
            text-align: left;
            white-space: nowrap;
        }

        .kp-table td {
            padding: 10px;
            border-bottom: 1px solid #edf1f3;
            font-size: 13px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .kp-table tbody tr:last-child td { border-bottom: 0; }
        .kp-table tbody tr:hover { background: #fbfcfd; }
        .kp-employee { min-width: 155px; }
        .kp-employee-name { font-weight: 700; white-space: normal; }

        .kp-employee-number {
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .kp-amount { text-align: right !important; font-variant-numeric: tabular-nums; }
        .kp-net { color: var(--success); font-weight: 750; }

        .kp-empty {
            padding: 30px 16px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
        }

        .kp-empty strong {
            display: block;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 15px;
        }

        .kp-breakdown { display: flex; flex-direction: column; gap: 11px; }

        .kp-breakdown-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
        }

        .kp-breakdown-label { color: var(--muted); }

        .kp-breakdown-value {
            text-align: right;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            overflow-wrap: anywhere;
        }

        .kp-divider { height: 1px; background: var(--border); }

        .kp-breakdown-total { color: var(--primary); font-size: 14px; font-weight: 750; }

        .kp-notice {
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #f9fbfc;
        }

        .kp-notice-title { margin-bottom: 4px; font-size: 14px; font-weight: 750; }
        .kp-notice-description { color: var(--muted); font-size: 13px; }
        .kp-notice-success { background: var(--success-soft); border-color: #b9e2ca; }
        .kp-notice-warning { background: var(--warning-soft); border-color: #efd6a4; }
        .kp-notice-danger { background: var(--danger-soft); border-color: #f1c2bd; }
        .kp-notice-info { background: var(--info-soft); border-color: #c6d6ff; }

        .kp-audit { display: flex; flex-direction: column; gap: 14px; }

        .kp-audit-item { position: relative; padding-left: 16px; }

        .kp-audit-item::before {
            position: absolute;
            top: 6px;
            left: 0;
            width: 7px;
            height: 7px;
            content: "";
            border-radius: 50%;
            background: var(--primary);
        }

        .kp-audit-label { font-size: 13px; font-weight: 700; }
        .kp-audit-date, .kp-audit-user { color: var(--muted); font-size: 12px; }
        .kp-notes { font-size: 14px; white-space: pre-line; overflow-wrap: anywhere; }

        .kp-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(9, 47, 61, .58);
        }

        .kp-modal-overlay.is-open { display: flex; }

        .kp-modal {
            width: min(500px, 100%);
            max-height: calc(100vh - 36px);
            overflow-y: auto;
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
        }

        .kp-modal-header,
        .kp-modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 18px;
            border-bottom: 1px solid var(--border);
        }

        .kp-modal-footer {
            justify-content: flex-end;
            border-top: 1px solid var(--border);
            border-bottom: 0;
        }

        .kp-modal-title { margin: 0; font-size: 18px; font-weight: 750; }
        .kp-modal-description { margin: 3px 0 0; color: var(--muted); font-size: 13px; }
        .kp-modal-body { padding: 18px; }

        .kp-field-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 700; }

        .kp-textarea {
            width: 100%;
            min-height: 110px;
            padding: 10px 12px;
            border: 1px solid #cbd8dd;
            border-radius: 7px;
            resize: vertical;
        }

        .kp-field-help { margin-top: 5px; color: var(--muted); font-size: 12px; }

        @media (max-width: 1450px) {
            .kp-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 1100px) {
            .kp-main-grid { grid-template-columns: minmax(0, 1fr); }
            .kp-run-aside {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                align-items: start;
            }
        }

        @media (max-width: 760px) {
            .kp-run { padding: 12px 9px 22px; }
            .kp-steps { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .kp-hero-top { flex-direction: column; }
            .kp-actions { justify-content: flex-start; width: 100%; }
            .kp-financial-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 540px) {
            .kp-stats,
            .kp-details,
            .kp-financial-grid,
            .kp-run-aside,
            .kp-steps {
                grid-template-columns: minmax(0, 1fr);
            }

            .kp-actions .kp-btn,
            .kp-actions form,
            .kp-actions form .kp-btn,
            .kp-payslip-actions .kp-btn,
            .kp-payslip-actions form {
                width: 100%;
            }

            .kp-actions form { flex: 1 1 100%; }
            .kp-payslip-actions { align-items: stretch; }

            .kp-card-body,
            .kp-card-header,
            .kp-hero,
            .kp-stat {
                padding: 12px;
            }
        }
    </style>

    <div class="kp-run">
        @if (session('success'))
            <div class="kp-alert kp-alert-success">
                <strong>Success</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="kp-alert kp-alert-danger">
                <strong>Error</strong>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="kp-alert kp-alert-danger">
                <div>
                    <strong>Please correct the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <header class="kp-header">
            <div>
                <div class="kp-breadcrumb">
                    <a href="{{ route('payroll-runs.index') }}">Payroll Runs</a>
                    / Run Details
                </div>

                <h1 class="kp-title">Payroll Run Details</h1>
                <p class="kp-subtitle">
                    Review payroll results, verify deductions and manage approval.
                </p>
            </div>

            <a href="{{ route('payroll-runs.index') }}" class="kp-btn kp-btn-light">
                ← Back to Payroll Runs
            </a>
        </header>

        <section class="kp-hero">
            <div class="kp-hero-top">
                <div>
                    <span class="kp-run-label">Payroll Run</span>
                    <h2 class="kp-run-number">
                        {{ $payrollRun->run_number ?? 'RUN-' . $payrollRun->id }}
                    </h2>

                    <div class="kp-meta">
                        <span><strong>Period:</strong> {{ $period->name ?? '—' }}</span>
                        <span><strong>Employees:</strong> {{ number_format($employeeCount) }}</span>
                        <span><strong>Payment date:</strong> {{ $formatDate($payrollRun->payment_date) }}</span>
                    </div>
                </div>

                <div class="kp-actions">
                    <span class="kp-status kp-status-{{ $statusClass }}">
                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                    </span>

                    @if ($period)
                        <a href="{{ route('payroll-periods.show', $period) }}" class="kp-btn kp-btn-light">
                            View Period
                        </a>
                    @endif

                    @if ($canProcess)
                        <form method="POST" action="{{ route('payroll-runs.process', $payrollRun) }}"
                              onsubmit="return confirm('Calculate payroll for this run?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-primary">Calculate Payroll</button>
                        </form>
                    @endif

                    @if ($canRecalculate)
                        <form method="POST" action="{{ route('payroll-runs.recalculate', $payrollRun) }}"
                              onsubmit="return confirm('Recalculate this payroll run?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-primary">Recalculate</button>
                        </form>
                    @endif

                    @if ($canReview)
                        <form method="POST" action="{{ route('payroll-runs.review', $payrollRun) }}"
                              onsubmit="return confirm('Mark this payroll run as reviewed?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-info">Mark Reviewed</button>
                        </form>
                    @endif

                    @if ($canApprove)
                        <form method="POST" action="{{ route('payroll-runs.approve', $payrollRun) }}"
                              onsubmit="return confirm('Approve this payroll run?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-success">Approve Payroll</button>
                        </form>
                    @endif

                    @if ($canPost)
                        <form method="POST" action="{{ route('payroll-runs.post', $payrollRun) }}"
                              onsubmit="return confirm('Post this payroll run? This finalizes the payroll results.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-success">Post Payroll</button>
                        </form>
                    @endif

                    @if ($canReopen)
                        <button type="button" class="kp-btn kp-btn-warning" onclick="openPayrollReopenModal()">
                            Reopen
                        </button>
                    @endif

                    @if ($canCancel)
                        <form method="POST" action="{{ route('payroll-runs.cancel', $payrollRun) }}"
                              onsubmit="return confirm('Cancel this payroll run? Employee items will be excluded.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="kp-btn kp-btn-danger">Cancel Run</button>
                        </form>
                    @endif

                    @if (! in_array($status, ['posted', 'cancelled'], true))
                        <a href="{{ route('payroll-runs.edit', $payrollRun) }}" class="kp-btn kp-btn-light">
                            Edit
                        </a>
                    @endif
                </div>
            </div>

            @if ($status === 'posted')
                <div class="kp-payslip-actions">
                    <span class="kp-payslip-help">
                        Payroll is posted. Generate payslips for employees.
                    </span>

                    <form method="POST" action="{{ route('payslips.generate.payroll-run', $payrollRun) }}"
                          onsubmit="return confirm('Generate payslips for this payroll run?');">
                        @csrf
                        <button type="submit" class="kp-btn kp-btn-primary">Generate Payslips</button>
                    </form>

                    <a href="{{ route('payslips.index', ['payroll_run_id' => $payrollRun->id]) }}"
                       class="kp-btn kp-btn-soft">
                        View Payslips
                    </a>
                </div>
            @endif
        </section>

        <section class="kp-card kp-workflow">
            <div class="kp-card-body">
                <div class="kp-workflow-heading">
                    <strong>Payroll Workflow</strong>
                    <span>{{ $statusLabels[$status] ?? ucfirst($status) }}</span>
                </div>

                <div class="kp-steps">
                    @foreach ($workflow as $index => $step)
                        @php
                            $stepNumber = $index + 1;
                            $stepClass = $currentStep > $stepNumber
                                ? 'is-complete'
                                : ($currentStep === $stepNumber ? 'is-active' : '');
                        @endphp

                        <div class="kp-step {{ $stepClass }}">
                            <span class="kp-step-number">{{ $stepNumber }}</span>
                            <span class="kp-step-title">{{ $step['label'] }}</span>
                            <span class="kp-step-description">{{ $step['description'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="kp-stats">
            <div class="kp-stat">
                <div class="kp-stat-label">Employees</div>
                <div class="kp-stat-value">{{ number_format($employeeCount) }}</div>
                <div class="kp-stat-note">{{ number_format($payableItems) }} payable items</div>
            </div>

            <div class="kp-stat">
                <div class="kp-stat-label">Gross Pay</div>
                <div class="kp-stat-value">{{ $money($grossPay) }}</div>
                <div class="kp-stat-note">Before deductions</div>
            </div>

            <div class="kp-stat">
                <div class="kp-stat-label">Deductions</div>
                <div class="kp-stat-value">{{ $money($totalDeductions) }}</div>
                <div class="kp-stat-note">Employee deductions</div>
            </div>

            <div class="kp-stat">
                <div class="kp-stat-label">Net Pay</div>
                <div class="kp-stat-value">{{ $money($netPay) }}</div>
                <div class="kp-stat-note">Employee take-home pay</div>
            </div>

            <div class="kp-stat">
                <div class="kp-stat-label">Employer Contributions</div>
                <div class="kp-stat-value">{{ $money($employerContributions) }}</div>
                <div class="kp-stat-note">Employer obligations</div>
            </div>

            <div class="kp-stat">
                <div class="kp-stat-label">Total Payroll Cost</div>
                <div class="kp-stat-value">{{ $money($totalPayrollCost) }}</div>
                <div class="kp-stat-note">Gross plus employer contributions</div>
            </div>
        </section>

        <div class="kp-main-grid">
            <main class="kp-content">
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h3 class="kp-card-title">Run Information</h3>
                            <p class="kp-card-description">Payroll period and payment details.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-details">
                            <div>
                                <span class="kp-label">Run Number</span>
                                <div class="kp-detail-value">{{ $payrollRun->run_number ?? 'RUN-' . $payrollRun->id }}</div>
                            </div>

                            <div>
                                <span class="kp-label">Status</span>
                                <div class="kp-detail-value">
                                    <span class="kp-status kp-status-{{ $statusClass }}">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                <span class="kp-label">Payroll Period</span>
                                <div class="kp-detail-value">{{ $period->name ?? '—' }}</div>
                            </div>

                            <div>
                                <span class="kp-label">Frequency</span>
                                <div class="kp-detail-value">
                                    {{ $period->frequency ?? $payrollRun->company?->payroll_frequency ?? 'Monthly' }}
                                </div>
                            </div>

                            <div>
                                <span class="kp-label">Start Date</span>
                                <div class="kp-detail-value">
                                    {{ $formatDate($payrollRun->start_date ?? $period?->start_date) }}
                                </div>
                            </div>

                            <div>
                                <span class="kp-label">End Date</span>
                                <div class="kp-detail-value">
                                    {{ $formatDate($payrollRun->end_date ?? $period?->end_date) }}
                                </div>
                            </div>

                            <div>
                                <span class="kp-label">Payment Date</span>
                                <div class="kp-detail-value">{{ $formatDate($payrollRun->payment_date) }}</div>
                            </div>

                            <div>
                                <span class="kp-label">Currency</span>
                                <div class="kp-detail-value">
                                    {{ $payrollRun->currency ?? $payrollRun->company?->currency ?? 'KES' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h3 class="kp-card-title">Financial Summary</h3>
                            <p class="kp-card-description">Consolidated values for this payroll run.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-financial-grid">
                            <div class="kp-financial-box">
                                <div class="kp-financial-label">Gross Pay</div>
                                <div class="kp-financial-value">{{ $money($grossPay) }}</div>
                            </div>

                            <div class="kp-financial-box">
                                <div class="kp-financial-label">Total Deductions</div>
                                <div class="kp-financial-value">{{ $money($totalDeductions) }}</div>
                            </div>

                            <div class="kp-financial-box is-success">
                                <div class="kp-financial-label">Net Pay</div>
                                <div class="kp-financial-value">{{ $money($netPay) }}</div>
                            </div>

                            <div class="kp-financial-box">
                                <div class="kp-financial-label">Employer Contributions</div>
                                <div class="kp-financial-value">{{ $money($employerContributions) }}</div>
                            </div>

                            <div class="kp-financial-box is-primary">
                                <div class="kp-financial-label">Total Payroll Cost</div>
                                <div class="kp-financial-value">{{ $money($totalPayrollCost) }}</div>
                            </div>

                            <div class="kp-financial-box">
                                <div class="kp-financial-label">Calculated Items</div>
                                <div class="kp-financial-value">{{ number_format($calculatedItems) }}</div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h3 class="kp-card-title">Employee Payroll Results</h3>
                            <p class="kp-card-description">
                                Review each employee's earnings, statutory deductions, individual adjustments and net pay.
                            </p>
                        </div>

                        <span class="kp-status kp-status-info">
                            {{ number_format($itemsCollection->count()) }} Items
                        </span>
                    </div>

                    @if ($itemsCollection->isNotEmpty())
                        <div class="kp-table-wrap">
                            <table class="kp-table">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th class="kp-amount">Basic Salary</th>
                                        <th class="kp-amount">Allowances</th>
                                        <th class="kp-amount">Gross Pay</th>
                                        <th class="kp-amount">PAYE</th>
                                        <th class="kp-amount">NSSF</th>
                                        <th class="kp-amount">SHIF</th>
                                        <th class="kp-amount">Housing Levy</th>

                                        {{-- Individual adjustment deduction columns --}}
                                        @foreach ($deductionColumns as $column)
                                            <th class="kp-amount">{{ $column['label'] }}</th>
                                        @endforeach

                                        <th class="kp-amount">Total Deductions</th>
                                        <th class="kp-amount">Net Pay</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($itemsCollection as $item)
                                        @php
                                            $employee = $item->employee ?? null;

                                            $employeeName = $item->employee_name
                                                ?? $employee?->full_name
                                                ?? trim(collect([
                                                    $employee?->first_name,
                                                    $employee?->middle_name,
                                                    $employee?->last_name,
                                                ])->filter()->implode(' '));

                                            $employeeName = $employeeName ?: '—';

                                            $employeeNumber = $item->employee_number
                                                ?? $employee?->employee_number
                                                ?? '—';

                                            $allowances =
                                                (float) ($item->housing_allowance ?? 0)
                                                + (float) ($item->transport_allowance ?? 0)
                                                + (float) ($item->other_allowances ?? 0)
                                                + (float) ($item->overtime_pay ?? 0)
                                                + (float) ($item->bonus ?? 0)
                                                + (float) ($item->commission ?? 0);

                                            /*
                                             * Build this employee's deduction amounts
                                             * using the same keys as the dynamic columns.
                                             */
                                            $employeeDeductionLines = collect(
                                                $getDeductionLines($item)
                                            );

                                            $employeeDeductionsByKey = $employeeDeductionLines
                                                ->groupBy('key')
                                                ->map(fn ($lines) => (float) $lines->sum('amount'));

                                            $itemStatus = $item->status ?? 'pending';

                                            $itemStatusClass = match ($itemStatus) {
                                                'calculated' => 'info',
                                                'reviewed' => 'warning',
                                                'approved', 'posted' => 'success',
                                                'excluded' => 'danger',
                                                default => 'neutral',
                                            };
                                        @endphp

                                        <tr>
                                            <td class="kp-employee">
                                                <div class="kp-employee-name">{{ $employeeName }}</div>
                                                <div class="kp-employee-number">{{ $employeeNumber }}</div>
                                            </td>

                                            <td class="kp-amount">{{ $money($item->basic_salary ?? 0) }}</td>
                                            <td class="kp-amount">{{ $money($allowances) }}</td>
                                            <td class="kp-amount">{{ $money($item->gross_pay ?? 0) }}</td>
                                            <td class="kp-amount">{{ $money($item->paye ?? $item->paye_deduction ?? 0) }}</td>
                                            <td class="kp-amount">{{ $money($item->nssf ?? $item->nssf_deduction ?? 0) }}</td>
                                            <td class="kp-amount">{{ $money($item->shif ?? $item->shif_deduction ?? 0) }}</td>
                                            <td class="kp-amount">{{ $money($item->housing_levy ?? $item->housing_levy_deduction ?? 0) }}</td>

                                            {{-- Show each adjustment separately for this employee --}}
                                            @foreach ($deductionColumns as $column)
                                                <td class="kp-amount">
                                                    {{ $money($employeeDeductionsByKey->get($column['key'], 0)) }}
                                                </td>
                                            @endforeach

                                            <td class="kp-amount">{{ $money($item->total_deductions ?? 0) }}</td>
                                            <td class="kp-amount kp-net">{{ $money($item->net_pay ?? 0) }}</td>

                                            <td>
                                                <span class="kp-status kp-status-{{ $itemStatusClass }}">
                                                    {{ ucfirst(str_replace('_', ' ', $itemStatus)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="kp-empty">
                            <strong>No payroll results yet</strong>
                            Calculate this payroll run to generate employee results.
                        </div>
                    @endif
                </section>

                @if ($payrollRun->notes)
                    <section class="kp-card">
                        <div class="kp-card-header">
                            <h3 class="kp-card-title">Notes</h3>
                        </div>
                        <div class="kp-card-body">
                            <div class="kp-notes">{{ $payrollRun->notes }}</div>
                        </div>
                    </section>
                @endif

                @if ($payrollRun->error_message)
                    <section class="kp-card">
                        <div class="kp-card-header">
                            <div>
                                <h3 class="kp-card-title">Processing Error</h3>
                                <p class="kp-card-description">Review the message before retrying payroll.</p>
                            </div>
                        </div>
                        <div class="kp-card-body">
                            <div class="kp-notes" style="color: var(--danger);">
                                {{ $payrollRun->error_message }}
                            </div>
                        </div>
                    </section>
                @endif
            </main>

            <aside class="kp-run-aside">
                <section class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h3 class="kp-card-title">Payroll Breakdown</h3>
                            <p class="kp-card-description">Employee and payment totals.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-breakdown">
                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Employee items</span>
                                <span class="kp-breakdown-value">{{ number_format($itemsCollection->count()) }}</span>
                            </div>

                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Payable</span>
                                <span class="kp-breakdown-value">{{ number_format($payableItems) }}</span>
                            </div>

                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Excluded</span>
                                <span class="kp-breakdown-value">{{ number_format($excludedItems) }}</span>
                            </div>

                            <div class="kp-divider"></div>

                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Gross pay</span>
                                <span class="kp-breakdown-value">{{ $money($grossPay) }}</span>
                            </div>

                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Deductions</span>
                                <span class="kp-breakdown-value">{{ $money($totalDeductions) }}</span>
                            </div>

                            <div class="kp-divider"></div>

                            <div class="kp-breakdown-row kp-breakdown-total">
                                <span>Net pay</span>
                                <span class="kp-breakdown-value">{{ $money($netPay) }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="kp-card">
                    <div class="kp-card-header">
                        <h3 class="kp-card-title">Employer Cost</h3>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-breakdown">
                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Gross pay</span>
                                <span class="kp-breakdown-value">{{ $money($grossPay) }}</span>
                            </div>

                            <div class="kp-breakdown-row">
                                <span class="kp-breakdown-label">Employer contributions</span>
                                <span class="kp-breakdown-value">{{ $money($employerContributions) }}</span>
                            </div>

                            <div class="kp-divider"></div>

                            <div class="kp-breakdown-row kp-breakdown-total">
                                <span>Total cost</span>
                                <span class="kp-breakdown-value">{{ $money($totalPayrollCost) }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="kp-card">
                    <div class="kp-card-header">
                        <h3 class="kp-card-title">Next Step</h3>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-notice kp-notice-{{ match ($status) {
                            'reviewed' => 'warning',
                            'approved', 'posted' => 'success',
                            'cancelled' => 'danger',
                            default => 'info',
                        } }}">
                            <div class="kp-notice-title">
                                {{ $statusLabels[$status] ?? ucfirst($status) }}
                            </div>
                            <div class="kp-notice-description">{{ $statusDescription }}</div>
                        </div>
                    </div>
                </section>

                <section class="kp-card">
                    <div class="kp-card-header">
                        <div>
                            <h3 class="kp-card-title">Activity</h3>
                            <p class="kp-card-description">Recorded workflow dates.</p>
                        </div>
                    </div>

                    <div class="kp-card-body">
                        <div class="kp-audit">
                            <div class="kp-audit-item">
                                <div class="kp-audit-label">Created</div>
                                <div class="kp-audit-date">{{ $formatDateTime($payrollRun->created_at) }}</div>

                                @if ($payrollRun->createdBy)
                                    <div class="kp-audit-user">{{ $payrollRun->createdBy->name }}</div>
                                @endif
                            </div>

                            @foreach ([
                                ['processed_at', 'Processed', 'processedBy'],
                                ['reviewed_at', 'Reviewed', 'reviewedBy'],
                                ['approved_at', 'Approved', 'approvedBy'],
                                ['posted_at', 'Posted', 'postedBy'],
                                ['cancelled_at', 'Cancelled', 'cancelledBy'],
                            ] as [$dateField, $label, $userRelation])
                                @if ($payrollRun->{$dateField})
                                    <div class="kp-audit-item">
                                        <div class="kp-audit-label">{{ $label }}</div>
                                        <div class="kp-audit-date">
                                            {{ $formatDateTime($payrollRun->{$dateField}) }}
                                        </div>

                                        @if ($payrollRun->{$userRelation})
                                            <div class="kp-audit-user">
                                                {{ $payrollRun->{$userRelation}->name }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    @if ($canReopen)
        <div id="kpReopenModal"
             class="kp-modal-overlay"
             onclick="handlePayrollReopenBackdrop(event)">

            <section class="kp-modal"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="kpReopenTitle">

                <div class="kp-modal-header">
                    <div>
                        <h3 id="kpReopenTitle" class="kp-modal-title">Reopen Payroll</h3>
                        <p class="kp-modal-description">
                            Explain why this payroll run needs to be reopened.
                        </p>
                    </div>

                    <button type="button"
                            class="kp-btn kp-btn-light"
                            onclick="closePayrollReopenModal()"
                            aria-label="Close dialog">
                        Close
                    </button>
                </div>

                <form method="POST" action="{{ route('payroll-runs.reopen', $payrollRun) }}">
                    @csrf
                    @method('PATCH')

                    <div class="kp-modal-body">
                        <label for="kpReopenReason" class="kp-field-label">
                            Reason for reopening
                        </label>

                        <textarea id="kpReopenReason"
                                  name="reason"
                                  class="kp-textarea"
                                  required
                                  maxlength="1000"
                                  placeholder="Enter the reason...">{{ old('reason') }}</textarea>

                        <p class="kp-field-help">
                            The reason will be added to the payroll notes.
                        </p>
                    </div>

                    <div class="kp-modal-footer">
                        <button type="button"
                                class="kp-btn kp-btn-light"
                                onclick="closePayrollReopenModal()">
                            Keep Payroll Closed
                        </button>

                        <button type="submit" class="kp-btn kp-btn-warning">
                            Reopen Payroll
                        </button>
                    </div>
                </form>
            </section>
        </div>
    @endif

    <script>
        function openPayrollReopenModal() {
            const modal = document.getElementById('kpReopenModal');

            if (!modal) return;

            modal.classList.add('is-open');

            window.setTimeout(() => {
                document.getElementById('kpReopenReason')?.focus();
            }, 50);
        }

        function closePayrollReopenModal() {
            document.getElementById('kpReopenModal')?.classList.remove('is-open');
        }

        function handlePayrollReopenBackdrop(event) {
            if (event.target === document.getElementById('kpReopenModal')) {
                closePayrollReopenModal();
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closePayrollReopenModal();
            }
        });

        @if ($errors->has('reason'))
            openPayrollReopenModal();
        @endif
    </script>
</x-app-layout>
