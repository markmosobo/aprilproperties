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
            'monthly_rent' => 'nullable|numeric|min:0',
            'deposit' => 'nullable|numeric|min:0',
        ]);

        $tenant = DB::transaction(function () use ($validated) {

            $unit = PmsUnit::where('id', $validated['pms_unit_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($unit->pms_property_id != $validated['pms_property_id']) {
                throw ValidationException::withMessages([
                    'pms_unit_id' => [
                        'The selected unit does not belong to the selected property.'
                    ],
                ]);
            }

            if ($unit->status != 0) {
                throw ValidationException::withMessages([
                    'pms_unit_id' => [
                        'This unit is no longer available.'
                    ],
                ]);
            }

            // Find an existing profile using the supplied ID number.
            $tenant = null;

            if (!empty($validated['id_number'])) {
                $tenant = PmsTenant::where(
                    'id_number',
                    $validated['id_number']
                )->lockForUpdate()->first();
            }

            if ($tenant) {

                // Prevent the same person being registered twice
                // for the same currently occupied unit.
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

                // Preserve existing identity information.
                // Only refresh contact fields when supplied.
                $contactUpdates = [];

                if (!empty($validated['email_address'])) {
                    $contactUpdates['email_address'] = $validated['email_address'];
                }

                if (!empty($validated['phone_number'])) {
                    $contactUpdates['phone_number'] = $validated['phone_number'];
                }

                if ($contactUpdates) {
                    $tenant->update($contactUpdates);
                }

            } else {

                // Create a new tenant profile.
                $tenant = PmsTenant::create([
                    'first_name' => $validated['first_name'],
                    'middle_name' => $validated['middle_name'] ?? null,
                    'last_name' => $validated['last_name'] ?? null,
                    'id_number' => $validated['id_number'] ?? null,
                    'email_address' => $validated['email_address'] ?? null,
                    'phone_number' => $validated['phone_number'] ?? null,

                    // Legacy compatibility fields.
                    'pms_property_id' => $validated['pms_property_id'],
                    'pms_unit_id' => $validated['pms_unit_id'],
                    'status' => 1,
                ]);
            }

            // Create a new occupancy episode.
            PmsTenancy::create([
                'pms_tenant_id' => $tenant->id,
                'pms_property_id' => $validated['pms_property_id'],
                'pms_unit_id' => $validated['pms_unit_id'],
                'start_date' => $validated['start_date'] ?? now()->toDateString(),
                'monthly_rent' => $validated['monthly_rent'] ?? 0,
                'deposit' => $validated['deposit'] ?? 0,
                'status' => 1,
            ]);

            // Update legacy profile fields for compatibility.
            $tenant->update([
                'pms_property_id' => $validated['pms_property_id'],
                'pms_unit_id' => $validated['pms_unit_id'],
                'status' => 1,
                'vacated_at' => null,
            ]);

            $unit->update(['status' => 1]);

            return $tenant->fresh();
        });

        return response()->json([
            'status' => true,
            'message' => 'Tenant and tenancy registered successfully!',
            'tenant' => $tenant,
        ], 201);
    }

    public function single(Request $request, $id)
    {
        $tenant = PmsTenant::with([
            'unit',
            'property',
            'tenancies.property',
            'tenancies.unit',
        ])->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Tenant retrieved successfully.',
            'tenant' => $tenant,
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'middle_name' => 'nullable|string|max:300',
            'last_name' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:30',
            'email_address' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:20',
        ]);

        $tenant = PmsTenant::findOrFail($id);

        $tenant->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Tenant updated successfully!',
            'tenant' => $tenant->fresh(),
        ], 200);
    }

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

    public function vacate(Request $request, $id)
    {
        DB::transaction(function () use ($id) {

            $tenant = PmsTenant::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $activeTenancies = PmsTenancy::where('pms_tenant_id', $tenant->id)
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
                'tenant_ids' => ['One or more selected tenant profiles could not be found.'],
            ]);
        }

        // Retrieve every statement attached to the selected tenant profiles,
        // including older statements that have not been linked to a tenancy.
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

        // Flag any unit with more than one active tenancy among the selected profiles.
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
                'master_tenant_id' => 'The master profile must be part of the selected profiles.',
            ]);
        }

        $duplicateIds = $tenantIds
            ->reject(fn ($id) => $id === $masterId)
            ->values()
            ->all();

        if (empty($duplicateIds)) {
            throw ValidationException::withMessages([
                'tenant_ids' => 'Select at least one profile to consolidate into the master.',
            ]);
        }

        return DB::transaction(function () use ($tenantIds, $masterId, $duplicateIds) {

            // Lock all selected profiles.
            $profiles = PmsTenant::whereIn('id', $tenantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($profiles->count() !== $tenantIds->count()) {
                throw ValidationException::withMessages([
                    'tenant_ids' => 'One or more tenant profiles could not be found.',
                ]);
            }

            $master = $profiles->firstWhere('id', $masterId);

            if ($master->consolidated_into_tenant_id !== null) {
                throw ValidationException::withMessages([
                    'master_tenant_id' => 'The selected master profile has already been consolidated.',
                ]);
            }

            foreach ($profiles as $profile) {
                if (
                    $profile->id !== $masterId &&
                    $profile->consolidated_into_tenant_id !== null
                ) {
                    throw ValidationException::withMessages([
                        'tenant_ids' => "Tenant profile {$profile->id} has already been consolidated.",
                    ]);
                }
            }

            // Lock the selected tenancy records.
            $tenancies = PmsTenancy::whereIn('pms_tenant_id', $tenantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // A unit must not have more than one active tenancy.
            $conflicts = $tenancies
                ->where('status', 1)
                ->groupBy('pms_unit_id')
                ->filter(fn ($group) => $group->count() > 1);

            if ($conflicts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'tenant_ids' => 'Consolidation blocked: multiple active tenancy records exist for the same unit. Resolve these conflicts first.',
                ]);
            }

            $tenancyIds = $tenancies->pluck('id')->all();

            // Reassign tenancy ownership, preserving all tenancy details.
            PmsTenancy::whereIn('id', $tenancyIds)
                ->update([
                    'pms_tenant_id' => $masterId,
                    'updated_at' => now(),
                ]);

            // Reassign statements by either their tenant profile or
            // their tenancy association. Preserve pms_tenancy_id.
            $statementQuery = PmsStatement::whereIn('pms_tenant_id', $tenantIds);

            if (!empty($tenancyIds)) {
                $statementQuery->orWhereIn('pms_tenancy_id', $tenancyIds);
            }

            $statementQuery->update([
                'pms_tenant_id' => $masterId,
                'updated_at' => now(),
            ]);

            // Retain duplicate profiles as historical records.
            PmsTenant::whereIn('id', $duplicateIds)
                ->update([
                    'consolidated_into_tenant_id' => $masterId,
                    'consolidated_at' => now(),
                    'updated_at' => now(),
                ]);

            // The tenancy table is authoritative.
            // Refresh legacy display fields from the latest active tenancy.
            $latestActiveTenancy = PmsTenancy::where('pms_tenant_id', $masterId)
                ->where('status', 1)
                ->orderByDesc('start_date')
                ->orderByDesc('id')
                ->first();

            if ($latestActiveTenancy) {
                $master->pms_property_id = $latestActiveTenancy->pms_property_id;
                $master->pms_unit_id = $latestActiveTenancy->pms_unit_id;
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
                'statements_reassigned' => PmsStatement::where('pms_tenant_id', $masterId)
                    ->count(),
            ]);
        });
    }    
}
