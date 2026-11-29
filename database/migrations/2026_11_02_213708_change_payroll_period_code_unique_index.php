<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = collect(DB::select('SHOW INDEX FROM payroll_periods'))
            ->pluck('Key_name')
            ->unique()
            ->values();

        if ($indexes->contains('payroll_periods_code_unique')) {
            DB::statement(
                'ALTER TABLE payroll_periods DROP INDEX payroll_periods_code_unique'
            );
        }

        if (! $indexes->contains('payroll_periods_company_code_unique')) {
            Schema::table('payroll_periods', function ($table) {
                $table->unique(
                    ['company_id', 'code'],
                    'payroll_periods_company_code_unique'
                );
            });
        }
    }

    public function down(): void
    {
        $indexes = collect(DB::select('SHOW INDEX FROM payroll_periods'))
            ->pluck('Key_name')
            ->unique()
            ->values();

        if ($indexes->contains('payroll_periods_company_code_unique')) {
            DB::statement(
                'ALTER TABLE payroll_periods DROP INDEX payroll_periods_company_code_unique'
            );
        }
    }
};
