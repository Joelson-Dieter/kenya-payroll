<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\EmployeePayrollAdjustmentController;
use App\Http\Controllers\EmployeePensionEnrollmentController;
use App\Http\Controllers\EmployeeSalaryStructureController;
use App\Http\Controllers\EmployeeLeaveEntitlementController;
use App\Http\Controllers\HelbDeductionController;
use App\Http\Controllers\HousingLevyController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\MpesaPaymentsReportController;
use App\Http\Controllers\MpesaSalaryPaymentController;
use App\Http\Controllers\NitaRateController;
use App\Http\Controllers\NssfRateController;
use App\Http\Controllers\PayeTaxBandController;
use App\Http\Controllers\PayrollAdjustmentController;
use App\Http\Controllers\PayrollHistoryController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollRunController;
use App\Http\Controllers\PayslipController;
use App\Http\Controllers\PayslipEmailController;
use App\Http\Controllers\PensionContributionController;
use App\Http\Controllers\PensionSchemeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reports\DeductionReportController;
use App\Http\Controllers\Reports\EmployeePayrollReportController;
use App\Http\Controllers\Reports\EmployerCostReportController;
use App\Http\Controllers\Reports\PayrollHistoryReportController;
use App\Http\Controllers\Reports\PayrollRegisterReportController;
use App\Http\Controllers\Reports\SalaryReportController;
use App\Http\Controllers\Reports\P9AReportController;
use App\Http\Controllers\Reports\P9AExportController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalaryCalculatorController;
use App\Http\Controllers\SalaryComponentController;
use App\Http\Controllers\SalaryStructureController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShifController;
use App\Http\Controllers\StatutoryReturnController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeAssignmentController;
use App\Http\Controllers\P10ReviewController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthenticatedSessionController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ])->name('login.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Company Management
    |--------------------------------------------------------------------------
    */

    Route::resource('companies', CompanyController::class);

    Route::patch('companies/{company}/activate', [
        CompanyController::class,
        'activate',
    ])->name('companies.activate');

    Route::patch('companies/{company}/deactivate', [
        CompanyController::class,
        'deactivate',
    ])->name('companies.deactivate');

    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */

    Route::resource('users', UserController::class);

    Route::patch('users/{user}/verify', [
        UserController::class,
        'verify',
    ])->name('users.verify');

    Route::patch('users/{user}/clear-roles', [
        UserController::class,
        'clearRoles',
    ])->name('users.clear-roles');

    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    */

    Route::resource('roles', RoleController::class);

    Route::patch('roles/{role}/activate', [
        RoleController::class,
        'activate',
    ])->name('roles.activate');

    Route::patch('roles/{role}/deactivate', [
        RoleController::class,
        'deactivate',
    ])->name('roles.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    */

    Route::get('/permissions', [
        PermissionController::class,
        'index',
    ])->name('permissions.index');

    Route::get('/permissions/{permission}', [
        PermissionController::class,
        'show',
    ])->name('permissions.show');

    /*
    |--------------------------------------------------------------------------
    | Human Resources
    |--------------------------------------------------------------------------
    */

    Route::resource('departments', DepartmentController::class);
    Route::resource('positions', PositionController::class);

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */

    Route::get('/settings', [
        SettingController::class,
        'index',
    ])->name('settings.index');

    Route::put('/settings', [
        SettingController::class,
        'update',
    ])->name('settings.update');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Password
    |--------------------------------------------------------------------------
    */

    Route::put('/password', [
        PasswordController::class,
        'update',
    ])->name('user-password.update');

    /*
    |--------------------------------------------------------------------------
    | Employee Bulk Import
    |--------------------------------------------------------------------------
    */

    Route::get('employees/import/template', [
        EmployeeImportController::class,
        'downloadTemplate',
    ])->name('employees.import.template');

    Route::get('employees/import', [
        EmployeeImportController::class,
        'importForm',
    ])->name('employees.import.form');

    Route::post('employees/import', [
        EmployeeImportController::class,
        'import',
    ])->name('employees.import.process');

    /*
    |--------------------------------------------------------------------------
    | Employees
    |--------------------------------------------------------------------------
    */

    Route::resource('employees', EmployeeController::class);

    Route::patch('employees/{employee}/activate', [
        EmployeeController::class,
        'activate',
    ])->name('employees.activate');

    Route::patch('employees/{employee}/deactivate', [
        EmployeeController::class,
        'deactivate',
    ])->name('employees.deactivate');

    Route::patch('employees/{employee}/suspend', [
        EmployeeController::class,
        'suspend',
    ])->name('employees.suspend');

    Route::patch('employees/{employee}/resign', [
        EmployeeController::class,
        'resign',
    ])->name('employees.resign');

    Route::patch('employees/{employee}/terminate', [
        EmployeeController::class,
        'terminate',
    ])->name('employees.terminate');

    Route::patch('employees/{employee}/retire', [
        EmployeeController::class,
        'retire',
    ])->name('employees.retire');

    Route::patch('employees/{employee}/restore', [
        EmployeeController::class,
        'restore',
    ])->name('employees.restore');

    Route::resource('employee-assignments', EmployeeAssignmentController::class)
        ->except(['destroy']);

    Route::put(
        'employee-assignments/{employee_assignment}/end',
        [EmployeeAssignmentController::class, 'end']
    )->name('employee-assignments.end');

    /*
    |--------------------------------------------------------------------------
    | Employee Salary Structure History
    |--------------------------------------------------------------------------
    */

    Route::get('employees/{employee}/salary-history', [
        EmployeeSalaryStructureController::class,
        'employeeHistory',
    ])->name('employee-salary-structures.employee-history');

    /*
    |--------------------------------------------------------------------------
    | Salary Structures
    |--------------------------------------------------------------------------
    */

    Route::resource('salary-structures', SalaryStructureController::class);

    Route::patch('salary-structures/{salaryStructure}/activate', [
        SalaryStructureController::class,
        'activate',
    ])->name('salary-structures.activate');

    Route::patch('salary-structures/{salaryStructure}/deactivate', [
        SalaryStructureController::class,
        'deactivate',
    ])->name('salary-structures.deactivate');

    Route::post('salary-structures/{salaryStructure}/components', [
        SalaryStructureController::class,
        'assignComponent',
    ])->name('salary-structures.components.assign');

    Route::post('salary-structures/{salaryStructure}/components/reorder', [
        SalaryStructureController::class,
        'reorderComponents',
    ])->name('salary-structures.components.reorder');

    Route::patch('salary-structures/{salaryStructure}/components/{structureComponent}', [
        SalaryStructureController::class,
        'updateComponent',
    ])->name('salary-structures.components.update');

    Route::delete('salary-structures/{salaryStructure}/components/{structureComponent}', [
        SalaryStructureController::class,
        'removeComponent',
    ])->name('salary-structures.components.remove');

    Route::patch('salary-structures/{salaryStructure}/components/{structureComponent}/enable', [
        SalaryStructureController::class,
        'enableComponent',
    ])->name('salary-structures.components.enable');

    Route::patch('salary-structures/{salaryStructure}/components/{structureComponent}/disable', [
        SalaryStructureController::class,
        'disableComponent',
    ])->name('salary-structures.components.disable');

    /*
    |--------------------------------------------------------------------------
    | Salary Components
    |--------------------------------------------------------------------------
    */

    Route::resource('salary-components', SalaryComponentController::class);

    Route::patch('salary-components/{salaryComponent}/activate', [
        SalaryComponentController::class,
        'activate',
    ])->name('salary-components.activate');

    Route::patch('salary-components/{salaryComponent}/deactivate', [
        SalaryComponentController::class,
        'deactivate',
    ])->name('salary-components.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Employee Salary Structure Assignments
    |--------------------------------------------------------------------------
    */

    Route::resource('employee-salary-structures', EmployeeSalaryStructureController::class);

    Route::patch('employee-salary-structures/{employeeSalaryStructure}/activate', [
        EmployeeSalaryStructureController::class,
        'activate',
    ])->name('employee-salary-structures.activate');

    Route::patch('employee-salary-structures/{employeeSalaryStructure}/deactivate', [
        EmployeeSalaryStructureController::class,
        'deactivate',
    ])->name('employee-salary-structures.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Payroll Adjustments
    |--------------------------------------------------------------------------
    */

    Route::resource('payroll-adjustments', PayrollAdjustmentController::class);

    Route::patch('payroll-adjustments/{payrollAdjustment}/activate', [
        PayrollAdjustmentController::class,
        'activate',
    ])->name('payroll-adjustments.activate');

    Route::patch('payroll-adjustments/{payrollAdjustment}/deactivate', [
        PayrollAdjustmentController::class,
        'deactivate',
    ])->name('payroll-adjustments.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Employee Payroll Adjustment Assignments
    |--------------------------------------------------------------------------
    */

    Route::resource('employee-payroll-adjustments', EmployeePayrollAdjustmentController::class);

    Route::patch('employee-payroll-adjustments/{employee_payroll_adjustment}/activate', [
        EmployeePayrollAdjustmentController::class,
        'activate',
    ])->name('employee-payroll-adjustments.activate');

    Route::patch('employee-payroll-adjustments/{employee_payroll_adjustment}/deactivate', [
        EmployeePayrollAdjustmentController::class,
        'deactivate',
    ])->name('employee-payroll-adjustments.deactivate');

    Route::get('employees/{employee}/payroll-adjustments', [
        EmployeePayrollAdjustmentController::class,
        'employeeHistory',
    ])->name('employees.payroll-adjustments');

    Route::get('payroll-adjustments/{payroll_adjustment}/employees', [
        EmployeePayrollAdjustmentController::class,
        'adjustmentHistory',
    ])->name('payroll-adjustments.employees');

    /*
    |--------------------------------------------------------------------------
    | Payroll Periods and Workflow
    |--------------------------------------------------------------------------
    */

    Route::resource('payroll-periods', PayrollPeriodController::class);

    Route::post('payroll-periods/{payrollPeriod}/process', [
        PayrollPeriodController::class,
        'process',
    ])->name('payroll-periods.process');

    Route::post('payroll-periods/{payrollPeriod}/mark-processed', [
        PayrollPeriodController::class,
        'markProcessed',
    ])->name('payroll-periods.mark-processed');

    Route::post('payroll-periods/{payrollPeriod}/approve', [
        PayrollPeriodController::class,
        'approve',
    ])->name('payroll-periods.approve');

    Route::post('payroll-periods/{payrollPeriod}/mark-paid', [
        PayrollPeriodController::class,
        'markPaid',
    ])->name('payroll-periods.mark-paid');

    Route::post('payroll-periods/{payrollPeriod}/close', [
        PayrollPeriodController::class,
        'close',
    ])->name('payroll-periods.close');

    Route::patch('payroll-periods/{payrollPeriod}/reopen', [
        PayrollPeriodController::class,
        'reopen',
    ])->name('payroll-periods.reopen');

    /*
    |--------------------------------------------------------------------------
    | Payroll Runs and Approvals
    |--------------------------------------------------------------------------
    */

    Route::resource('payroll-runs', PayrollRunController::class);

    Route::patch('payroll-runs/{payrollRun}/process', [
        PayrollRunController::class,
        'process',
    ])->name('payroll-runs.process');

    Route::patch('payroll-runs/{payrollRun}/recalculate', [
        PayrollRunController::class,
        'recalculate',
    ])->name('payroll-runs.recalculate');

    Route::patch('payroll-runs/{payrollRun}/review', [
        PayrollRunController::class,
        'review',
    ])->name('payroll-runs.review');

    Route::patch('payroll-runs/{payrollRun}/approve', [
        PayrollRunController::class,
        'approve',
    ])->name('payroll-runs.approve');

    Route::patch('payroll-runs/{payrollRun}/post', [
        PayrollRunController::class,
        'post',
    ])->name('payroll-runs.post');

    Route::patch('payroll-runs/{payrollRun}/cancel', [
        PayrollRunController::class,
        'cancel',
    ])->name('payroll-runs.cancel');

    Route::patch('payroll-runs/{payrollRun}/reopen', [
        PayrollRunController::class,
        'reopen',
    ])->name('payroll-runs.reopen');

    Route::get('/payroll-approvals', [
        PayrollRunController::class,
        'approvals',
    ])->name('payroll-approvals.index');

    /*
    |--------------------------------------------------------------------------
    | M-Pesa Salary Payments
    |--------------------------------------------------------------------------
    */

    Route::prefix('mpesa-payments')
        ->name('mpesa-payments.')
        ->controller(MpesaSalaryPaymentController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/payroll-run/{payrollRun}', 'show')->name('show');
            Route::post('/payroll-run/{payrollRun}/prepare', 'prepare')->name('prepare');
            Route::patch('/{mpesaPayment}', 'update')->name('update');
            Route::post('/{mpesaPayment}/processing', 'markProcessing')->name('processing');
            Route::post('/{mpesaPayment}/successful', 'markSuccessful')->name('successful');
            Route::post('/{mpesaPayment}/failed', 'markFailed')->name('failed');
            Route::post('/{mpesaPayment}/reverse', 'reverse')->name('reverse');
        });

    /*
    |--------------------------------------------------------------------------
    | Payroll History
    |--------------------------------------------------------------------------
    */

    Route::get('payroll-history', [
        PayrollHistoryController::class,
        'index',
    ])->name('payroll-history.index');

    Route::get('payroll-history/employee-history', [
        PayrollHistoryController::class,
        'employeeHistory',
    ])->name('payroll-history.employee-history');

    Route::get('payroll-history/employee/{employeeNumber}', [
        PayrollHistoryController::class,
        'employee',
    ])->where('employeeNumber', '[^/]+')->name('payroll-history.employee');

    Route::get('payroll-history/{payrollRun}', [
        PayrollHistoryController::class,
        'show',
    ])->name('payroll-history.show');

    /*
    |--------------------------------------------------------------------------
    | Payslips
    |--------------------------------------------------------------------------
    */

    Route::prefix('payslips')->name('payslips.')->group(function () {
        Route::get('/', [PayslipController::class, 'index'])->name('index');

        Route::get('/payslip-emails', [
            PayslipEmailController::class,
            'index',
        ])->name('payslip-emails.index');

        Route::post('/payslip-emails', [
            PayslipEmailController::class,
            'store',
        ])->name('payslip-emails.store');

        Route::get('/payslip-emails/{delivery}', [
            PayslipEmailController::class,
            'show',
        ])->whereNumber('delivery')->name('payslip-emails.show');

        Route::get('/employee/{employee}', [
            PayslipController::class,
            'employee',
        ])->name('employee');

        Route::get('/payroll-run/{payrollRun}', [
            PayslipController::class,
            'payrollRun',
        ])->name('payroll-run');

        Route::post('/generate/payroll-item/{payrollRunItem}', [
            PayslipController::class,
            'generate',
        ])->name('generate');

        Route::post('/generate/payroll-run/{payrollRun}', [
            PayslipController::class,
            'generateForPayrollRun',
        ])->name('generate.payroll-run');

        Route::post('/generate/payroll-run/{payrollRun}/employee/{employee}', [
            PayslipController::class,
            'generateForEmployee',
        ])->name('generate.employee');

        Route::post('/payroll-run/{payrollRun}/issue', [
            PayslipController::class,
            'issueForPayrollRun',
        ])->name('issue.payroll-run');

        Route::get('/{payslip}/print', [
            PayslipController::class,
            'print',
        ])->name('print');

        Route::post('/{payslip}/cancel', [
            PayslipController::class,
            'cancel',
        ])->name('cancel');

        Route::get('/{payslip}', [
            PayslipController::class,
            'show',
        ])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | PAYE Tax Bands
    |--------------------------------------------------------------------------
    */

    Route::resource('paye-tax-bands', PayeTaxBandController::class)
        ->except(['destroy']);

    Route::patch('paye-tax-bands/{payeTaxBand}/activate', [
        PayeTaxBandController::class,
        'activate',
    ])->name('paye-tax-bands.activate');

    Route::patch('paye-tax-bands/{payeTaxBand}/deactivate', [
        PayeTaxBandController::class,
        'deactivate',
    ])->name('paye-tax-bands.deactivate');

    Route::delete('paye-tax-bands/{payeTaxBand}', [
        PayeTaxBandController::class,
        'destroy',
    ])->name('paye-tax-bands.destroy');

    /*
    |--------------------------------------------------------------------------
    | NSSF Rates
    |--------------------------------------------------------------------------
    */

    Route::resource('nssf-rates', NssfRateController::class)
        ->except(['destroy']);

    Route::patch('nssf-rates/{nssfRate}/activate', [
        NssfRateController::class,
        'activate',
    ])->name('nssf-rates.activate');

    Route::patch('nssf-rates/{nssfRate}/deactivate', [
        NssfRateController::class,
        'deactivate',
    ])->name('nssf-rates.deactivate');

    Route::delete('nssf-rates/{nssfRate}', [
        NssfRateController::class,
        'destroy',
    ])->name('nssf-rates.destroy');

    /*
    |--------------------------------------------------------------------------
    | SHIF
    |--------------------------------------------------------------------------
    */

    Route::prefix('shif')
        ->name('shif.')
        ->controller(ShifController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{shifRate}/edit', 'edit')->name('edit');
            Route::get('/{shifRate}', 'show')->name('show');
            Route::put('/{shifRate}', 'update')->name('update');
            Route::patch('/{shifRate}/activate', 'activate')->name('activate');
            Route::patch('/{shifRate}/deactivate', 'deactivate')->name('deactivate');
            Route::delete('/{shifRate}', 'destroy')->name('destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | Housing Levy
    |--------------------------------------------------------------------------
    */

    Route::resource('housing-levies', HousingLevyController::class)
        ->parameters([
            'housing-levies' => 'housingLevy',
        ]);

    Route::patch('housing-levies/{housingLevy}/activate', [
        HousingLevyController::class,
        'activate',
    ])->name('housing-levies.activate');

    Route::patch('housing-levies/{housingLevy}/deactivate', [
        HousingLevyController::class,
        'deactivate',
    ])->name('housing-levies.deactivate');

    /*
    |--------------------------------------------------------------------------
    | NITA Rates
    |--------------------------------------------------------------------------
    */

    Route::resource('nita-rates', NitaRateController::class);

    /*
    |--------------------------------------------------------------------------
    | Pension Schemes
    |--------------------------------------------------------------------------
    */

    Route::resource('pension-schemes', PensionSchemeController::class)
        ->parameters(['pension-schemes' => 'pensionScheme']);

    Route::patch('pension-schemes/{pensionScheme}/activate', [
        PensionSchemeController::class,
        'activate',
    ])->name('pension-schemes.activate');

    Route::patch('pension-schemes/{pensionScheme}/deactivate', [
        PensionSchemeController::class,
        'deactivate',
    ])->name('pension-schemes.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Employee Pension Enrollments
    |--------------------------------------------------------------------------
    */

    Route::resource('employee-pension-enrollments', EmployeePensionEnrollmentController::class)
        ->parameters(['employee-pension-enrollments' => 'employeePensionEnrollment']);

    Route::patch('employee-pension-enrollments/{employeePensionEnrollment}/activate', [
        EmployeePensionEnrollmentController::class,
        'activate',
    ])->name('employee-pension-enrollments.activate');

    Route::patch('employee-pension-enrollments/{employeePensionEnrollment}/deactivate', [
        EmployeePensionEnrollmentController::class,
        'deactivate',
    ])->name('employee-pension-enrollments.deactivate');

    /*
    |--------------------------------------------------------------------------
    | Pension Contributions
    |--------------------------------------------------------------------------
    */

    Route::resource('pension-contributions', PensionContributionController::class)
        ->parameters(['pension-contributions' => 'pensionContribution']);

    /*
    |--------------------------------------------------------------------------
    | HELB Deductions
    |--------------------------------------------------------------------------
    */

    Route::prefix('helb-deductions')
        ->name('helb-deductions.')
        ->controller(HelbDeductionController::class)
        ->group(function () {
            Route::get('/assignment', 'assignment')->name('assignment');
            Route::post('/assignment', 'assign')->name('assign');
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::post('/{helbDeduction}/activate', 'activate')->name('activate');
            Route::post('/{helbDeduction}/deactivate', 'deactivate')->name('deactivate');
            Route::post('/{helbDeduction}/complete', 'complete')->name('complete');
            Route::post('/{helbDeduction}/unassign', 'unassign')->name('unassign');
            Route::get('/{helbDeduction}/edit', 'edit')->name('edit');
            Route::get('/{helbDeduction}', 'show')->name('show');
            Route::put('/{helbDeduction}', 'update')->name('update');
            Route::patch('/{helbDeduction}', 'update')->name('update.patch');
            Route::delete('/{helbDeduction}', 'destroy')->name('destroy');
        });

    /*
    |--------------------------------------------------------------------------
    | Statutory Returns
    |--------------------------------------------------------------------------
    */

    Route::get('statutory-returns/{statutoryReturn}/print', [
        StatutoryReturnController::class,
        'print',
    ])->name('statutory-returns.print');

    Route::get('statutory-returns/{statutoryReturn}/export-csv', [
        StatutoryReturnController::class,
        'exportCsv',
    ])->name('statutory-returns.export-csv');

    Route::post('statutory-returns/{statutoryReturn}/review', [
        StatutoryReturnController::class,
        'review',
    ])->name('statutory-returns.review');

    Route::post('statutory-returns/{statutoryReturn}/submit', [
        StatutoryReturnController::class,
        'submit',
    ])->name('statutory-returns.submit');

    Route::post('statutory-returns/{statutoryReturn}/payment', [
        StatutoryReturnController::class,
        'recordPayment',
    ])->name('statutory-returns.payment');

    Route::post('statutory-returns/{statutoryReturn}/file', [
        StatutoryReturnController::class,
        'file',
    ])->name('statutory-returns.file');

    Route::post('statutory-returns/{statutoryReturn}/reject', [
        StatutoryReturnController::class,
        'reject',
    ])->name('statutory-returns.reject');

    Route::post('statutory-returns/{statutoryReturn}/reopen', [
        StatutoryReturnController::class,
        'reopen',
    ])->name('statutory-returns.reopen');

    Route::post('statutory-returns/{statutoryReturn}/cancel', [
        StatutoryReturnController::class,
        'cancel',
    ])->name('statutory-returns.cancel');

    Route::post('statutory-returns/{statutoryReturn}/regenerate', [
        StatutoryReturnController::class,
        'regenerate',
    ])->name('statutory-returns.regenerate');

    Route::get(
        'statutory-returns/p10-review/latest',
        [P10ReviewController::class, 'latestReview']
    )->name('statutory-returns.p10-review.latest');

    Route::resource('statutory-returns', StatutoryReturnController::class);

    Route::get(
        'statutory-returns/{statutoryReturn}/p10-review',
        [P10ReviewController::class, 'show']
    )->name('statutory-returns.p10-review');

    Route::get(
        'statutory-returns/{statutoryReturn}/p10-employees/{employeeDetail}/edit',
        [P10ReviewController::class, 'editEmployee']
    )->name('statutory-returns.p10-employee.edit');

    Route::put(
        'statutory-returns/{statutoryReturn}/p10-employees/{employeeDetail}',
        [P10ReviewController::class, 'updateEmployee']
    )->name('statutory-returns.p10-employee.update');

    Route::get(
        'statutory-returns/{statutoryReturn}/p10-export-csv',
        [P10ReviewController::class, 'exportCsv']
    )->name('statutory-returns.p10-export-csv');

    Route::post(
        'statutory-returns/{statutoryReturn}/prepare-p10',
        [StatutoryReturnController::class, 'prepareP10']
    )->name('statutory-returns.prepare-p10');

    /*
    |--------------------------------------------------------------------------
    | Leave Management
    |--------------------------------------------------------------------------
    */

    Route::prefix('leave')->name('leave.')->group(function () {
        Route::resource('types', LeaveTypeController::class)
            ->parameters(['types' => 'leaveType'])
            ->names('types');

        Route::get('entitlements/balance', [
            EmployeeLeaveEntitlementController::class,
            'balance',
        ])->name('entitlements.balance');

        Route::resource('entitlements', EmployeeLeaveEntitlementController::class)
            ->parameters(['entitlements' => 'entitlement'])
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->names('entitlements');

        Route::get('applications/payroll-review', [
            LeaveApplicationController::class,
            'payrollReviewIndex',
        ])->name('applications.payroll-review.index');

        Route::post('applications/{leaveApplication}/payroll-review', [
            LeaveApplicationController::class,
            'payrollReview',
        ])->name('applications.payroll-review');

        Route::post('applications/{leaveApplication}/approve', [
            LeaveApplicationController::class,
            'approve',
        ])->name('applications.approve');

        Route::post('applications/{leaveApplication}/reject', [
            LeaveApplicationController::class,
            'reject',
        ])->name('applications.reject');

        Route::post('applications/{leaveApplication}/cancel', [
            LeaveApplicationController::class,
            'cancel',
        ])->name('applications.cancel');

        Route::resource('applications', LeaveApplicationController::class)
            ->parameters(['applications' => 'leaveApplication'])
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->names('applications');
    });

    /*
    |--------------------------------------------------------------------------
    | Salary Calculator
    |--------------------------------------------------------------------------
    */

    Route::get('/salary-calculator', [
        SalaryCalculatorController::class,
        'index',
    ])->name('salary-calculator.index');

    Route::post('/salary-calculator/calculate', [
        SalaryCalculatorController::class,
        'calculate',
    ])->name('salary-calculator.calculate');

    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::prefix('reports')->name('reports.')->group(function () {

        Route::get('/payroll-register', [
            PayrollRegisterReportController::class,
            'index',
        ])->name('payroll-register.index');

        Route::get('/payroll-register/print', [
            PayrollRegisterReportController::class,
            'print',
        ])->name('payroll-register.print');

        Route::get('/salary', [
            SalaryReportController::class,
            'index',
        ])->name('salary.index');

        Route::get('/salary/print', [
            SalaryReportController::class,
            'print',
        ])->name('salary.print');

        Route::get('/deductions', [
            DeductionReportController::class,
            'index',
        ])->name('deductions.index');

        Route::get('/deductions/print', [
            DeductionReportController::class,
            'print',
        ])->name('deductions.print');

        Route::get('/employer-cost', [
            EmployerCostReportController::class,
            'index',
        ])->name('employer-cost.index');

        Route::get('/employer-cost/print', [
            EmployerCostReportController::class,
            'print',
        ])->name('employer-cost.print');

        Route::get('/employee-payroll', [
            EmployeePayrollReportController::class,
            'index',
        ])->name('employee-payroll.index');

        Route::get('/employee-payroll/print', [
            EmployeePayrollReportController::class,
            'print',
        ])->name('employee-payroll.print');

        Route::prefix('payroll-history')
            ->name('payroll-history.')
            ->group(function () {
                Route::get('/', [
                    PayrollHistoryReportController::class,
                    'index',
                ])->name('index');

                Route::get('/print', [
                    PayrollHistoryReportController::class,
                    'print',
                ])->name('print');

                Route::get('/export', [
                    PayrollHistoryReportController::class,
                    'export',
                ])->name('export');
            });

        Route::get('/p9a', [
            P9AReportController::class,
            'index',
        ])->name('p9a.index');

        Route::get('/p9a/print', [
            P9AReportController::class,
            'print',
        ])->name('p9a.print');

        Route::get('/p9a/exports', [
            P9AExportController::class,
            'index',
        ])->name('p9a.exports.index');

        Route::post('/p9a/exports', [
            P9AExportController::class,
            'store',
        ])->name('p9a.exports.store');

        Route::get('/p9a/exports/{export}', [
            P9AExportController::class,
            'show',
        ])->whereNumber('export')->name('p9a.exports.show');

        Route::get('/p9a/exports/{export}/download', [
            P9AExportController::class,
            'download',
        ])->whereNumber('export')->name('p9a.exports.download');

        Route::prefix('mpesa-payments')
            ->name('mpesa-payments.')
            ->controller(MpesaPaymentsReportController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/print', 'print')->name('print');
            });
    });

    /*
    |--------------------------------------------------------------------------
    | Asset Management - Categories
    |--------------------------------------------------------------------------
    */

    Route::resource('asset-categories', AssetCategoryController::class);

    /*
    |--------------------------------------------------------------------------
    | Asset Management
    |--------------------------------------------------------------------------
    */

    Route::post(
        'assets/bulk-move-location',
        [AssetController::class, 'bulkMoveLocation']
    )->name('assets.bulk-move-location');

    Route::post(
        'assets/{asset}/move-location',
        [AssetController::class, 'moveLocation']
    )->name('assets.move-location');

    Route::post(
        'assets/{asset}/correct',
        [AssetController::class, 'correct']
    )->name('assets.correct');

    Route::resource('assets', AssetController::class);

    /*
    |--------------------------------------------------------------------------
    | Asset Transactions
    |--------------------------------------------------------------------------
    */

    Route::prefix('assets')
        ->name('assets.')
        ->controller(AssetTransactionController::class)
        ->group(function () {

            Route::post(
                '{asset}/issue',
                'issue'
            )->name('issue');

            Route::post(
                'assignments/{assignment}/return',
                'returnAssignment'
            )->name('assignments.return');

            Route::post(
                'assignments/{assignment}/transfer',
                'transferAssignment'
            )->name('assignments.transfer');

            Route::post(
                '{asset}/maintenance',
                'startMaintenance'
            )->name('maintenance.start');

            Route::post(
                'maintenance/{maintenance}/complete',
                'completeMaintenance'
            )->name('maintenance.complete');

            Route::post(
                '{asset}/dispose',
                'dispose'
            )->name('dispose');
        });
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/logout', [
        AuthenticatedSessionController::class,
        'destroy',
    ])->name('logout');
});
