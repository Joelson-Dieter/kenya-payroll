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
        /*
        |--------------------------------------------------------------------------
        | Payroll Period Reference
        |--------------------------------------------------------------------------
        */

        if (! Schema::hasColumn('payslips', 'payroll_period_id')) {
            Schema::table('payslips', function (Blueprint $table) {
                $table->foreignId('payroll_period_id')
                    ->nullable()
                    ->after('payroll_run_item_id')
                    ->constrained('payroll_periods')
                    ->nullOnDelete();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Period Dates
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            if (! Schema::hasColumn('payslips', 'period_start')) {
                $table->date('period_start')
                    ->nullable()
                    ->after('payroll_period_code');
            }

            if (! Schema::hasColumn('payslips', 'period_end')) {
                $table->date('period_end')
                    ->nullable()
                    ->after('period_start');
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            if (! Schema::hasColumn('payslips', 'days_in_period')) {
                $table->decimal('days_in_period', 8, 2)
                    ->default(0)
                    ->after('pay_date');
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
        });

        /*
        |--------------------------------------------------------------------------
        | Earnings Breakdown
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            if (! Schema::hasColumn('payslips', 'housing_allowance')) {
                $table->decimal('housing_allowance', 15, 2)
                    ->default(0)
                    ->after('gross_pay');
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
        });

        /*
        |--------------------------------------------------------------------------
        | Taxable Pay / Reliefs
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            if (! Schema::hasColumn('payslips', 'taxable_pay')) {
                $table->decimal('taxable_pay', 15, 2)
                    ->default(0)
                    ->after('commission');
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
        });

        /*
        |--------------------------------------------------------------------------
        | Detailed Deductions
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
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
        });

        /*
        |--------------------------------------------------------------------------
        | Employer Contributions
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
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
        });

        /*
        |--------------------------------------------------------------------------
        | Employment Cost
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            if (! Schema::hasColumn('payslips', 'total_employment_cost')) {
                $table->decimal('total_employment_cost', 15, 2)
                    ->default(0)
                    ->after('total_employer_contributions');
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Indexes
        |--------------------------------------------------------------------------
        */

        Schema::table('payslips', function (Blueprint $table) {
            $indexes = collect(Schema::getIndexes('payslips'))
                ->pluck('name')
                ->toArray();

            if (
                Schema::hasColumn('payslips', 'payroll_period_id') &&
                ! in_array('payslips_payroll_period_id_index', $indexes, true)
            ) {
                $table->index(
                    'payroll_period_id',
                    'payslips_payroll_period_id_index'
                );
            }

            if (
                ! in_array('payslips_run_item_index', $indexes)
            ) {
                $table->index(
                    ['payroll_run_id', 'payroll_run_item_id'],
                    'payslips_run_item_index'
                );
            }

            if (
                ! in_array('payslips_run_period_index', $indexes)
            ) {
                $table->index(
                    ['payroll_run_id', 'payroll_period_id'],
                    'payslips_run_period_index'
                );
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Indexes
        |--------------------------------------------------------------------------
        */

        if (Schema::hasTable('payslips')) {
            $indexes = collect(Schema::getIndexes('payslips'))
                ->pluck('name')
                ->toArray();

            Schema::table('payslips', function (Blueprint $table) use ($indexes) {
                if (in_array('payslips_run_period_index', $indexes, true)) {
                    $table->dropIndex('payslips_run_period_index');
                }

                if (in_array('payslips_run_item_index', $indexes, true)) {
                    $table->dropIndex('payslips_run_item_index');
                }

                if (in_array('payslips_payroll_period_id_index', $indexes, true)) {
                    $table->dropIndex('payslips_payroll_period_id_index');
                }
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Columns
        |--------------------------------------------------------------------------
        */

        $columns = [
            'total_employment_cost',
            'employer_pension',
            'total_employer_contributions',
            'loan_deductions',
            'advance_deductions',
            'pension_deductions',
            'unpaid_leave_deduction',
            'taxable_pay',
            'personal_relief',
            'insurance_relief',
            'other_reliefs',
            'housing_allowance',
            'transport_allowance',
            'other_allowances',
            'overtime_pay',
            'bonus',
            'commission',
            'days_in_period',
            'days_worked',
            'days_absent',
            'period_start',
            'period_end',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('payslips', $column)) {
                Schema::table('payslips', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Payroll Period Foreign Key
        |--------------------------------------------------------------------------
        |
        | We only remove the column if it exists. Laravel will remove the
        | associated foreign key when dropping the constrained column.
        |
        */

        if (Schema::hasColumn('payslips', 'payroll_period_id')) {
            Schema::table('payslips', function (Blueprint $table) {
                $table->dropConstrainedForeignId('payroll_period_id');
            });
        }
    }
};