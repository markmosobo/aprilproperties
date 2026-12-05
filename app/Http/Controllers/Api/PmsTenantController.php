<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Models\PmsTenant;
use App\Models\PmsUnit;
use App\Models\PmsTenancy;
use App\Models\PmsStatement;

class PmsTenantController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Resolve tenant identity
    |--------------------------------------------------------------------------
    |
    | If an ID number belongs to a consolidated profile, return its master
    | profile. Never create a new tenancy against an absorbed profile.
    |
    */

private function findPrimaryTenantByIdNumber($idNumber)
{
    $idNumber = trim($idNumber);

    if ($idNumber === '') {
        return null;
    }

    $matches = PmsTenant::where('id_number', $idNumber)
        ->lockForUpdate()
        ->get();

    if ($matches->isEmpty()) {
        return null;
    }

    $masterIds = collect();

    foreach ($matches as $profile) {

        $current = $profile;
        $visited = [];

        while ($current->consolidated_into_tenant_id !== null) {

            if (in_array($current->id, $visited, true)) {
                throw ValidationException::withMessages([
                    'id_number' => [
                        'A consolidation loop was detected in the tenant records. Please resolve the tenant profiles first.'
                    ],
                ]);
            }

            $visited[] = $current->id;

            $current = PmsTenant::whereKey(
                $current->consolidated_into_tenant_id
            )
                ->lockForUpdate()
                ->first();

            if (!$current) {
                throw ValidationException::withMessages([
                    'id_number' => [
                        'A tenant profile points to a missing master profile. Please resolve the consolidation records first.'
                    ],
                ]);
            }
        }

        $masterIds->push($current->id);
    }

    $masterIds = $masterIds->unique()->values();

    if ($masterIds->count() > 1) {
        throw ValidationException::withMessages([
            'id_number' => [
                'This ID number is associated with multiple primary tenant profiles. Please resolve the duplicate records first.'
            ],
        ]);
    }

    return PmsTenant::whereKey($masterIds->first())
        ->lockForUpdate()
        ->firstOrFail();
}


    /*
    |--------------------------------------------------------------------------
    | Register tenant and create tenancy
    |--------------------------------------------------------------------------
    */

