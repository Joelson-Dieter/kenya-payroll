<?php

namespace App\Http\Controllers;

use App\Models\MpesaSalaryPayment;
use App\Models\PayrollRun;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class MpesaPaymentsReportController extends Controller
{
    /**
     * Build the report query using the selected filters.
     */
    private function reportQuery(Request $request): Builder
    {
        $query = MpesaSalaryPayment::query();

        if ($request->filled('payroll_run_id')) {
            $query->where(
                'payroll_run_id',
                $request->integer('payroll_run_id')
            );
        }

        if ($request->filled('status')) {
            $allowedStatuses = [
                'pending',
                'processing',
                'successful',
                'failed',
                'reversed',
            ];

            if (in_array($request->input('status'), $allowedStatuses, true)) {
                $query->where('status', $request->input('status'));
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('employee_name', 'like', "%{$search}%")
                    ->orWhere('employee_number', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhere('transaction_reference', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Display the M-Pesa payments report.
     */
    public function index(Request $request): View
    {
        $query = $this->reportQuery($request);

        $payments = (clone $query)
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();

        $summaryQuery = $this->reportQuery($request);

        $summary = [
            'count' => (clone $summaryQuery)->count(),
            'net_pay' => (clone $summaryQuery)->sum('net_pay'),
            'transfer_amount' => (clone $summaryQuery)->sum('transfer_amount'),
            'fees' => (clone $summaryQuery)->sum('fee_amount'),

            'successful_count' => (clone $summaryQuery)
                ->where('status', 'successful')
                ->count(),

            'successful_amount' => (clone $summaryQuery)
                ->where('status', 'successful')
                ->sum('transfer_amount'),

            'pending_count' => (clone $summaryQuery)
                ->whereIn('status', ['pending', 'processing'])
                ->count(),

            'pending_amount' => (clone $summaryQuery)
                ->whereIn('status', ['pending', 'processing'])
                ->sum('transfer_amount'),

            'failed_count' => (clone $summaryQuery)
                ->where('status', 'failed')
                ->count(),

            'failed_amount' => (clone $summaryQuery)
                ->where('status', 'failed')
                ->sum('transfer_amount'),

            'reversed_count' => (clone $summaryQuery)
                ->where('status', 'reversed')
                ->count(),

            'reversed_amount' => (clone $summaryQuery)
                ->where('status', 'reversed')
                ->sum('transfer_amount'),
        ];

        $payrollRuns = PayrollRun::query()
            ->orderByDesc('id')
            ->get();

        return view('reports.mpesa-payments.index', compact(
            'payments',
            'summary',
            'payrollRuns'
        ));
    }

    /**
     * Display a print-friendly version of the report.
     */
    public function print(Request $request): View
    {
        $payments = $this->reportQuery($request)
            ->orderByDesc('created_at')
            ->get();

        $summary = [
            'count' => $payments->count(),
            'net_pay' => $payments->sum('net_pay'),
            'transfer_amount' => $payments->sum('transfer_amount'),
            'fees' => $payments->sum('fee_amount'),
            'successful_count' => $payments->where('status', 'successful')->count(),
            'successful_amount' => $payments
                ->where('status', 'successful')
                ->sum('transfer_amount'),
            'pending_count' => $payments
                ->whereIn('status', ['pending', 'processing'])
                ->count(),
            'pending_amount' => $payments
                ->whereIn('status', ['pending', 'processing'])
                ->sum('transfer_amount'),
            'failed_count' => $payments->where('status', 'failed')->count(),
            'failed_amount' => $payments
                ->where('status', 'failed')
                ->sum('transfer_amount'),
            'reversed_count' => $payments->where('status', 'reversed')->count(),
            'reversed_amount' => $payments
                ->where('status', 'reversed')
                ->sum('transfer_amount'),
        ];

        return view('reports.mpesa-payments.print', compact(
            'payments',
            'summary'
        ));
    }
}