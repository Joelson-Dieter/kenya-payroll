<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Dashboard
            ['Dashboard', 'View Dashboard', 'dashboard.view'],

            // Company
            ['Company', 'View Company', 'company.view'],
            ['Company', 'Create Company', 'company.create'],
            ['Company', 'Edit Company', 'company.edit'],
            ['Company', 'Delete Company', 'company.delete'],

            // Users
            ['Users', 'View Users', 'users.view'],
            ['Users', 'Create Users', 'users.create'],
            ['Users', 'Edit Users', 'users.edit'],
            ['Users', 'Delete Users', 'users.delete'],
            ['Users', 'Manage User Roles', 'users.roles'],

            // Roles
            ['Roles', 'View Roles', 'roles.view'],
            ['Roles', 'Create Roles', 'roles.create'],
            ['Roles', 'Edit Roles', 'roles.edit'],
            ['Roles', 'Delete Roles', 'roles.delete'],
            ['Roles', 'Manage Permissions', 'roles.permissions'],

            // Employees
            ['Employees', 'View Employees', 'employees.view'],
            ['Employees', 'Create Employees', 'employees.create'],
            ['Employees', 'Edit Employees', 'employees.edit'],
            ['Employees', 'Delete Employees', 'employees.delete'],

            // Departments
            ['Departments', 'View Departments', 'departments.view'],
            ['Departments', 'Create Departments', 'departments.create'],
            ['Departments', 'Edit Departments', 'departments.edit'],
            ['Departments', 'Delete Departments', 'departments.delete'],

            // Positions
            ['Positions', 'View Positions', 'positions.view'],
            ['Positions', 'Create Positions', 'positions.create'],
            ['Positions', 'Edit Positions', 'positions.edit'],
            ['Positions', 'Delete Positions', 'positions.delete'],

            // Salary Structures
            ['Salary Structures', 'View Salary Structures', 'salary-structures.view'],
            ['Salary Structures', 'Create Salary Structures', 'salary-structures.create'],
            ['Salary Structures', 'Edit Salary Structures', 'salary-structures.edit'],
            ['Salary Structures', 'Delete Salary Structures', 'salary-structures.delete'],

            // Allowances
            ['Allowances & Benefits', 'View Allowances', 'allowances.view'],
            ['Allowances & Benefits', 'Create Allowances', 'allowances.create'],
            ['Allowances & Benefits', 'Edit Allowances', 'allowances.edit'],
            ['Allowances & Benefits', 'Delete Allowances', 'allowances.delete'],

            // Deductions
            ['Deductions', 'View Deductions', 'deductions.view'],
            ['Deductions', 'Create Deductions', 'deductions.create'],
            ['Deductions', 'Edit Deductions', 'deductions.edit'],
            ['Deductions', 'Delete Deductions', 'deductions.delete'],

            // Leave Types
            ['Leave Types', 'View Leave Types', 'leave-types.view'],
            ['Leave Types', 'Create Leave Types', 'leave-types.create'],
            ['Leave Types', 'Edit Leave Types', 'leave-types.update'],
            ['Leave Types', 'Delete Leave Types', 'leave-types.delete'],

            // Leave Entitlements
            ['Leave Entitlements', 'View Leave Entitlements', 'leave-entitlements.view'],
            ['Leave Entitlements', 'Create Leave Entitlements', 'leave-entitlements.create'],
            ['Leave Entitlements', 'Edit Leave Entitlements', 'leave-entitlements.update'],

            // Leave Applications
            ['Leave Applications', 'View Leave Applications', 'leave-applications.view'],
            ['Leave Applications', 'Create Leave Applications', 'leave-applications.create'],
            ['Leave Applications', 'Edit Leave Applications', 'leave-applications.update'],
            ['Leave Applications', 'Cancel Leave Applications', 'leave-applications.cancel'],

            // Leave Approvals
            ['Leave Approvals', 'Approve Leave Applications', 'leave-applications.approve'],
            ['Leave Approvals', 'Reject Leave Applications', 'leave-applications.reject'],

            // Leave Payroll Review
            ['Leave Payroll Review', 'View Unpaid Leave for Payroll Review', 'leave-applications.payroll-review.view'],
            ['Leave Payroll Review', 'Review Unpaid Leave', 'leave-applications.payroll-review'],

            // Payroll
            ['Payroll', 'View Payroll', 'payroll.view'],
            ['Payroll', 'Calculate Payroll', 'payroll.calculate'],
            ['Payroll', 'Review Payroll', 'payroll.review'],
            ['Payroll', 'Approve Payroll', 'payroll.approve'],
            ['Payroll', 'Post Payroll', 'payroll.post'],
            ['Payroll', 'Lock Payroll', 'payroll.lock'],

            // Payslips
            ['Payslips', 'View Payslips', 'payslips.view'],
            ['Payslips', 'Generate Payslips', 'payslips.generate'],
            ['Payslips', 'Download Payslips', 'payslips.download'],
            ['Payslips', 'Email Payslips', 'payslips.email'],

            // Statutory
            ['Statutory', 'View Statutory', 'statutory.view'],
            ['Statutory', 'Manage Statutory Rules', 'statutory.manage'],
            ['Statutory', 'View Statutory Returns', 'statutory.returns'],

            // Reports
            ['Reports', 'View Reports', 'reports.view'],
            ['Reports', 'Export Reports', 'reports.export'],

            // Asset Management
            ['Asset Management', 'View Assets', 'assets.view'],
            ['Asset Management', 'Create Assets', 'assets.create'],
            ['Asset Management', 'Edit Assets', 'assets.edit'],
            ['Asset Management', 'Delete Assets', 'assets.delete'],
            ['Asset Management', 'Issue Assets', 'assets.issue'],
            ['Asset Management', 'Return Assets', 'assets.return'],
            ['Asset Management', 'Transfer Asset Custody', 'assets.transfer'],
            ['Asset Management', 'Move Assets Between Locations', 'assets.move-location'],
            ['Asset Management', 'Start Asset Maintenance', 'assets.maintenance.start'],
            ['Asset Management', 'Complete Asset Maintenance', 'assets.maintenance.complete'],
            ['Asset Management', 'Dispose Assets', 'assets.dispose'],

            // Settings
            ['Settings', 'View Settings', 'settings.view'],
            ['Settings', 'Manage Settings', 'settings.manage'],

            // Audit
            ['Audit', 'View Audit Trail', 'audit.view'],
        ];

        /*
         * Create or update permissions.
         */
        foreach ($permissions as [$module, $name, $slug]) {
            Permission::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'module' => $module,
                    'action' => Str::after($slug, '.'),
                    'description' => $name,
                    'is_system' => true,
                    'is_active' => true,
                ]
            );
        }

        /*
         * System roles.
         */
        $roles = [
            'super-admin' => [
                'name' => 'Super Administrator',
                'description' => 'Full system access across all payroll administration and configuration areas.',
                'is_system' => true,
            ],

            'company-admin' => [
                'name' => 'Company Administrator',
                'description' => 'Full access to the company payroll environment, excluding system-level administration.',
                'is_system' => true,
            ],

            'hr-manager' => [
                'name' => 'HR Manager',
                'description' => 'Manages employees, departments, positions, leave, asset custody and HR-related payroll information.',
                'is_system' => true,
            ],

            'payroll-admin' => [
                'name' => 'Payroll Administrator',
                'description' => 'Processes payroll and reviews approved unpaid leave for payroll consideration.',
                'is_system' => true,
            ],

            'finance-officer' => [
                'name' => 'Finance Officer',
                'description' => 'Access to payroll financial information, asset records, reports and statutory reporting.',
                'is_system' => true,
            ],

            'employee' => [
                'name' => 'Employee',
                'description' => 'Limited employee-facing access such as personal payslips and payroll information.',
                'is_system' => true,
            ],
        ];

        foreach ($roles as $slug => $roleData) {
            Role::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $roleData['name'],
                    'description' => $roleData['description'],
                    'is_system' => $roleData['is_system'],
                    'is_active' => true,
                ]
            );
        }

        /*
         * Super Administrator:
         * All active permissions.
         */
        $allPermissions = Permission::query()
            ->where('is_active', true)
            ->pluck('id')
            ->all();

        Role::where('slug', 'super-admin')
            ->first()
            ?->permissions()
            ->sync($allPermissions);

        /*
         * Company Administrator:
         * All permissions except Audit.
         */
        $companyAdminPermissions = Permission::query()
            ->whereNotIn('module', ['Audit'])
            ->where('is_active', true)
            ->pluck('id')
            ->all();

        Role::where('slug', 'company-admin')
            ->first()
            ?->permissions()
            ->sync($companyAdminPermissions);

        /*
         * HR Manager:
         * HR, leave and asset custody permissions.
         */
        $hrPermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('module', [
                'Dashboard',
                'Employees',
                'Departments',
                'Positions',
                'Salary Structures',
                'Allowances & Benefits',
                'Deductions',
                'Reports',
                'Leave Types',
                'Leave Entitlements',
                'Leave Applications',
                'Leave Approvals',
            ])
            ->pluck('id')
            ->all();

        $hrAssetPermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('slug', [
                'assets.view',
                'assets.issue',
                'assets.return',
                'assets.transfer',
            ])
            ->pluck('id')
            ->all();

        Role::where('slug', 'hr-manager')
            ->first()
            ?->permissions()
            ->sync(array_values(array_unique(array_merge(
                $hrPermissions,
                $hrAssetPermissions
            ))));

        /*
         * Payroll Administrator:
         * Payroll processing and payroll-related leave review.
         */
        $payrollPermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('module', [
                'Dashboard',
                'Payroll',
                'Payslips',
                'Employees',
                'Reports',
                'Statutory',
            ])
            ->pluck('id')
            ->all();

        $payrollLeavePermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('slug', [
                'leave-applications.view',
                'leave-applications.payroll-review.view',
                'leave-applications.payroll-review',
            ])
            ->pluck('id')
            ->all();

        Role::where('slug', 'payroll-admin')
            ->first()
            ?->permissions()
            ->sync(array_values(array_unique(array_merge(
                $payrollPermissions,
                $payrollLeavePermissions
            ))));

        /*
         * Finance Officer:
         * Financial, statutory, reporting and asset visibility.
         */
        $financePermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('module', [
                'Dashboard',
                'Payroll',
                'Payslips',
                'Reports',
                'Statutory',
            ])
            ->pluck('id')
            ->all();

        $financeAssetPermissions = Permission::query()
            ->where('is_active', true)
            ->where('slug', 'assets.view')
            ->pluck('id')
            ->all();

        Role::where('slug', 'finance-officer')
            ->first()
            ?->permissions()
            ->sync(array_values(array_unique(array_merge(
                $financePermissions,
                $financeAssetPermissions
            ))));

        /*
         * Employee:
         * Personal dashboard and payslip access only.
         */
        $employeePermissions = Permission::query()
            ->where('is_active', true)
            ->whereIn('slug', [
                'dashboard.view',
                'payslips.view',
                'payslips.download',
            ])
            ->pluck('id')
            ->all();

        Role::where('slug', 'employee')
            ->first()
            ?->permissions()
            ->sync($employeePermissions);

        /*
         * Clear Spatie permission cache if available.
         */
        $permissionRegistrar = 'Spatie\\Permission\\PermissionRegistrar';

        if (class_exists($permissionRegistrar)) {
            app($permissionRegistrar)->forgetCachedPermissions();
        }
    }
}