public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'middle_name' => 'nullable|string|max:300',
        'last_name' => 'nullable|string|max:255',
        'id_number' => 'nullable|string|max:30',
        'email_address' => 'nullable|email|max:255',
        'phone_number' => 'nullable|string|max:20',
        'pms_property_id' => 'required|exists:pms_properties,id',
        'pms_unit_id' => 'required|exists:pms_units,id',
        'start_date' => 'nullable|date',
    ]);

    $tenant = DB::transaction(function () use ($validated) {

        $unit = PmsUnit::where('id', $validated['pms_unit_id'])
            ->lockForUpdate()
            ->firstOrFail();

        // 1. Verify property ownership
        if ($unit->pms_property_id != $validated['pms_property_id']) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'The selected unit does not belong to the selected property.'
                ],
            ]);
        }

        // 2. Verify unit pricing configuration
        if (
            $unit->monthly_rent === null ||
            $unit->deposit === null ||
            !is_numeric($unit->monthly_rent) ||
            !is_numeric($unit->deposit) ||
            (float) $unit->monthly_rent <= 0 ||
            (float) $unit->deposit <= 0
        ) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'This unit cannot be occupied because its monthly rent and security deposit have not been properly configured. Please update the unit pricing first.'
                ],
            ]);
        }

        // 3. Verify unit availability
        if ($unit->status != 0) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'This unit is no longer available.'
                ],
            ]);
        }

        // 4. Resolve existing tenant identity
        $tenant = null;

        if (!empty($validated['id_number'])) {
            $tenant = $this->findPrimaryTenantByIdNumber(
                $validated['id_number']
            );
        }

        if ($tenant) {

            $existingTenancy = PmsTenancy::where(
                'pms_tenant_id',
                $tenant->id
            )
                ->where('pms_unit_id', $unit->id)
                ->where('status', 1)
                ->exists();

            if ($existingTenancy) {
                throw ValidationException::withMessages([
                    'pms_unit_id' => [
                        'This tenant already has an active tenancy in the selected unit.'
                    ],
                ]);
            }

            $contactUpdates = [];

            if (!empty($validated['email_address'])) {
                $contactUpdates['email_address'] =
                    $validated['email_address'];
            }

            if (!empty($validated['phone_number'])) {
                $contactUpdates['phone_number'] =
                    $validated['phone_number'];
            }

            if ($contactUpdates) {
                $tenant->update($contactUpdates);
            }

        } else {

            $tenant = PmsTenant::create([
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'] ?? null,
                'id_number' => $validated['id_number'] ?? null,
                'email_address' => $validated['email_address'] ?? null,
                'phone_number' => $validated['phone_number'] ?? null,
                'pms_property_id' => $validated['pms_property_id'],
                'pms_unit_id' => $validated['pms_unit_id'],
                'status' => 1,
            ]);
        }

        // 5. Create tenancy using configured unit pricing
        PmsTenancy::create([
            'pms_tenant_id' => $tenant->id,
            'pms_property_id' => $validated['pms_property_id'],
            'pms_unit_id' => $unit->id,
            'start_date' => $validated['start_date']
                ?? now()->toDateString(),
            'monthly_rent' => $unit->monthly_rent,
            'deposit' => $unit->deposit,
            'status' => 1,
        ]);

        // 6. Update legacy tenant fields
        $tenant->update([
            'pms_property_id' => $validated['pms_property_id'],
            'pms_unit_id' => $unit->id,
            'status' => 1,
            'vacated_at' => null,
        ]);

        // 7. Mark unit as occupied
        $unit->update(['status' => 1]);

        return $tenant->fresh();
    });

    return response()->json([
        'status' => true,
        'message' => 'Tenant and tenancy registered successfully!',
        'tenant' => $tenant,
    ], 201);
}


    /*
    |--------------------------------------------------------------------------
    | Retrieve tenant profile
    |--------------------------------------------------------------------------
    */

    public function single(Request $request, $id)
    {
        $requestedTenant = PmsTenant::findOrFail($id);

        // If the requested profile was consolidated, resolve its master.
        $tenantId = $requestedTenant->consolidated_into_tenant_id
            ?: $requestedTenant->id;

        $tenant = PmsTenant::with([
            'unit',
            'property',
            'tenancies.property',
            'tenancies.unit',
            'consolidatedProfiles',
        ])->findOrFail($tenantId);

        return response()->json([
            'status' => true,
            'message' => 'Tenant retrieved successfully.',
            'tenant' => $tenant,
            'requested_profile_id' => (int) $id,
            'was_consolidated' => $requestedTenant->id != $tenant->id,
        ], 200);
    }


    /*
    |--------------------------------------------------------------------------
    | Update tenant profile
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $tenant = PmsTenant::findOrFail($id);

        // Absorbed profiles must not be edited independently.
        if ($tenant->consolidated_into_tenant_id !== null) {
            throw ValidationException::withMessages([
                'tenant' => [
                    'This profile has been consolidated into another tenant. Please update the primary profile instead.'
                ],
            ]);
        }

        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'middle_name' => 'nullable|string|max:300',
            'last_name' => 'nullable|string|max:255',

            'id_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:30',
                Rule::unique('pms_tenants', 'id_number')
                    ->where(function ($query) {
                        $query->whereNull('consolidated_into_tenant_id');
                    })
                    ->ignore($tenant->id),
            ],

            'email_address' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $tenant->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Tenant updated successfully!',
            'tenant' => $tenant->fresh(),
        ], 200);
    }


    /*
    |--------------------------------------------------------------------------
    | Delete tenant profile
    |--------------------------------------------------------------------------
    */

    public function destroy(Request $request, $id)
    {
        $tenant = PmsTenant::with('tenancies')->findOrFail($id);

        if ($tenant->tenancies()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'This tenant has tenancy history and cannot be deleted. Archive or consolidate the profile instead.',
            ], 422);
        }

        return response()->json([
            'status' => false,
            'message' => 'Physical tenant deletion is disabled. Please contact an administrator.',
        ], 403);
    }


    /*
    |--------------------------------------------------------------------------
    | Vacate tenant
    |--------------------------------------------------------------------------
    */

    public function vacate(Request $request, $id)
    {
        DB::transaction(function () use ($id) {

            $tenant = PmsTenant::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Resolve absorbed profiles to their primary profile.
            if ($tenant->consolidated_into_tenant_id !== null) {
                $tenant = PmsTenant::whereKey(
                    $tenant->consolidated_into_tenant_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $activeTenancies = PmsTenancy::where(
                'pms_tenant_id',
                $tenant->id
            )
                ->where('status', 1)
                ->lockForUpdate()
                ->get();

            if ($activeTenancies->count() !== 1) {
                throw ValidationException::withMessages([
                    'tenancy' => [
                        $activeTenancies->isEmpty()
                            ? 'This tenant has no active tenancy.'
                            : 'This tenant has multiple active tenancies. Select the specific tenancy to vacate.'
                    ],
                ]);
            }

            $tenancy = $activeTenancies->first();

            $unit = PmsUnit::where('id', $tenancy->pms_unit_id)
                ->lockForUpdate()
                ->firstOrFail();

            $tenancy->update([
                'status' => 0,
                'end_date' => now()->toDateString(),
            ]);

            $otherActiveTenancies = PmsTenancy::where(
                'pms_unit_id',
                $unit->id
            )
                ->where('status', 1)
                ->exists();

            if (!$otherActiveTenancies) {
                $unit->update(['status' => 0]);
            }

            $tenantHasOtherActiveTenancies = PmsTenancy::where(
                'pms_tenant_id',
                $tenant->id
            )
                ->where('status', 1)
                ->exists();

            if (!$tenantHasOtherActiveTenancies) {
                $tenant->update([
                    'status' => 0,
                    'vacated_at' => now(),
                ]);
            } else {
                $tenant->update([
                    'status' => 1,
                    'vacated_at' => null,
                ]);
            }
        });

        return response()->json([
            'status' => true,
            'message' => 'Tenancy closed successfully!',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Review tenant harmonisation
    |--------------------------------------------------------------------------
    */

    public function reviewHarmonisation(Request $request)
    {
        $validated = $request->validate([
            'tenant_ids' => 'required|array|min:2',
            'tenant_ids.*' => 'required|integer|distinct|exists:pms_tenants,id',
            'master_tenant_id' => 'required|integer|exists:pms_tenants,id',
        ]);

        $tenantIds = array_map('intval', $validated['tenant_ids']);
        $masterTenantId = (int) $validated['master_tenant_id'];

        if (!in_array($masterTenantId, $tenantIds, true)) {
            throw ValidationException::withMessages([
                'master_tenant_id' => [
                    'The master tenant must be one of the selected tenant profiles.'
                ],
            ]);
        }

        $tenants = PmsTenant::with([
            'property',
            'unit',
            'tenancies' => function ($query) {
                $query->with(['property', 'unit'])
                    ->orderBy('start_date');
            },
        ])
            ->whereIn('id', $tenantIds)
            ->orderBy('id')
            ->get();

        if ($tenants->count() !== count($tenantIds)) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'One or more selected tenant profiles could not be found.'
                ],
            ]);
        }

        // Only primary profiles can participate in a new consolidation.
        if ($tenants->contains(function ($tenant) {
            return $tenant->consolidated_into_tenant_id !== null;
        })) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'One or more selected profiles have already been consolidated. Select their primary profiles instead.'
                ],
            ]);
        }

        $statements = PmsStatement::with([
            'tenancy.property',
            'tenancy.unit',
            'property',
            'unit',
        ])
            ->whereIn('pms_tenant_id', $tenantIds)
            ->orderBy('created_at')
            ->get();

        $profiles = $tenants->map(function ($tenant) use ($statements) {

            $tenantStatements = $statements
                ->where('pms_tenant_id', $tenant->id)
                ->values();

            $tenancies = $tenant->tenancies->map(function ($tenancy) use ($tenantStatements) {

                $tenancyStatements = $tenantStatements
                    ->where('pms_tenancy_id', $tenancy->id)
                    ->values();

                return [
                    'id' => $tenancy->id,
                    'property' => $tenancy->property,
                    'unit' => $tenancy->unit,
                    'start_date' => $tenancy->start_date,
                    'end_date' => $tenancy->end_date,
                    'monthly_rent' => $tenancy->monthly_rent,
                    'deposit' => $tenancy->deposit,
                    'status' => $tenancy->status,
                    'statements_count' => $tenancyStatements->count(),
                    'statements' => $tenancyStatements,
                ];
            });

            return [
                'id' => $tenant->id,
                'first_name' => $tenant->first_name,
                'middle_name' => $tenant->middle_name,
                'last_name' => $tenant->last_name,
                'id_number' => $tenant->id_number,
                'phone_number' => $tenant->phone_number,
                'email_address' => $tenant->email_address,
                'status' => $tenant->status,
                'vacated_at' => $tenant->vacated_at,

                'tenancies_count' => $tenancies->count(),
                'active_tenancies_count' => $tenancies->where('status', 1)->count(),
                'previous_tenancies_count' => $tenancies->where('status', '!=', 1)->count(),

                'statements_count' => $tenantStatements->count(),
                'linked_statements_count' => $tenantStatements
                    ->whereNotNull('pms_tenancy_id')->count(),
                'unlinked_statements_count' => $tenantStatements
                    ->whereNull('pms_tenancy_id')->count(),

                'total_invoiced' => (float) $tenantStatements->sum('total'),
                'total_paid' => (float) $tenantStatements->sum('paid'),
                'total_balance' => (float) $tenantStatements->sum('balance'),

                'tenancies' => $tenancies,
                'statements' => $tenantStatements,
            ];
        });

        // Identify selected profiles with multiple active tenancies
        // assigned to the same unit.
        $activeTenancies = $tenants
            ->flatMap(function ($tenant) {
                return $tenant->tenancies
                    ->where('status', 1)
                    ->map(function ($tenancy) use ($tenant) {
                        return [
                            'tenant_id' => $tenant->id,
                            'tenant_name' => trim(
                                $tenant->first_name . ' ' .
                                $tenant->middle_name . ' ' .
                                $tenant->last_name
                            ),
                            'tenancy_id' => $tenancy->id,
                            'pms_unit_id' => $tenancy->pms_unit_id,
                            'pms_property_id' => $tenancy->pms_property_id,
                        ];
                    });
            });

        $unitConflicts = $activeTenancies
            ->groupBy('pms_unit_id')
            ->filter(function ($records) {
                return $records->count() > 1;
            })
            ->values();

        return response()->json([
            'status' => true,
            'message' => 'Tenant harmonisation review loaded successfully.',
            'master_tenant_id' => $masterTenantId,
            'profiles' => $profiles,
            'summary' => [
                'profiles_count' => $profiles->count(),
                'tenancies_count' => $profiles->sum('tenancies_count'),
                'active_tenancies_count' => $profiles->sum('active_tenancies_count'),
                'previous_tenancies_count' => $profiles->sum('previous_tenancies_count'),
                'statements_count' => $profiles->sum('statements_count'),
                'unlinked_statements_count' => $profiles->sum('unlinked_statements_count'),
                'total_invoiced' => (float) $profiles->sum('total_invoiced'),
                'total_paid' => (float) $profiles->sum('total_paid'),
                'total_balance' => (float) $profiles->sum('total_balance'),
                'unit_conflicts_count' => $unitConflicts->count(),
            ],
            'unit_conflicts' => $unitConflicts,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Consolidate tenant profiles
    |--------------------------------------------------------------------------
    */

    public function consolidateHarmonisation(Request $request)
    {
        $validated = $request->validate([
            'tenant_ids' => 'required|array|min:2',
            'tenant_ids.*' => 'required|integer|distinct|exists:pms_tenants,id',
            'master_tenant_id' => 'required|integer|exists:pms_tenants,id',
        ]);

        $tenantIds = collect($validated['tenant_ids'])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $masterId = (int) $validated['master_tenant_id'];

        if (!$tenantIds->contains($masterId)) {
            throw ValidationException::withMessages([
                'master_tenant_id' => [
                    'The master profile must be part of the selected profiles.'
                ],
            ]);
        }

        $duplicateIds = $tenantIds
            ->reject(fn ($id) => $id === $masterId)
            ->values()
            ->all();

        if (empty($duplicateIds)) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'Select at least one profile to consolidate into the master.'
                ],
            ]);
        }

        return DB::transaction(function () use (
            $tenantIds,
            $masterId,
            $duplicateIds
        ) {

            // Lock all selected profiles.
            $profiles = PmsTenant::whereIn('id', $tenantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($profiles->count() !== $tenantIds->count()) {
                throw ValidationException::withMessages([
                    'tenant_ids' => [
                        'One or more tenant profiles could not be found.'
                    ],
                ]);
            }

            $master = $profiles->firstWhere('id', $masterId);

            if ($master->consolidated_into_tenant_id !== null) {
                throw ValidationException::withMessages([
                    'master_tenant_id' => [
                        'The selected master profile has already been consolidated.'
                    ],
                ]);
            }

            foreach ($profiles as $profile) {
                if (
                    $profile->id !== $masterId &&
                    $profile->consolidated_into_tenant_id !== null
                ) {
                    throw ValidationException::withMessages([
                        'tenant_ids' => [
                            "Tenant profile {$profile->id} has already been consolidated."
                        ],
                    ]);
                }
            }

            // Lock all selected tenancy records.
            $tenancies = PmsTenancy::whereIn('pms_tenant_id', $tenantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $activeTenancies = $tenancies->where('status', 1);

            // Check conflicts within the selected profiles.
            $conflicts = $activeTenancies
                ->groupBy('pms_unit_id')
                ->filter(fn ($group) => $group->count() > 1);

            if ($conflicts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'tenant_ids' => [
                        'Consolidation blocked: multiple active tenancy records exist for the same unit among the selected profiles. Resolve these conflicts first.'
                    ],
                ]);
            }

            // Also check active tenancies owned by profiles outside
            // the selected group.
            $affectedUnitIds = $activeTenancies
                ->pluck('pms_unit_id')
                ->unique()
                ->values();

            if ($affectedUnitIds->isNotEmpty()) {

                $externalConflict = PmsTenancy::whereIn(
                    'pms_unit_id',
                    $affectedUnitIds
                )
                    ->where('status', 1)
                    ->whereNotIn('pms_tenant_id', $tenantIds)
                    ->lockForUpdate()
                    ->exists();

                if ($externalConflict) {
                    throw ValidationException::withMessages([
                        'tenant_ids' => [
                            'Consolidation blocked: at least one affected unit has another active tenancy belonging to a profile outside this selection. Resolve the occupancy conflict first.'
                        ],
                    ]);
                }
            }

            $tenancyIds = $tenancies->pluck('id')->all();

            // Reassign tenancy ownership, preserving tenancy details.
            if (!empty($tenancyIds)) {
                PmsTenancy::whereIn('id', $tenancyIds)
                    ->update([
                        'pms_tenant_id' => $masterId,
                        'updated_at' => now(),
                    ]);
            }

            // Reassign statements by tenant profile or tenancy.
            // Preserve the original pms_tenancy_id association.
            $statementsReassigned = PmsStatement::where(
                function ($query) use ($tenantIds, $tenancyIds) {

                    $query->whereIn('pms_tenant_id', $tenantIds);

                    if (!empty($tenancyIds)) {
                        $query->orWhereIn('pms_tenancy_id', $tenancyIds);
                    }
                }
            )->update([
                'pms_tenant_id' => $masterId,
                'updated_at' => now(),
            ]);

            // Retain absorbed profiles as historical records.
            PmsTenant::whereIn('id', $duplicateIds)
                ->update([
                    'consolidated_into_tenant_id' => $masterId,
                    'consolidated_at' => now(),
                    'updated_at' => now(),
                ]);

            // The tenancy table remains authoritative.
            // Refresh the master's legacy display fields.
            $latestActiveTenancy = PmsTenancy::where(
                'pms_tenant_id',
                $masterId
            )
                ->where('status', 1)
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->first();

            if ($latestActiveTenancy) {

                $master->pms_property_id =
                    $latestActiveTenancy->pms_property_id;

                $master->pms_unit_id =
                    $latestActiveTenancy->pms_unit_id;

                $master->status = 1;
                $master->vacated_at = null;

            } else {

                $master->status = 0;
                $master->vacated_at = now();
            }

            $master->save();

            return response()->json([
                'message' => 'Tenant profiles consolidated successfully.',
                'master_tenant_id' => $masterId,
                'consolidated_profile_ids' => $duplicateIds,
                'tenancies_reassigned' => count($tenancyIds),
                'statements_reassigned' => $statementsReassigned,
            ]);
        });
    }   
}
