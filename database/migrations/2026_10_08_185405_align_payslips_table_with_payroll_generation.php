
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('payslips')) {
            return;
        }

        Schema::table('payslips', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | Payroll References
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'payroll_period_id')) {
                $table->foreignId('payroll_period_id')
                    ->nullable()
                    ->after('payroll_run_item_id');
            }

            /*
            |--------------------------------------------------------------------------
            | Payroll Period
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'period_start')) {
                $table->date('period_start')
                    ->nullable()
                    ->after('employee_name');
            }

            if (! Schema::hasColumn('payslips', 'period_end')) {
                $table->date('period_end')
                    ->nullable()
                    ->after('period_start');
            }

            /*
            |--------------------------------------------------------------------------
            | Attendance / Working Days
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'days_in_period')) {
                $table->decimal('days_in_period', 8, 2)
                    ->default(0)
                    ->after('period_end');
            }

            if (! Schema::hasColumn('payslips', 'days_worked')) {
                $table->decimal('days_worked', 8, 2)
                    ->default(0)
                    ->after('days_in_period');
            }

            if (! Schema::hasColumn('payslips', 'days_absent')) {
                $table->decimal('days_absent', 8, 2)
                    ->default(0)
                    ->after('days_worked');
            }

            /*
            |--------------------------------------------------------------------------
            | Earnings
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'housing_allowance')) {
                $table->decimal('housing_allowance', 15, 2)
                    ->default(0)
                    ->after('basic_salary');
            }

            if (! Schema::hasColumn('payslips', 'transport_allowance')) {
                $table->decimal('transport_allowance', 15, 2)
                    ->default(0)
                    ->after('housing_allowance');
            }

            if (! Schema::hasColumn('payslips', 'other_allowances')) {
                $table->decimal('other_allowances', 15, 2)
                    ->default(0)
                    ->after('transport_allowance');
            }

            if (! Schema::hasColumn('payslips', 'overtime_pay')) {
                $table->decimal('overtime_pay', 15, 2)
                    ->default(0)
                    ->after('other_allowances');
            }

            if (! Schema::hasColumn('payslips', 'bonus')) {
                $table->decimal('bonus', 15, 2)
                    ->default(0)
                    ->after('overtime_pay');
            }

            if (! Schema::hasColumn('payslips', 'commission')) {
                $table->decimal('commission', 15, 2)
                    ->default(0)
                    ->after('bonus');
            }

            /*
            |--------------------------------------------------------------------------
            | Tax
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'taxable_pay')) {
                $table->decimal('taxable_pay', 15, 2)
                    ->default(0)
                    ->after('gross_pay');
            }

            if (! Schema::hasColumn('payslips', 'personal_relief')) {
                $table->decimal('personal_relief', 15, 2)
                    ->default(0)
                    ->after('paye');
            }

            if (! Schema::hasColumn('payslips', 'insurance_relief')) {
                $table->decimal('insurance_relief', 15, 2)
                    ->default(0)
                    ->after('personal_relief');
            }

            if (! Schema::hasColumn('payslips', 'other_reliefs')) {
                $table->decimal('other_reliefs', 15, 2)
                    ->default(0)
                    ->after('insurance_relief');
            }

            /*
            |--------------------------------------------------------------------------
            | Other Employee Deductions
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'loan_deductions')) {
                $table->decimal('loan_deductions', 15, 2)
                    ->default(0)
                    ->after('housing_levy');
            }

            if (! Schema::hasColumn('payslips', 'advance_deductions')) {
                $table->decimal('advance_deductions', 15, 2)
                    ->default(0)
                    ->after('loan_deductions');
            }

            if (! Schema::hasColumn('payslips', 'pension_deductions')) {
                $table->decimal('pension_deductions', 15, 2)
                    ->default(0)
                    ->after('advance_deductions');
            }

            if (! Schema::hasColumn('payslips', 'unpaid_leave_deduction')) {
                $table->decimal('unpaid_leave_deduction', 15, 2)
                    ->default(0)
                    ->after('other_deductions');
            }

            /*
            |--------------------------------------------------------------------------
            | Employer Contributions
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'employer_pension')) {
                $table->decimal('employer_pension', 15, 2)
                    ->default(0)
                    ->after('employer_housing_levy');
            }

            if (! Schema::hasColumn('payslips', 'total_employer_contributions')) {
                $table->decimal('total_employer_contributions', 15, 2)
                    ->default(0)
                    ->after('other_employer_contributions');
            }

            /*
            |--------------------------------------------------------------------------
            | Total Employment Cost
            |--------------------------------------------------------------------------
            */

            if (! Schema::hasColumn('payslips', 'total_employment_cost')) {
                $table->decimal('total_employment_cost', 15, 2)
                    ->default(0)
                    ->after('total_employer_contributions');
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Foreign Key
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasColumn('payslips', 'payroll_period_id')
            && Schema::hasTable('payroll_periods')
            && ! $this->foreignKeyExists(
                'payslips',
                'payslips_payroll_period_id_foreign'
            )
        ) {
            Schema::table('payslips', function (Blueprint $table) {
                $table->foreign('payroll_period_id')
                    ->references('id')
                    ->on('payroll_periods')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('payslips')) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Drop Foreign Key
        |--------------------------------------------------------------------------
        */

        if (
            Schema::hasColumn('payslips', 'payroll_period_id')
            && $this->foreignKeyExists(
                'payslips',
                'payslips_payroll_period_id_foreign'
            )
        ) {
            Schema::table('payslips', function (Blueprint $table) {
                $table->dropForeign('payslips_payroll_period_id_foreign');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Drop Added Columns
        |--------------------------------------------------------------------------
        */

        $columns = [
            'payroll_period_id',
            'period_start',
            'period_end',
            'days_in_period',
            'days_worked',
            'days_absent',
            'housing_allowance',
            'transport_allowance',
            'other_allowances',
            'overtime_pay',
            'bonus',
            'commission',
            'taxable_pay',
            'personal_relief',
            'insurance_relief',
            'other_reliefs',
            'loan_deductions',
            'advance_deductions',
            'pension_deductions',
            'unpaid_leave_deduction',
            'employer_pension',
            'total_employer_contributions',
            'total_employment_cost',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('payslips', $column)) {
                Schema::table('payslips', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }

    /**
     * Determine whether a foreign key exists.
     *
     * Supports SQLite and MySQL.
     */
    private function foreignKeyExists(
        string $table,
        string $foreignKey
    ): bool {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            $foreignKeys = $connection->select(
                'PRAGMA foreign_key_list("' .
                str_replace('"', '""', $table) .
                '")'
            );

            foreach ($foreignKeys as $key) {
                if (
                    ($key->from ?? null) === 'payroll_period_id'
                    && ($key->table ?? null) === 'payroll_periods'
                    && ($key->to ?? null) === 'id'
                ) {
                    return true;
                }
            }

            return false;
        }

        if ($driver === 'mysql') {
            $result = $connection->select(
                '
                SELECT CONSTRAINT_NAME
                FROM information_schema.TABLE_CONSTRAINTS
                WHERE CONSTRAINT_SCHEMA = ?
                  AND TABLE_NAME = ?
                  AND CONSTRAINT_NAME = ?
                  AND CONSTRAINT_TYPE = "FOREIGN KEY"
                ',
                [
                    $connection->getDatabaseName(),
                    $table,
                    $foreignKey,
                ]
            );

            return count($result) > 0;
        }

        /*
         * Laravel schema metadata for other supported database drivers.
         */
        foreach (Schema::getForeignKeys($table) as $key) {
            if (
                ($key['name'] ?? null) === $foreignKey
                || (
                    in_array(
                        'payroll_period_id',
                        $key['columns'] ?? [],
                        true
                    )
                    && ($key['foreign_table'] ?? null) === 'payroll_periods'
                )
            ) {
                return true;
            }
        }

        return false;
    }
};
