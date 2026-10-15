<?php

namespace App\Services;

use App\Jobs\SendPayslipEmailJob;
use App\Models\Payslip;
use App\Models\PayslipEmailDelivery;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PayslipEmailDispatchService
{
    /**
     * Queue issued payslips for email delivery.
     *
     * Company ownership is verified through the user who created
     * the payroll run because employees do not have a company_id column.
     *
     * Successfully sent and actively queued payslips are not duplicated.
     * Failed deliveries may be retried in a new batch.
     *
     * @return array{
     *     batch_id: string,
     *     selected: int,
     *     queued: int,
     *     skipped: int,
     *     already_sent_or_queued: int,
     *     not_found_or_not_eligible: int
     * }
     */
    public function queue(
        array $payslipIds,
        int $companyId,
        ?int $requestedBy
    ): array {
        /*
        |--------------------------------------------------------------------------
        | Validate and Normalize Selected Payslip IDs
        |--------------------------------------------------------------------------
        */
        $payslipIds = array_values(array_unique(array_filter(
            array_map(
                static fn ($id): int => is_numeric($id) ? (int) $id : 0,
                $payslipIds
            ),
            static fn (int $id): bool => $id > 0
        )));

        if ($companyId < 1) {
            throw ValidationException::withMessages([
                'payslips' => 'A valid company is required.',
            ]);
        }

        if ($requestedBy !== null && $requestedBy < 1) {
            $requestedBy = null;
        }

        if (empty($payslipIds)) {
            throw ValidationException::withMessages([
                'payslips' => 'Select at least one valid payslip.',
            ]);
        }

        if (count($payslipIds) > 5000) {
            throw ValidationException::withMessages([
                'payslips' => 'You can queue a maximum of 5,000 payslips per batch.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Verify Company Payslip Email Setting
        |--------------------------------------------------------------------------
        */
        $emailEnabled = Setting::getValue(
            $companyId,
            'payslip_email_enabled',
            false
        );

        if (! filter_var($emailEnabled, FILTER_VALIDATE_BOOLEAN)) {
            throw ValidationException::withMessages([
                'payslips' => 'Enable payslip email sending in company settings first.',
            ]);
        }

        $batchId = (string) Str::uuid();
        $deliveryIds = [];

        $counts = [
            'selected' => count($payslipIds),
            'queued' => 0,
            'skipped' => 0,
            'already_sent_or_queued' => 0,
            'not_found_or_not_eligible' => 0,
        ];

        /*
        |--------------------------------------------------------------------------
        | Resolve Users Belonging to This Company
        |--------------------------------------------------------------------------
        |
        | Do not query employees.company_id. That column does not exist
        | in this application. Payroll ownership is established through
        | payroll_runs.created_by -> users.company_id.
        |
        */
        $companyUserIds = User::query()
            ->select('id')
            ->where('company_id', $companyId);

        /*
        |--------------------------------------------------------------------------
        | Create Delivery Records in Chunks
        |--------------------------------------------------------------------------
        */
        foreach (array_chunk($payslipIds, 200) as $chunk) {
            $chunkResult = DB::transaction(function () use (
                $chunk,
                $companyId,
                $companyUserIds,
                $requestedBy,
                $batchId
            ): array {
                $deliveryIds = [];

                $chunkCounts = [
                    'queued' => 0,
                    'skipped' => 0,
                    'already_sent_or_queued' => 0,
                    'not_found_or_not_eligible' => 0,
                ];

                /*
                 * Restrict all selected payslips to issued records
                 * belonging to the current company.
                 */
                $payslips = Payslip::query()
                    ->whereIn('id', $chunk)
                    ->where('status', Payslip::STATUS_ISSUED)
                    ->whereHas(
                        'payrollRun',
                        function (Builder $query) use ($companyUserIds): void {
                            $query->whereIn(
                                'created_by',
                                (clone $companyUserIds)
                            );
                        }
                    )
                    ->with([
                        'employee',
                        'payrollRun',
                    ])
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $foundIds = $payslips
                    ->pluck('id')
                    ->map(static fn ($id): int => (int) $id)
                    ->all();

                $chunkCounts['not_found_or_not_eligible'] += count(
                    array_diff($chunk, $foundIds)
                );

                foreach ($payslips as $payslip) {
                    /*
                    |--------------------------------------------------------------------------
                    | Prevent Duplicate Successful or Active Deliveries
                    |--------------------------------------------------------------------------
                    */
                    $existingDelivery = PayslipEmailDelivery::query()
                        ->where('payslip_id', $payslip->id)
                        ->whereIn('status', [
                            PayslipEmailDelivery::STATUS_SENT,
                            PayslipEmailDelivery::STATUS_QUEUED,
                            PayslipEmailDelivery::STATUS_SENDING,
                        ])
                        ->exists();

                    if ($existingDelivery) {
                        $chunkCounts['already_sent_or_queued']++;

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Validate the Employee's Email Address
                    |--------------------------------------------------------------------------
                    */
                    $email = trim(
                        (string) $payslip->employee?->email
                    );

                    if (
                        $email === ''
                        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
                    ) {
                        $chunkCounts['skipped']++;

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Create the Delivery Record
                    |--------------------------------------------------------------------------
                    */
                    $delivery = PayslipEmailDelivery::query()->create([
                        'payslip_id' => $payslip->id,
                        'requested_by' => $requestedBy,
                        'batch_id' => $batchId,
                        'recipient_email' => $email,
                        'status' => PayslipEmailDelivery::STATUS_QUEUED,
                        'attempts' => 0,
                        'queued_at' => now(),
                    ]);

                    $deliveryIds[] = (int) $delivery->id;

                    $chunkCounts['queued']++;
                }

                return [
                    'ids' => $deliveryIds,
                    'counts' => $chunkCounts,
                ];
            }, 3);

            $deliveryIds = array_merge(
                $deliveryIds,
                $chunkResult['ids']
            );

            foreach ($chunkResult['counts'] as $key => $value) {
                $counts[$key] += $value;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Dispatch Email Jobs After Database Transactions Commit
        |--------------------------------------------------------------------------
        |
        | Laravel's queue connection determines whether dispatching is
        | asynchronous. With the database queue, a worker must be running
        | to process queued jobs.
        |
        */
        foreach ($deliveryIds as $deliveryId) {
            try {
                SendPayslipEmailJob::dispatch($deliveryId);
            } catch (Throwable $exception) {
                $updated = PayslipEmailDelivery::query()
                    ->whereKey($deliveryId)
                    ->where(
                        'status',
                        PayslipEmailDelivery::STATUS_QUEUED
                    )
                    ->update([
                        'status' => PayslipEmailDelivery::STATUS_FAILED,
                        'failed_at' => now(),
                        'last_error' => Str::limit(
                            $exception::class . ': '
                                . $exception->getMessage(),
                            2000
                        ),
                        'updated_at' => now(),
                    ]);

                if ($updated > 0) {
                    $counts['queued']--;
                }
            }
        }

        return [
            'batch_id' => $batchId,
            ...$counts,
        ];
    }
}