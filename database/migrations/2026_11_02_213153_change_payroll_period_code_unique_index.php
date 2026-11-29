<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_periods', function (Blueprint $table) {
            $table->dropUnique('payroll_periods_code_unique');

            $table->unique(
                ['company_id', 'code'],
                'payroll_periods_company_code_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('payroll_periods', function (Blueprint $table) {
            $table->dropUnique('payroll_periods_company_code_unique');

            $table->unique('code', 'payroll_periods_code_unique');
        });
    }
};
