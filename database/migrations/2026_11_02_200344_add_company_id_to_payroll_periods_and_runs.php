<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_periods', function (Blueprint $table) {
            $table->foreignId('company_id')
                ->nullable()
                ->after('id')
                ->constrained('companies')
                ->nullOnDelete();
        });

        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->foreignId('company_id')
                ->nullable()
                ->after('id')
                ->constrained('companies')
                ->nullOnDelete();
        });

        /*
         * First, recover company ownership from the user who
         * created each existing payroll run.
         */
        DB::table('payroll_runs')
            ->join('users', 'users.id', '=', 'payroll_runs.created_by')
            ->whereNull('payroll_runs.company_id')
            ->whereNotNull('users.company_id')
            ->update([
                'payroll_runs.company_id' => DB::raw('users.company_id'),
            ]);

        /*
         * Recover ownership from payroll employees where the
         * run has no creator company. Only use runs whose items
         * all belong to one company.
         */
        $runMappings = DB::table('payroll_run_items')
            ->join(
                'employees',
                'employees.id',
                '=',
                'payroll_run_items.employee_id'
            )
            ->select(
                'payroll_run_items.payroll_run_id',
                DB::raw('MIN(employees.company_id) as company_id')
            )
            ->whereNotNull('employees.company_id')
            ->groupBy('payroll_run_items.payroll_run_id')
            ->havingRaw('COUNT(DISTINCT employees.company_id) = 1')
            ->get();

        foreach ($runMappings as $mapping) {
            DB::table('payroll_runs')
                ->where('id', $mapping->payroll_run_id)
                ->whereNull('company_id')
                ->update(['company_id' => $mapping->company_id]);
        }

        /*
         * Recover period ownership from its associated runs,
         * provided all associated runs belong to one company.
         */
        $periodMappings = DB::table('payroll_runs')
            ->select(
                'payroll_period_id',
                DB::raw('MIN(company_id) as company_id')
            )
            ->whereNotNull('company_id')
            ->groupBy('payroll_period_id')
            ->havingRaw('COUNT(DISTINCT company_id) = 1')
            ->get();

        foreach ($periodMappings as $mapping) {
            DB::table('payroll_periods')
                ->where('id', $mapping->payroll_period_id)
                ->whereNull('company_id')
                ->update(['company_id' => $mapping->company_id]);
        }

        /*
         * Legacy periods without runs can safely be assigned
         * when the database contains exactly one company.
         *
         * Your current database has one company: ID 3.
         */
        $companyIds = DB::table('companies')->pluck('id');

        if ($companyIds->count() === 1) {
            $companyId = $companyIds->first();

            DB::table('payroll_periods')
                ->whereNull('company_id')
                ->update(['company_id' => $companyId]);

            DB::table('payroll_runs')
                ->whereNull('company_id')
                ->update(['company_id' => $companyId]);
        }
    }

    public function down(): void
    {
        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_id');
        });

        Schema::table('payroll_periods', function (Blueprint $table) {
            $table->dropConstrainedForeignId('company_id');
        });
    }
};
