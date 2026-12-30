<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    public function run()
    {
        $permissions = [

            // DASHBOARD
            ['module' => 'Dashboard', 'code' => 'dashboard.view', 'name' => 'View Dashboard'],

            // LANDLORDS
            ['module' => 'Landlords', 'code' => 'landlords.view', 'name' => 'View Landlords'],
            ['module' => 'Landlords', 'code' => 'landlords.create', 'name' => 'Create Landlord'],
            ['module' => 'Landlords', 'code' => 'landlords.update', 'name' => 'Alter Landlord'],
            ['module' => 'Landlords', 'code' => 'landlords.delete', 'name' => 'Delete Landlord'],

            // PROPERTIES
            ['module' => 'Properties', 'code' => 'properties.view', 'name' => 'View Properties'],
            ['module' => 'Properties', 'code' => 'properties.create', 'name' => 'Create Property'],
            ['module' => 'Properties', 'code' => 'properties.update', 'name' => 'Alter Property'],
            ['module' => 'Properties', 'code' => 'properties.delete', 'name' => 'Delete Property'],

            // UNITS
            ['module' => 'Units', 'code' => 'units.view', 'name' => 'View Units'],
            ['module' => 'Units', 'code' => 'units.create', 'name' => 'Create Unit'],
            ['module' => 'Units', 'code' => 'units.update', 'name' => 'Alter Unit'],
            ['module' => 'Units', 'code' => 'units.delete', 'name' => 'Delete Unit'],
            ['module' => 'Units', 'code' => 'units.change_status', 'name' => 'Change Unit Status'],

            // TENANTS
            ['module' => 'Tenants', 'code' => 'tenants.view', 'name' => 'View Tenants'],
            ['module' => 'Tenants', 'code' => 'tenants.create', 'name' => 'Create Tenant'],
            ['module' => 'Tenants', 'code' => 'tenants.update', 'name' => 'Alter Tenant'],
            ['module' => 'Tenants', 'code' => 'tenants.delete', 'name' => 'Delete Tenant'],
            ['module' => 'Tenants', 'code' => 'tenants.vacate', 'name' => 'Vacate Tenant'],
            ['module' => 'Tenants', 'code' => 'tenants.consolidate', 'name' => 'Consolidate Tenant Profiles'],

            // TENANCIES
            ['module' => 'Tenancies', 'code' => 'tenancies.view', 'name' => 'View Tenancies'],
            ['module' => 'Tenancies', 'code' => 'tenancies.create', 'name' => 'Create Tenancy'],
            ['module' => 'Tenancies', 'code' => 'tenancies.update', 'name' => 'Alter Tenancy'],
            ['module' => 'Tenancies', 'code' => 'tenancies.terminate', 'name' => 'Terminate Tenancy'],
            ['module' => 'Tenancies', 'code' => 'tenancies.renew', 'name' => 'Renew Tenancy'],

            // INVOICES
            ['module' => 'Invoices', 'code' => 'invoices.view', 'name' => 'View Invoices'],
            ['module' => 'Invoices', 'code' => 'invoices.create', 'name' => 'Create Invoice'],
            ['module' => 'Invoices', 'code' => 'invoices.update', 'name' => 'Alter Invoice'],
            ['module' => 'Invoices', 'code' => 'invoices.delete', 'name' => 'Delete Invoice'],
            ['module' => 'Invoices', 'code' => 'invoices.issue', 'name' => 'Issue Invoice'],
            ['module' => 'Invoices', 'code' => 'invoices.settle', 'name' => 'Settle Invoice'],
            ['module' => 'Invoices', 'code' => 'invoices.void', 'name' => 'Void Invoice'],

            // RENT STATEMENTS
            ['module' => 'Statements', 'code' => 'statements.view', 'name' => 'View Statements'],
            ['module' => 'Statements', 'code' => 'statements.generate', 'name' => 'Generate Monthly Statements'],
            ['module' => 'Statements', 'code' => 'statements.update', 'name' => 'Alter Statements'],
            ['module' => 'Statements', 'code' => 'statements.export', 'name' => 'Export Statements'],

            // PAYMENTS
            ['module' => 'Payments', 'code' => 'payments.view', 'name' => 'View Payments'],
            ['module' => 'Payments', 'code' => 'payments.create', 'name' => 'Record Payment'],
            ['module' => 'Payments', 'code' => 'payments.update', 'name' => 'Alter Payment'],
            ['module' => 'Payments', 'code' => 'payments.reverse', 'name' => 'Reverse Payment'],
            ['module' => 'Payments', 'code' => 'payments.reconcile', 'name' => 'Reconcile Payments'],
            ['module' => 'Payments', 'code' => 'payments.receipt', 'name' => 'Generate Payment Receipt'],

            // EXPENSES
            ['module' => 'Expenses', 'code' => 'expenses.view', 'name' => 'View Expenses'],
            ['module' => 'Expenses', 'code' => 'expenses.create', 'name' => 'Create Expense'],
            ['module' => 'Expenses', 'code' => 'expenses.update', 'name' => 'Alter Expense'],
            ['module' => 'Expenses', 'code' => 'expenses.delete', 'name' => 'Delete Expense'],
            ['module' => 'Expenses', 'code' => 'expenses.approve', 'name' => 'Approve Expenses'],

            // REPORTS
            ['module' => 'Reports', 'code' => 'reports.view', 'name' => 'View Reports'],
            ['module' => 'Reports', 'code' => 'reports.generate', 'name' => 'Generate Reports'],
            ['module' => 'Reports', 'code' => 'reports.export', 'name' => 'Export Reports'],

            // SMS AND COMMUNICATIONS
            ['module' => 'Communications', 'code' => 'sms.view', 'name' => 'View SMS History'],
            ['module' => 'Communications', 'code' => 'sms.send', 'name' => 'Send SMS'],
            ['module' => 'Communications', 'code' => 'sms.bulk_send', 'name' => 'Send Bulk SMS'],
            ['module' => 'Communications', 'code' => 'sms.manage_templates', 'name' => 'Manage SMS Templates'],

            // USERS
            ['module' => 'Users', 'code' => 'users.view', 'name' => 'View Users'],
            ['module' => 'Users', 'code' => 'users.create', 'name' => 'Create Users'],
            ['module' => 'Users', 'code' => 'users.update', 'name' => 'Alter Users'],
            ['module' => 'Users', 'code' => 'users.delete', 'name' => 'Delete Users'],
            ['module' => 'Users', 'code' => 'users.activate', 'name' => 'Activate Users'],
            ['module' => 'Users', 'code' => 'users.deactivate', 'name' => 'Deactivate Users'],
            ['module' => 'Users', 'code' => 'users.reset_password', 'name' => 'Reset User Password'],

            // PERMISSIONS
            ['module' => 'Permissions', 'code' => 'permissions.view', 'name' => 'View Permissions'],
            ['module' => 'Permissions', 'code' => 'permissions.assign', 'name' => 'Assign Permissions'],
            ['module' => 'Permissions', 'code' => 'permissions.revoke', 'name' => 'Revoke Permissions'],

            // ACTIVITY LOGS
            ['module' => 'Activity Logs', 'code' => 'activity.view', 'name' => 'View Activity Logs'],

            // SYSTEM SETTINGS
            ['module' => 'Settings', 'code' => 'settings.view', 'name' => 'View System Settings'],
            ['module' => 'Settings', 'code' => 'settings.update', 'name' => 'Alter System Settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['code' => $permission['code']],
                [
                    'module' => $permission['module'],
                    'name' => $permission['name'],
                ]
            );
        }
    }
}