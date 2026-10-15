<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Mail\Message;
use Throwable;

class TestGmail extends Command
{
    protected $signature = 'mail:test {email : Recipient email address}';

    protected $description = 'Test Gmail SMTP delivery';

    public function handle(): int
    {
        $recipient = $this->argument('email');

        try {
            Mail::raw(
                'This is a test email from Dieterai Payroll. '
                . 'If you received this message, Gmail SMTP is working.',
                function (Message $message) use ($recipient) {
                    $message
                        ->to($recipient)
                        ->subject('Dieterai Payroll - Email Test');
                }
            );

            $this->info(
                'Email sent to the mail transport successfully. '
                . 'Check the recipient inbox and spam folder.'
            );

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);

            $this->error('Email sending failed: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
