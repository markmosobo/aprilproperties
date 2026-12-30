<?php

namespace App\Services;

use App\Models\User;
use App\Models\Permission;
use App\Models\UserPermission;
use Illuminate\Support\Facades\DB;

class UserPermissionService
{
    /**
     * Default permissions for each non-admin role.
     *
     * Anything not listed here is disabled by default.
     */
    private const DEFAULT_PERMISSIONS = [

        /*
        |--------------------------------------------------------------------------
        | SUPPORT
        |--------------------------------------------------------------------------
        | Technical and operational support.
        | No financial modifications or permission administration.
        */
        'support' => [
            'dashboard.view',

            'landlords.view',
            'properties.view',
            'units.view',
            'tenants.view',
            'tenancies.view',

            'invoices.view',
            'statements.view',
            'payments.view',
            'expenses.view',

            'reports.view',

            'users.view',
            'activity.view',

            'sms.view',
        ],

        /*
        |--------------------------------------------------------------------------
        | AUDITOR
        |--------------------------------------------------------------------------
        | Read-only access to business and financial information.
        */
        'auditor' => [
            'dashboard.view',

            'landlords.view',
            'properties.view',
            'units.view',
            'tenants.view',
            'tenancies.view',

            'invoices.view',
            'statements.view',
            'statements.export',

            'payments.view',
            'expenses.view',

            'reports.view',
            'reports.generate',
            'reports.export',

            'activity.view',
        ],

        /*
        |--------------------------------------------------------------------------
        | STAFF
        |--------------------------------------------------------------------------
        | Day-to-day property operations, tenant invoicing and receipting.
        */
        'staff' => [
            'dashboard.view',

            'landlords.view',
            'properties.view',
            'properties.create',
            'properties.update',

            'units.view',
            'units.create',
            'units.update',
            'units.change_status',

            'tenants.view',
            'tenants.create',
            'tenants.update',
            'tenants.vacate',

            'tenancies.view',
            'tenancies.create',
            'tenancies.update',
            'tenancies.renew',

            'invoices.view',
            'invoices.create',
            'invoices.update',
            'invoices.issue',
            'invoices.settle',

            'statements.view',
            'statements.generate',

            'payments.view',
            'payments.create',
            'payments.update',
            'payments.receipt',

            'expenses.view',
            'expenses.create',

            'sms.view',
            'sms.send',
        ],
    ];

    /**
     * Check whether a user is a System Admin.
     */
    public function isAdmin(User $user): bool
    {
        return strtolower(
            trim($user->role?->slug ?? '')
        ) === 'admin';
    }

    /**
     * Get the user's role slug.
     */
    public function getRoleSlug(User $user): ?string
    {
        return $user->role?->slug;
    }

    /**
     * Get the default permission codes for a role.
     */
    public function getDefaultPermissions(string $roleSlug): array
    {
        return self::DEFAULT_PERMISSIONS[$roleSlug] ?? [
            'dashboard.view',
        ];
    }

    /**
     * Generate missing permissions for a user.
     *
     * Existing non-admin permission settings are preserved.
     * Admin users receive all permissions enabled.
     */
    public function sync(User $user): void
    {
        DB::transaction(function () use ($user) {

            $user->loadMissing('role');

            $isAdmin = $this->isAdmin($user);

            $allowedPermissions = $this->getDefaultPermissions(
                $this->getRoleSlug($user) ?? ''
            );

            $permissions = Permission::all();

            foreach ($permissions as $permission) {

                $status = $isAdmin
                    ? 1
                    : (
                        in_array(
                            $permission->code,
                            $allowedPermissions,
                            true
                        ) ? 1 : 0
                    );

                $record = UserPermission::firstOrNew([
                    'user_id' => $user->id,
                    'permission_id' => $permission->id,
                ]);

                /*
                 * Admins always receive full access.
                 *
                 * For non-admins, only generate missing records.
                 * Never overwrite individually configured access.
                 */
                if ($isAdmin || !$record->exists) {
                    $record->status = $status;
                    $record->save();
                }
            }
        });
    }

    /**
     * Reset a user's permissions to their role defaults.
     *
     * Use deliberately when an administrator changes a user's role
     * or explicitly requests a permissions reset.
     */
    public function resetToRoleDefaults(User $user): void
    {
        DB::transaction(function () use ($user) {

            $user->loadMissing('role');

            $isAdmin = $this->isAdmin($user);

            $allowedPermissions = $this->getDefaultPermissions(
                $this->getRoleSlug($user) ?? ''
            );

            foreach (Permission::all() as $permission) {

                $status = $isAdmin
                    ? 1
                    : (
                        in_array(
                            $permission->code,
                            $allowedPermissions,
                            true
                        ) ? 1 : 0
                    );

                UserPermission::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'permission_id' => $permission->id,
                    ],
                    [
                        'status' => $status,
                    ]
                );
            }
        });
    }

    /**
     * Check whether a user has a particular permission.
     */
    public function hasPermission(
        User $user,
        string $permissionCode
    ): bool {

        // System Admin bypasses individual permission checks.
        if ($this->isAdmin($user)) {
            return true;
        }

        return $user->permissions()
            ->where('permissions.code', $permissionCode)
            ->wherePivot('status', 1)
            ->exists();
    }
}
