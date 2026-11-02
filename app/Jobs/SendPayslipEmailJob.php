<?php

namespace App\Jobs;

use App\Models\Payslip;
use App\Models\PayslipEmailDelivery;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class SendPayslipEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $timeout = 60;

    public array $backoff = [30, 120, 300];

    public function __construct(
        public readonly int $deliveryId
    ) {
        $this->onQueue('emails');
    }

    public function handle(): void
    {
        $delivery = PayslipEmailDelivery::with([
            'payslip.employee',
            'payslip.payrollRun',
            'payslip.payrollRun.createdBy',
            'payslip.payrollPeriod',
            'payslip.payrollRunItem',
        ])->find($this->deliveryId);

        if (
            !$delivery
            || in_array($delivery->status, [
                PayslipEmailDelivery::STATUS_SENT,
                PayslipEmailDelivery::STATUS_SKIPPED,
            ], true)
        ) {
            return;
        }

        $delivery->update([
            'status' => PayslipEmailDelivery::STATUS_SENDING,
            'attempts' => (int) $delivery->attempts + 1,
            'started_at' => now(),
            'last_error' => null,
        ]);

        try {
            $payslip = $delivery->payslip;

            if (!$payslip) {
                $this->skip(
                    $delivery,
                    'The associated payslip no longer exists.'
                );

                return;
            }

            if ($payslip->status !== Payslip::STATUS_ISSUED) {
                $this->skip(
                    $delivery,
                    'Only issued payslips can be emailed.'
                );

                return;
            }

            if (!filter_var(
                $delivery->recipient_email,
                FILTER_VALIDATE_EMAIL
            )) {
                $this->skip(
                    $delivery,
                    'The recipient email address is invalid.'
                );

                return;
            }

            /*
             * Resolve the company through the payroll run creator.
             */
            $payrollRun = $payslip->payrollRun;
            $creator = $payrollRun?->createdBy;
            $companyId = (int) ($creator?->company_id ?? 0);

            if ($companyId < 1) {
                $this->skip(
                    $delivery,
                    'The company could not be identified through the payroll run creator.'
                );

                return;
            }

            $emailEnabled = Setting::getValue(
                $companyId,
                'payslip_email_enabled',
                false
            );

            if (!filter_var(
                $emailEnabled,
                FILTER_VALIDATE_BOOLEAN
            )) {
                $this->skip(
                    $delivery,
                    'Payslip email sending is disabled in company settings.'
                );

                return;
            }

            $mailer = (string) config('mail.default');

            if (in_array($mailer, ['log', 'array'], true)) {
                $this->skip(
                    $delivery,
                    'Email was not sent because the configured mailer is for development. Configure SMTP first.'
                );

                return;
            }

            $payslip->loadMissing([
                'employee',
                'payrollRun',
                'payrollRun.createdBy',
                'payrollRun.payrollPeriod',
                'payrollPeriod',
                'payrollRunItem',
                'issuedBy',
            ]);

            /*
             * Reset the cached PDF renderer. Queue workers are long-running
             * processes, so do not reuse a previous rendering instance.
             */
            app()->forgetInstance('dompdf.wrapper');
            app()->forgetInstance('dompdf');

            /*
             * Generate the PDF using the configuration that passed the
             * standalone test. Do not set defaultMediaType to "print":
             * that option triggered the Dompdf add_line() exception.
             */
            $pdf = app('dompdf.wrapper');

            $pdf->loadView('payslips.print', [
                'payslip' => $payslip,
            ]);

            $pdf->setPaper('a4', 'portrait');

            $pdf->setOption('isRemoteEnabled', false);

            $pdfContents = $pdf->output();

            if (
                !is_string($pdfContents)
                || $pdfContents === ''
            ) {
                throw new RuntimeException(
                    'The payslip PDF could not be generated.'
                );
            }

            $employeeName = method_exists(
                $payslip,
                'displayEmployeeName'
            )
                ? $payslip->displayEmployeeName()
                : trim(implode(' ', array_filter([
                    $payslip->employee?->first_name,
                    $payslip->employee?->middle_name,
                    $payslip->employee?->last_name,
                ])));

            if ($employeeName === '') {
                $employeeName = 'Employee';
            }

            $payslipNumber = method_exists(
                $payslip,
                'displayPayslipNumber'
            )
                ? $payslip->displayPayslipNumber()
                : 'Payslip-' . $payslip->id;

            $filename = Str::slug(
                (string) $payslipNumber
            ) . '.pdf';

            Mail::raw(
                "Hello {$employeeName},\n\n"
                . "Please find your payslip attached as a PDF.\n\n"
                . "For your privacy, keep this document secure.\n\n"
                . "Regards,\n"
                . config('app.name', 'Dieterai Payroll'),
                function ($message) use (
                    $delivery,
                    $filename,
                    $pdfContents,
                    $payslipNumber
                ) {
                    $message
                        ->to($delivery->recipient_email)
                        ->subject(
                            'Your Payslip - ' . $payslipNumber
                        )
                        ->attachData(
                            $pdfContents,
                            $filename,
                            ['mime' => 'application/pdf']
                        );
                }
            );

            $delivery->update([
                'status' => PayslipEmailDelivery::STATUS_SENT,
                'sent_at' => now(),
                'failed_at' => null,
                'last_error' => null,
            ]);
        } catch (Throwable $exception) {
            $delivery->update([
                'status' => PayslipEmailDelivery::STATUS_FAILED,
                'failed_at' => now(),
                'last_error' => Str::limit(
                    $exception::class . ': '
                    . $exception->getMessage(),
                    2000
                ),
            ]);

            throw $exception;
        }
    }

    private function skip(
        PayslipEmailDelivery $delivery,
        string $reason
    ): void {
        $delivery->update([
            'status' => PayslipEmailDelivery::STATUS_SKIPPED,
            'failed_at' => null,
            'last_error' => $reason,
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $delivery = PayslipEmailDelivery::find(
            $this->deliveryId
        );

        if (
            !$delivery
            || $delivery->status === PayslipEmailDelivery::STATUS_SENT
        ) {
            return;
        }

        $delivery->update([
            'status' => PayslipEmailDelivery::STATUS_FAILED,
            'failed_at' => now(),
            'last_error' => $exception
                ? Str::limit(
                    $exception::class . ': '
                    . $exception->getMessage(),
                    2000
                )
                : 'The queued email job failed.',
        ]);
    }
}