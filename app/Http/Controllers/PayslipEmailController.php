<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Payslip;
use App\Models\PayslipEmailDelivery;
use App\Services\PayslipEmailDispatchService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PayslipEmailController extends Controller
{
    /**
     * Display eligible payslips and the email delivery history
     * belonging to the authenticated administrator's company.
     */
    public function index(): View
    {
        $user = Auth::user();

        abort_unless($user && $user->isAdministrator(), 403);

        $companyId = $this->resolveCompanyId();

        $eligiblePayslips = Payslip::query()
            ->where('status', Payslip::STATUS_ISSUED)
            ->whereHas('payrollRun.createdBy', function (Builder $query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->whereDoesntHave('emailDeliveries', function (Builder $query) {
                $query->whereIn('status', [
                    PayslipEmailDelivery::STATUS_SENT,
                    PayslipEmailDelivery::STATUS_QUEUED,
                    PayslipEmailDelivery::STATUS_SENDING,
                ]);
            })
            ->with([
                'employee',
                'payrollPeriod',
                'payrollRun',
            ])
            ->orderByDesc('id')
            ->limit(5000)
            ->get();

        $deliveries = PayslipEmailDelivery::query()
            ->with([
                'payslip.employee',
                'payslip.payrollPeriod',
                'payslip.payrollRun',
                'requestedBy',
            ])
            ->whereHas('payslip.payrollRun.createdBy', function (Builder $query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->latest('id')
            ->paginate(25);

        $statistics = PayslipEmailDelivery::query()
            ->whereHas('payslip.payrollRun.createdBy', function (Builder $query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('payslip-emails.index', [
            'eligiblePayslips' => $eligiblePayslips,
            'eligibleCount' => $eligiblePayslips->count(),
            'deliveries' => $deliveries,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Display one delivery after verifying company ownership.
     */
    public function show(int $delivery): View
    {
        $user = Auth::user();

        abort_unless($user && $user->isAdministrator(), 403);

        $companyId = $this->resolveCompanyId();

        $emailDelivery = PayslipEmailDelivery::query()
            ->with([
                'payslip.employee',
                'payslip.payrollPeriod',
                'payslip.payrollRun',
                'requestedBy',
            ])
            ->whereKey($delivery)
            ->whereHas('payslip.payrollRun.createdBy', function (Builder $query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->firstOrFail();

        return view('payslip-emails.show', [
            'delivery' => $emailDelivery,
        ]);
    }

    /**
     * Queue selected issued payslips for email delivery.
     */
    public function store(
        Request $request,
        PayslipEmailDispatchService $dispatchService
    ): RedirectResponse {
        $user = Auth::user();

        abort_unless($user && $user->isAdministrator(), 403);

        $validated = $request->validate([
            'payslip_ids' => [
                'required',
                'array',
                'min:1',
                'max:5000',
            ],
            'payslip_ids.*' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],
        ]);

        $companyId = $this->resolveCompanyId();

        $result = $dispatchService->queue(
            $validated['payslip_ids'],
            $companyId,
            (int) $user->id
        );

        return redirect()
            ->route('payslips.payslip-emails.index')
            ->with('success', sprintf(
                'Batch %s created. Queued: %d; missing or invalid email: %d; already sent or queued: %d; ineligible or not found: %d.',
                $result['batch_id'],
                $result['queued'],
                $result['skipped'],
                $result['already_sent_or_queued'],
                $result['not_found_or_not_eligible']
            ));
    }

    /**
     * Resolve and validate the company assigned to the current user.
     */
    private function resolveCompanyId(): int
    {
        $user = Auth::user();

        abort_unless($user, 403);

        $companyId = (int) ($user->company_id ?? 0);

        abort_if(
            $companyId < 1,
            403,
            'Your user account is not assigned to a company.'
        );

        abort_unless(
            Company::query()->whereKey($companyId)->exists(),
            404,
            'The configured company could not be found.'
        );

        return $companyId;
    }
}