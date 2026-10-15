<?php

namespace App\Http\Controllers;

use App\Models\PayrollPeriod;
use App\Models\PayrollRun;
use App\Models\PayrollRunItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PayrollHistoryController extends Controller
{
    /**
     * Historical payroll statuses.
     *
     * These are the statuses that should appear in Payroll History.
     */
    private const HISTORICAL_STATUSES = [
        PayrollRun::STATUS_PROCESSED,
        PayrollRun::STATUS_REVIEWED,
        PayrollRun::STATUS_APPROVED,
        PayrollRun::STATUS_POSTED,
        PayrollRun::STATUS_CANCELLED,
    ];

    /**
     * Display historical payroll runs.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'payroll_period_id' => $request->input('payroll_period_id'),
            'status' => $request->input('status'),
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
        ];

        $query = PayrollRun::query()
            ->with([
                'payrollPeriod',
            ])
            ->whereIn('status', self::HISTORICAL_STATUSES);

        /*
         * Search.
         */
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function (Builder $query) use ($search) {
                $query
                    ->where('run_number', 'like', '%' . $search . '%')
                    ->orWhereHas('payrollPeriod', function (Builder $periodQuery) use ($search) {
                        $periodQuery
                            ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('code', 'like', '%' . $search . '%');
                    });
            });
        }

        /*
         * Payroll period.
         */
        if (
            $filters['payroll_period_id'] !== null &&
            $filters['payroll_period_id'] !== ''
        ) {
            $query->where(
                'payroll_period_id',
                (int) $filters['payroll_period_id']
            );
        }

        /*
         * Status.
         */
        if (
            $filters['status'] !== null &&
            $filters['status'] !== ''
        ) {
            if (in_array($filters['status'], self::HISTORICAL_STATUSES, true)) {
                $query->where('status', $filters['status']);
            }
        }

        /*
         * Created date range.
         */
        if (
            $filters['from_date'] !== null &&
            $filters['from_date'] !== ''
        ) {
            $query->whereDate('created_at', '>=', $filters['from_date']);
        }

        if (
            $filters['to_date'] !== null &&
            $filters['to_date'] !== ''
        ) {
            $query->whereDate('created_at', '<=', $filters['to_date']);
        }

        /*
         * Paginated historical payroll runs.
         *
         * The view expects this variable to be named $payrollRuns.
         */
        $payrollRuns = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
         * Payroll periods for the filter.
         */
        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        /*
         * Historical status options.
         */
        $statuses = self::HISTORICAL_STATUSES;

        /*
         * Summary statistics respect the active filters.
         *
         * Use a separate query so the paginated query is not modified.
         */
        $summaryQuery = PayrollRun::query()
            ->whereIn('status', self::HISTORICAL_STATUSES);

        $this->applyRunFilters($summaryQuery, $filters);

        $summary = [
            'total_runs' => (int) (clone $summaryQuery)->count(),

            'employee_count' => (int) (clone $summaryQuery)
                ->sum('employee_count'),

            'gross_pay' => (float) (clone $summaryQuery)
                ->sum('gross_pay'),

            'total_deductions' => (float) (clone $summaryQuery)
                ->sum('total_deductions'),

            'net_pay' => (float) (clone $summaryQuery)
                ->sum('net_pay'),

            'employer_contributions' => (float) (clone $summaryQuery)
                ->sum('employer_contributions'),

            'total_payroll_cost' => (float) (clone $summaryQuery)
                ->sum('total_payroll_cost'),

            /*
             * Status counts expected by the Payroll History summary cards.
             *
             * Each run is counted under its current status only.
             */
            'processed' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_PROCESSED)
                ->count(),

            'reviewed' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_REVIEWED)
                ->count(),

            'approved' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),

            'posted' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),

            'cancelled_runs' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_CANCELLED)
                ->count(),

            /*
             * Preserve the existing summary keys for compatibility.
             */
            'posted_runs' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_POSTED)
                ->count(),

            'approved_runs' => (int) (clone $summaryQuery)
                ->where('status', PayrollRun::STATUS_APPROVED)
                ->count(),
        ];

        /*
         * Keep both names available.
         *
         * $statuses is used for payroll run statuses.
         * $itemStatuses maintains compatibility with the existing
         * Payroll History Blade conventions.
         */
        $itemStatuses = self::historicalItemStatuses();

        return view('payroll-history.index', [
            'payrollRuns' => $payrollRuns,
            'payrollPeriods' => $payrollPeriods,
            'statuses' => $statuses,
            'itemStatuses' => $itemStatuses,
            'filters' => $filters,
            'summary' => $summary,
        ]);
    }

    /**
     * Display one historical payroll run.
     */
    public function show(PayrollRun $payrollRun): View
    {
        abort_unless(
            in_array($payrollRun->status, self::HISTORICAL_STATUSES, true),
            404
        );

        $payrollRun->load([
            'payrollPeriod',
            'createdBy',
            'reviewedBy',
            'approvedBy',
            'postedBy',
            'cancelledBy',
        ]);

        $payrollRunItems = PayrollRunItem::query()
            ->where('payroll_run_id', $payrollRun->id)
            ->orderBy('employee_name')
            ->orderBy('employee_number')
            ->paginate(25)
            ->withQueryString();

        $itemStats = [
            'total' => PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->count(),

            'payable' => PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', true)
                ->count(),

            'excluded' => PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->where('is_payable', false)
                ->count(),

            'gross_pay' => (float) PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->sum('gross_pay'),

            'total_deductions' => (float) PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->sum('total_deductions'),

            'net_pay' => (float) PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->sum('net_pay'),

            'employer_contributions' => (float) PayrollRunItem::query()
                ->where('payroll_run_id', $payrollRun->id)
                ->sum('total_employer_contributions'),
        ];

        return view('payroll-history.show', [
            'payrollRun' => $payrollRun,
            'payrollRunItems' => $payrollRunItems,
            'itemStats' => $itemStats,
        ]);
    }

    /**
     * Display employee payroll history for all employees.
     */
    public function employeeHistory(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'payroll_period_id' => $request->input('payroll_period_id'),
            'status' => $request->input('status'),
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
        ];

        $query = PayrollRunItem::query()
            ->with([
                'payrollRun.payrollPeriod',
            ])
            ->whereHas('payrollRun', function (Builder $runQuery) {
                $runQuery->whereIn(
                    'status',
                    self::HISTORICAL_STATUSES
                );
            });

        /*
         * Employee, run, or period search.
         */
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function (Builder $itemQuery) use ($search) {
                $itemQuery
                    ->where('employee_name', 'like', '%' . $search . '%')
                    ->orWhere('employee_number', 'like', '%' . $search . '%')
                    ->orWhereHas('payrollRun', function (Builder $runQuery) use ($search) {
                        $runQuery
                            ->where('run_number', 'like', '%' . $search . '%')
                            ->orWhereHas('payrollPeriod', function (Builder $periodQuery) use ($search) {
                                $periodQuery
                                    ->where('name', 'like', '%' . $search . '%')
                                    ->orWhere('code', 'like', '%' . $search . '%');
                            });
                    });
            });
        }

        /*
         * Payroll period.
         */
        if (
            $filters['payroll_period_id'] !== null &&
            $filters['payroll_period_id'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->where(
                    'payroll_period_id',
                    (int) $filters['payroll_period_id']
                );
            });
        }

        /*
         * Payroll item status.
         */
        if (
            $filters['status'] !== null &&
            $filters['status'] !== ''
        ) {
            $query->where('status', $filters['status']);
        }

        /*
         * Date range.
         */
        if (
            $filters['from_date'] !== null &&
            $filters['from_date'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->whereDate(
                    'created_at',
                    '>=',
                    $filters['from_date']
                );
            });
        }

        if (
            $filters['to_date'] !== null &&
            $filters['to_date'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->whereDate(
                    'created_at',
                    '<=',
                    $filters['to_date']
                );
            });
        }

        $employeeHistory = $query
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        $itemStatuses = PayrollRunItem::statusOptions();

        return view('payroll-history.employee-history', [
            'employeeHistory' => $employeeHistory,
            'payrollPeriods' => $payrollPeriods,
            'itemStatuses' => $itemStatuses,
            'filters' => $filters,
        ]);
    }

    /**
     * Display payroll history for one employee.
     */
    public function employee(
        Request $request,
        string $employeeNumber
    ): View {
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'payroll_period_id' => $request->input('payroll_period_id'),
            'status' => $request->input('status'),
            'from_date' => $request->input('from_date'),
            'to_date' => $request->input('to_date'),
        ];

        $query = PayrollRunItem::query()
            ->with([
                'payrollRun.payrollPeriod',
                'payrollRun.createdBy',
                'payrollRun.reviewedBy',
                'payrollRun.approvedBy',
                'payrollRun.postedBy',
                'payrollRun.cancelledBy',
            ])
            ->where('employee_number', $employeeNumber)
            ->whereHas('payrollRun', function (Builder $runQuery) {
                $runQuery->whereIn(
                    'status',
                    self::HISTORICAL_STATUSES
                );
            });

        /*
         * Additional search.
         */
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function (Builder $itemQuery) use ($search) {
                $itemQuery
                    ->where('employee_name', 'like', '%' . $search . '%')
                    ->orWhere('employee_number', 'like', '%' . $search . '%')
                    ->orWhereHas('payrollRun', function (Builder $runQuery) use ($search) {
                        $runQuery
                            ->where('run_number', 'like', '%' . $search . '%')
                            ->orWhereHas('payrollPeriod', function (Builder $periodQuery) use ($search) {
                                $periodQuery
                                    ->where('name', 'like', '%' . $search . '%')
                                    ->orWhere('code', 'like', '%' . $search . '%');
                            });
                    });
            });
        }

        /*
         * Payroll period.
         */
        if (
            $filters['payroll_period_id'] !== null &&
            $filters['payroll_period_id'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->where(
                    'payroll_period_id',
                    (int) $filters['payroll_period_id']
                );
            });
        }

        /*
         * Payroll item status.
         */
        if (
            $filters['status'] !== null &&
            $filters['status'] !== ''
        ) {
            $query->where('status', $filters['status']);
        }

        /*
         * Date range.
         */
        if (
            $filters['from_date'] !== null &&
            $filters['from_date'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->whereDate(
                    'created_at',
                    '>=',
                    $filters['from_date']
                );
            });
        }

        if (
            $filters['to_date'] !== null &&
            $filters['to_date'] !== ''
        ) {
            $query->whereHas('payrollRun', function (Builder $runQuery) use ($filters) {
                $runQuery->whereDate(
                    'created_at',
                    '<=',
                    $filters['to_date']
                );
            });
        }

        $employeeHistory = $query
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $firstItem = $employeeHistory->first();

        $employee = $firstItem;

        $payrollPeriods = PayrollPeriod::query()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        $itemStatuses = PayrollRunItem::statusOptions();

        return view('payroll-history.employee', [
            'employeeHistory' => $employeeHistory,
            'employee' => $employee,
            'employeeNumber' => $employeeNumber,
            'payrollPeriods' => $payrollPeriods,
            'itemStatuses' => $itemStatuses,
            'filters' => $filters,
        ]);
    }

    /**
     * Apply common filters to a PayrollRun query.
     */
    private function applyRunFilters(
        Builder $query,
        array $filters
    ): Builder {
        if ($filters['search'] !== '') {
            $search = $filters['search'];

            $query->where(function (Builder $query) use ($search) {
                $query
                    ->where('run_number', 'like', '%' . $search . '%')
                    ->orWhereHas('payrollPeriod', function (Builder $periodQuery) use ($search) {
                        $periodQuery
                            ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('code', 'like', '%' . $search . '%');
                    });
            });
        }

        if (
            $filters['payroll_period_id'] !== null &&
            $filters['payroll_period_id'] !== ''
        ) {
            $query->where(
                'payroll_period_id',
                (int) $filters['payroll_period_id']
            );
        }

        if (
            $filters['status'] !== null &&
            $filters['status'] !== '' &&
            in_array($filters['status'], self::HISTORICAL_STATUSES, true)
        ) {
            $query->where('status', $filters['status']);
        }

        if (
            $filters['from_date'] !== null &&
            $filters['from_date'] !== ''
        ) {
            $query->whereDate(
                'created_at',
                '>=',
                $filters['from_date']
            );
        }

        if (
            $filters['to_date'] !== null &&
            $filters['to_date'] !== ''
        ) {
            $query->whereDate(
                'created_at',
                '<=',
                $filters['to_date']
            );
        }

        return $query;
    }

    /**
     * Historical PayrollRunItem statuses.
     */
    private static function historicalItemStatuses(): array
    {
        return [
            PayrollRunItem::STATUS_CALCULATED,
            PayrollRunItem::STATUS_REVIEWED,
            PayrollRunItem::STATUS_APPROVED,
            PayrollRunItem::STATUS_POSTED,
            PayrollRunItem::STATUS_EXCLUDED,
        ];
    }
}
