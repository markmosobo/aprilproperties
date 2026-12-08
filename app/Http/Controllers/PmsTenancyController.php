<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use App\Models\PmsTenant;
use App\Models\PmsTenancy;
use App\Models\PmsUnit;
use App\Models\PmsStatement;
use App\Models\PmsTenancyReconciliation;
use Carbon\Carbon;

class PmsTenancyController extends Controller
{
    public function tenantTenancies($id)
    {
        $tenant = PmsTenant::findOrFail($id);

        $tenancies = PmsTenancy::with([
            'property',
            'unit'
        ])
        ->where('pms_tenant_id', $id)
        ->latest('start_date')
        ->get();

        return response()->json([
            'tenant' => $tenant,
            'tenancies' => $tenancies
        ]);
    } 
    
    public function vacate($id)
    {
        try {
            $result = DB::transaction(function () use ($id) {

                $tenancy = PmsTenancy::where('id', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $tenancy->status !== 1) {
                    return [
                        'success' => false,
                        'message' => 'This tenancy is not currently active.'
                    ];
                }

                $unit = PmsUnit::where('id', $tenancy->pms_unit_id)
                    ->lockForUpdate()
                    ->first();

                if (!$unit) {
                    return [
                        'success' => false,
                        'message' => 'The unit associated with this tenancy could not be found.'
                    ];
                }

                // Close this specific tenancy.
                $tenancy->status = 0;
                $tenancy->end_date = now()->toDateString();
                $tenancy->save();

                // Release the unit.
                $unit->status = 0;
                $unit->save();

                // Update the legacy tenant status only when no other
                // active tenancy remains for this tenant.
                $tenant = PmsTenant::where('id', $tenancy->pms_tenant_id)
                    ->lockForUpdate()
                    ->first();

                if ($tenant) {
                    $hasOtherActiveTenancies = PmsTenancy::where(
                        'pms_tenant_id',
                        $tenant->id
                    )
                    ->where('status', 1)
                    ->exists();

                    if (!$hasOtherActiveTenancies) {
                        $tenant->status = 0;
                        $tenant->vacated_at = now();
                    } else {
                        $tenant->status = 1;
                        $tenant->vacated_at = null;
                    }

                    $tenant->save();
                }

                return [
                    'success' => true,
                    'message' => 'Tenancy vacated successfully.'
                ];
            }, 3);

            if (!$result['success']) {
                return response()->json([
                    'status' => false,
                    'message' => $result['message']
                ], 422);
            }

            return response()->json([
                'status' => true,
                'message' => $result['message']
            ], 200);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => false,
                'message' => 'The requested tenancy could not be found.'
            ], 404);

        } catch (\Throwable $e) {
            \Log::error('Tenancy vacating failed', [
                'tenancy_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'An error occurred while vacating the tenancy.'
            ], 500);
        }
    }

    public function statements($id)
    {
        $tenancy = PmsTenancy::with([
            'property',
            'unit',
            'tenant'
        ])->findOrFail($id);

        $statements = PmsStatement::where('pms_tenancy_id', $tenancy->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Tenancy statements retrieved successfully.',
            'tenancy' => $tenancy,
            'statements' => $statements
        ], 200);
    }


    public function storeForTenant(Request $request, $tenantId)
    {
        $validated = $request->validate([
            'pms_property_id' => 'required|integer|exists:pms_properties,id',
            'pms_unit_id' => 'required|integer|exists:pms_units,id',
            'start_date' => 'required|date',
            'monthly_rent' => 'required|numeric|min:0',
            'deposit' => 'required|numeric|min:0',
        ]);

        try {

            $tenancy = DB::transaction(function () use ($validated, $tenantId) {

                /*
                * 1. Lock the selected unit.
                */

                $unit = PmsUnit::where('id', $validated['pms_unit_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                * 2. Confirm that the unit belongs to the selected property.
                */

                if (
                    (int) $unit->pms_property_id !==
                    (int) $validated['pms_property_id']
                ) {
                    throw new \Exception(
                        'The selected unit does not belong to the selected property.'
                    );
                }

                /*
                * 3. Confirm that the unit is vacant.
                */

                if ((int) $unit->status !== 0) {
                    throw new \Exception(
                        'This unit is currently occupied. Please select a vacant unit.'
                    );
                }

                /*
                * 4. Retrieve and lock the existing tenant.
                *
                * No restriction on the tenant's current status.
                * A tenant can have multiple active tenancies
                * provided they occupy different units.
                */

                $tenant = PmsTenant::where('id', $tenantId)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                * 5. Defensive duplicate occupancy check.
                *
                * Never allow another active tenancy
                * on the same unit.
                */

                $existingTenancy = PmsTenancy::where(
                    'pms_unit_id',
                    $unit->id
                )
                ->where('status', 1)
                ->exists();

                if ($existingTenancy) {
                    throw new \Exception(
                        'This unit already has an active tenancy. Please refresh and select another unit.'
                    );
                }

                /*
                * 6. Create a new tenancy.
                *
                * Previous tenancy records remain untouched.
                */

                $newTenancy = PmsTenancy::create([

                    'pms_tenant_id' => $tenant->id,

                    'pms_property_id' => $validated['pms_property_id'],

                    'pms_unit_id' => $validated['pms_unit_id'],

                    'start_date' => $validated['start_date'],

                    'end_date' => null,

                    'monthly_rent' => $validated['monthly_rent'],

                    'deposit' => $validated['deposit'],

                    'status' => 1,

                ]);

                /*
                * 7. Mark the unit as occupied.
                */

                $unit->status = 1;
                $unit->save();

                /*
                * 8. Update legacy tenant fields.
                *
                * These fields represent the tenant's latest
                * registered tenancy for backward compatibility.
                */

                $tenant->pms_property_id = $validated['pms_property_id'];
                $tenant->pms_unit_id = $validated['pms_unit_id'];
                $tenant->status = 1;
                $tenant->vacated_at = null;

                $tenant->save();

                return $newTenancy->load([
                    'tenant',
                    'property',
                    'unit'
                ]);

            }, 3);

            return response()->json([

                'status' => true,

                'message' => 'New tenancy created successfully.',

                'tenancy' => $tenancy,

            ], 201);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

            return response()->json([

                'status' => false,

                'message' => 'The selected tenant or unit could not be found.'

            ], 404);

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Exception $e) {

            return response()->json([

                'status' => false,

                'message' => $e->getMessage(),

            ], 422);

        }
    }
  
public function reconcileTenancies(Request $request)
{
    $validated = $request->validate([
        'tenant_ids' => 'required|array|min:2',
        'tenant_ids.*' => 'required|integer|distinct|exists:pms_tenants,id',

        'master_tenant_id' => 'required|integer|exists:pms_tenants,id',

        'duplicate_tenancy_id' => 'required|integer|exists:pms_tenancies,id',
        'canonical_tenancy_id' => 'required|integer|different:duplicate_tenancy_id|exists:pms_tenancies,id',

        'reason' => 'required|string|min:5|max:2000',
    ]);

    $tenantIds = collect($validated['tenant_ids'])
        ->map(fn ($id) => (int) $id)
        ->unique()
        ->values();

    $masterId = (int) $validated['master_tenant_id'];
    $duplicateId = (int) $validated['duplicate_tenancy_id'];
    $canonicalId = (int) $validated['canonical_tenancy_id'];

    if (!$tenantIds->contains($masterId)) {
        throw ValidationException::withMessages([
            'master_tenant_id' => [
                'The master tenant must be part of the selected profiles.'
            ],
        ]);
    }

    return DB::transaction(function () use (
        $tenantIds,
        $masterId,
        $duplicateId,
        $canonicalId,
        $validated
    ) {

        PmsTenant::whereIn('id', $tenantIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $tenancies = PmsTenancy::whereIn('id', [
            $duplicateId,
            $canonicalId,
        ])
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $duplicate = $tenancies->get($duplicateId);
        $canonical = $tenancies->get($canonicalId);

        if (!$duplicate || !$canonical) {
            throw ValidationException::withMessages([
                'duplicate_tenancy_id' => [
                    'The selected tenancy records could not be found.'
                ],
            ]);
        }

        if (
            !$tenantIds->contains((int) $duplicate->pms_tenant_id)
            ||
            !$tenantIds->contains((int) $canonical->pms_tenant_id)
        ) {
            throw ValidationException::withMessages([
                'duplicate_tenancy_id' => [
                    'Both tenancies must belong to the tenant profiles selected for this review.'
                ],
            ]);
        }

        if (
            $duplicate->superseded_by_tenancy_id !== null
            ||
            $canonical->superseded_by_tenancy_id !== null
        ) {
            throw ValidationException::withMessages([
                'duplicate_tenancy_id' => [
                    'One of the selected tenancies has already been reconciled.'
                ],
            ]);
        }

        if (
            (int) $duplicate->pms_property_id !== (int) $canonical->pms_property_id
            ||
            (int) $duplicate->pms_unit_id !== (int) $canonical->pms_unit_id
        ) {
            throw ValidationException::withMessages([
                'duplicate_tenancy_id' => [
                    'Only tenancies for the same property and unit can be reconciled as duplicates.'
                ],
            ]);
        }

        $duplicateStart = Carbon::parse($duplicate->start_date);
        $canonicalStart = Carbon::parse($canonical->start_date);

        $duplicateEnd = $duplicate->end_date
            ? Carbon::parse($duplicate->end_date)
            : null;

        $canonicalEnd = $canonical->end_date
            ? Carbon::parse($canonical->end_date)
            : null;

        $sameDates =
            $duplicateStart->equalTo($canonicalStart)
            &&
            (
                ($duplicateEnd === null && $canonicalEnd === null)
                ||
                (
                    $duplicateEnd !== null
                    && $canonicalEnd !== null
                    && $duplicateEnd->equalTo($canonicalEnd)
                )
            );

        if (!$sameDates) {
            throw ValidationException::withMessages([
                'duplicate_tenancy_id' => [
                    'These tenancy periods are not identical. They cannot be reconciled using the duplicate-tenancy process.'
                ],
            ]);
        }

        $batchId = (string) Str::uuid();

        $snapshot = [
            'duplicate_tenancy' => $duplicate->toArray(),
            'canonical_tenancy' => $canonical->toArray(),
            'duplicate_statements' => PmsStatement::where(
                'pms_tenancy_id',
                $duplicateId
            )->get()->toArray(),
            'canonical_statements' => PmsStatement::where(
                'pms_tenancy_id',
                $canonicalId
            )->get()->toArray(),
        ];

        PmsTenancyReconciliation::create([
            'batch_id' => $batchId,
            'duplicate_tenancy_id' => $duplicateId,
            'canonical_tenancy_id' => $canonicalId,
            'original_tenant_id' => $duplicate->pms_tenant_id,
            'resulting_tenant_id' => $canonical->pms_tenant_id,
            'reconciled_by' => auth()->check()
                ? (string) auth()->id()
                : null,
            'reason' => $validated['reason'],
            'snapshot' => $snapshot,
        ]);

        $duplicate->superseded_by_tenancy_id = $canonicalId;
        $duplicate->reconciled_at = now();
        $duplicate->save();

        return response()->json([
            'status' => true,
            'message' => "Tenancy #{$duplicateId} has been marked as a duplicate of tenancy #{$canonicalId}.",
            'batch_id' => $batchId,
            'duplicate_tenancy_id' => $duplicateId,
            'canonical_tenancy_id' => $canonicalId,
        ]);
    });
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
            $query->with([
                'property',
                'unit',
                'tenant',
                'supersededBy',
            ])->orderBy('start_date');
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

    if ($tenants->contains(function ($tenant) {
        return $tenant->consolidated_into_tenant_id !== null;
    })) {
        throw ValidationException::withMessages([
            'tenant_ids' => [
                'One or more selected profiles have already been consolidated. Select their primary profiles instead.'
            ],
        ]);
    }

    $allTenancies = $tenants
        ->flatMap(fn ($tenant) => $tenant->tenancies)
        ->values();

    $tenancyIds = $allTenancies->pluck('id')->all();

    $statements = PmsStatement::with([
        'tenancy.property',
        'tenancy.unit',
        'property',
        'unit',
    ])
        ->where(function ($query) use ($tenantIds, $tenancyIds) {
            $query->whereIn('pms_tenant_id', $tenantIds);

            if (!empty($tenancyIds)) {
                $query->orWhereIn('pms_tenancy_id', $tenancyIds);
            }
        })
        ->orderBy('created_at')
        ->get();

    $profiles = $tenants->map(function ($tenant) use ($statements) {

        $tenantTenancyIds = $tenant->tenancies
            ->pluck('id')
            ->all();

        $tenantStatements = $statements->filter(function ($statement) use (
            $tenant,
            $tenantTenancyIds
        ) {
            if ((int) $statement->pms_tenant_id === (int) $tenant->id) {
                return true;
            }

            return $statement->pms_tenant_id === null
                && in_array(
                    (int) $statement->pms_tenancy_id,
                    $tenantTenancyIds,
                    true
                );
        })->values();

        $tenancies = $tenant->tenancies->map(function ($tenancy) use (
            $tenantStatements
        ) {
            $tenancyStatements = $tenantStatements
                ->where('pms_tenancy_id', $tenancy->id)
                ->values();

            return [
                'id' => $tenancy->id,
                'pms_tenant_id' => $tenancy->pms_tenant_id,
                'pms_property_id' => $tenancy->pms_property_id,
                'pms_unit_id' => $tenancy->pms_unit_id,

                'property' => $tenancy->property,
                'unit' => $tenancy->unit,

                'start_date' => $tenancy->start_date,
                'end_date' => $tenancy->end_date,

                'monthly_rent' => $tenancy->monthly_rent,
                'deposit' => $tenancy->deposit,

                'status' => $tenancy->status,

                'superseded_by_tenancy_id' =>
                    $tenancy->superseded_by_tenancy_id,

                'reconciled_at' => $tenancy->reconciled_at,

                'statements_count' => $tenancyStatements->count(),
                'statements' => $tenancyStatements,
            ];
        });

        $canonicalTenancies = $tenancies->filter(function ($tenancy) {
            return $tenancy['superseded_by_tenancy_id'] === null;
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

            'active_tenancies_count' => $canonicalTenancies
                ->where('status', 1)
                ->count(),

            'previous_tenancies_count' => $canonicalTenancies
                ->where('status', '!=', 1)
                ->count(),

            'statements_count' => $tenantStatements->count(),

            'linked_statements_count' => $tenantStatements
                ->whereNotNull('pms_tenancy_id')
                ->count(),

            'unlinked_statements_count' => $tenantStatements
                ->whereNull('pms_tenancy_id')
                ->count(),

            'total_invoiced' => (float) $tenantStatements->sum('total'),
            'total_paid' => (float) $tenantStatements->sum('paid'),
            'total_balance' => (float) $tenantStatements->sum('balance'),

            'tenancies' => $tenancies,
            'statements' => $tenantStatements,
        ];
    });

    /*
    |--------------------------------------------------------------------------
    | Analyse canonical tenancy occupancy periods
    |--------------------------------------------------------------------------
    */

    $canonicalTenancies = $allTenancies
        ->filter(fn ($tenancy) =>
            $tenancy->superseded_by_tenancy_id === null
        )
        ->values();

    $unitConflicts = collect();
    $duplicateCandidates = collect();
    $occupancyConflicts = collect();

    $tenancyCount = $canonicalTenancies->count();

    for ($i = 0; $i < $tenancyCount; $i++) {

        $first = $canonicalTenancies[$i];

        for ($j = $i + 1; $j < $tenancyCount; $j++) {

            $second = $canonicalTenancies[$j];

            if (
                (int) $first->pms_property_id !== (int) $second->pms_property_id
                ||
                (int) $first->pms_unit_id !== (int) $second->pms_unit_id
            ) {
                continue;
            }

            $firstStart = Carbon::parse($first->start_date);
            $secondStart = Carbon::parse($second->start_date);

            $firstEnd = $first->end_date
                ? Carbon::parse($first->end_date)
                : null;

            $secondEnd = $second->end_date
                ? Carbon::parse($second->end_date)
                : null;

            $overlaps =
                ($firstEnd === null || $secondStart->lte($firstEnd))
                &&
                ($secondEnd === null || $firstStart->lte($secondEnd));

            if (!$overlaps) {
                continue;
            }

            $sameDates =
                $firstStart->equalTo($secondStart)
                &&
                (
                    ($firstEnd === null && $secondEnd === null)
                    ||
                    (
                        $firstEnd !== null
                        && $secondEnd !== null
                        && $firstEnd->equalTo($secondEnd)
                    )
                );

            /*
             * Matching occupancy dates make a duplicate candidate.
             * Different rent/deposit values do not prove separate occupancy.
             * The financial differences remain visible in the tenancy table.
             */
            $isDuplicateCandidate = $sameDates;

            $propertyName = $first->property->name
                ?? 'Property #' . $first->pms_property_id;

            $unitNumber = $first->unit->unit_number
                ?? 'Unit #' . $first->pms_unit_id;

            $firstTenant = $first->tenant;
            $secondTenant = $second->tenant;

            $firstName = $firstTenant
                ? trim(implode(' ', array_filter([
                    $firstTenant->first_name,
                    $firstTenant->middle_name,
                    $firstTenant->last_name,
                ])))
                : 'Tenant #' . $first->pms_tenant_id;

            $secondName = $secondTenant
                ? trim(implode(' ', array_filter([
                    $secondTenant->first_name,
                    $secondTenant->middle_name,
                    $secondTenant->last_name,
                ])))
                : 'Tenant #' . $second->pms_tenant_id;

            $comparison = [
                'type' => $isDuplicateCandidate
                    ? 'potential_duplicate'
                    : 'overlapping_occupancy',

                'message' => $isDuplicateCandidate
                    ? "Potential duplicate tenancies #{$first->id} and #{$second->id} at {$propertyName}, {$unitNumber}. Choose the canonical tenancy to reconcile them."
                    : "Overlapping occupancy detected between tenancies #{$first->id} and #{$second->id} at {$propertyName}, {$unitNumber}.",

                'property_id' => $first->pms_property_id,
                'property_name' => $propertyName,

                'pms_unit_id' => $first->pms_unit_id,
                'unit_number' => $unitNumber,

                'first_tenancy' => [
                    'id' => $first->id,
                    'tenant_id' => $first->pms_tenant_id,
                    'tenant_name' => $firstName,
                    'start_date' => $first->start_date,
                    'end_date' => $first->end_date,
                    'monthly_rent' => $first->monthly_rent,
                    'deposit' => $first->deposit,
                    'status' => $first->status,
                ],

                'second_tenancy' => [
                    'id' => $second->id,
                    'tenant_id' => $second->pms_tenant_id,
                    'tenant_name' => $secondName,
                    'start_date' => $second->start_date,
                    'end_date' => $second->end_date,
                    'monthly_rent' => $second->monthly_rent,
                    'deposit' => $second->deposit,
                    'status' => $second->status,
                ],
            ];

            $unitConflicts->push($comparison);

            if ($isDuplicateCandidate) {
                $duplicateCandidates->push($comparison);
            } else {
                $occupancyConflicts->push($comparison);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Detect inconsistent status and end-date combinations
    |--------------------------------------------------------------------------
    */

    $tenancyDataIssues = $canonicalTenancies
        ->filter(function ($tenancy) {
            return (
                (int) $tenancy->status === 1
                && $tenancy->end_date !== null
            ) || (
                (int) $tenancy->status !== 1
                && $tenancy->end_date === null
            );
        })
        ->map(function ($tenancy) {
            return [
                'tenancy_id' => $tenancy->id,
                'tenant_id' => $tenancy->pms_tenant_id,
                'status' => $tenancy->status,
                'start_date' => $tenancy->start_date,
                'end_date' => $tenancy->end_date,
                'message' => "Tenancy #{$tenancy->id} has inconsistent status and end date information.",
            ];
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
            'duplicate_candidates_count' => $duplicateCandidates->count(),
            'occupancy_conflicts_count' => $occupancyConflicts->count(),
            'tenancy_data_issues_count' => $tenancyDataIssues->count(),
        ],

        'unit_conflicts' => $unitConflicts->values(),

        'tenancy_analysis' => [
            'duplicate_candidates' => $duplicateCandidates->values(),
            'occupancy_conflicts' => $occupancyConflicts->values(),
            'data_issues' => $tenancyDataIssues->values(),
        ],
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

        if (!$master || $master->consolidated_into_tenant_id !== null) {
            throw ValidationException::withMessages([
                'master_tenant_id' => [
                    'The selected master profile is invalid or has already been consolidated.'
                ],
            ]);
        }

        foreach ($profiles as $profile) {
            if (
                (int) $profile->id !== $masterId
                &&
                $profile->consolidated_into_tenant_id !== null
            ) {
                throw ValidationException::withMessages([
                    'tenant_ids' => [
                        "Tenant profile {$profile->id} has already been consolidated."
                    ],
                ]);
            }
        }

        $tenancies = PmsTenancy::whereIn('pms_tenant_id', $tenantIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $canonicalTenancies = $tenancies
            ->whereNull('superseded_by_tenancy_id')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Block unresolved overlapping occupancy periods
        |--------------------------------------------------------------------------
        */

        $activeTenancies = $canonicalTenancies
            ->where('status', 1)
            ->values();

        for ($i = 0; $i < $activeTenancies->count(); $i++) {

            $first = $activeTenancies[$i];

            for ($j = $i + 1; $j < $activeTenancies->count(); $j++) {

                $second = $activeTenancies[$j];

                if (
                    (int) $first->pms_property_id !== (int) $second->pms_property_id
                    ||
                    (int) $first->pms_unit_id !== (int) $second->pms_unit_id
                ) {
                    continue;
                }

                $firstStart = Carbon::parse($first->start_date);
                $secondStart = Carbon::parse($second->start_date);

                $firstEnd = $first->end_date
                    ? Carbon::parse($first->end_date)
                    : null;

                $secondEnd = $second->end_date
                    ? Carbon::parse($second->end_date)
                    : null;

                $overlaps =
                    ($firstEnd === null || $secondStart->lte($firstEnd))
                    &&
                    ($secondEnd === null || $firstStart->lte($secondEnd));

                if ($overlaps) {
                    throw ValidationException::withMessages([
                        'tenant_ids' => [
                            "Consolidation blocked: tenancies #{$first->id} and #{$second->id} still overlap. Resolve the tenancy conflict first."
                        ],
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Block inconsistent canonical tenancy data
        |--------------------------------------------------------------------------
        */

        $dataIssue = $canonicalTenancies->first(function ($tenancy) {
            return (
                (int) $tenancy->status === 1
                && $tenancy->end_date !== null
            ) || (
                (int) $tenancy->status !== 1
                && $tenancy->end_date === null
            );
        });

        if ($dataIssue) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    "Consolidation blocked: tenancy #{$dataIssue->id} has inconsistent status and end-date information."
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Check active tenancies outside selected profiles
        |--------------------------------------------------------------------------
        */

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
                ->whereNull('superseded_by_tenancy_id')
                ->whereNotIn('pms_tenant_id', $tenantIds)
                ->lockForUpdate()
                ->first();

            if ($externalConflict) {
                throw ValidationException::withMessages([
                    'tenant_ids' => [
                        "Consolidation blocked: unit #{$externalConflict->pms_unit_id} has another active tenancy outside the selected profiles."
                    ],
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Reassign tenancy ownership
        |--------------------------------------------------------------------------
        |
        | Historical and superseded records are retained.
        | No tenancy dates, rent or deposit values are changed.
        |
        */

        $tenancyIds = $tenancies->pluck('id')->all();

        if (!empty($tenancyIds)) {
            PmsTenancy::whereIn('id', $tenancyIds)
                ->update([
                    'pms_tenant_id' => $masterId,
                    'updated_at' => now(),
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Reassign statement ownership
        |--------------------------------------------------------------------------
        |
        | pms_tenancy_id is deliberately preserved.
        | Monetary values, payment records, references and counters
        | are not changed.
        |
        */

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

        /*
        |--------------------------------------------------------------------------
        | Retain absorbed profiles for audit purposes
        |--------------------------------------------------------------------------
        */

        PmsTenant::whereIn('id', $duplicateIds)
            ->update([
                'consolidated_into_tenant_id' => $masterId,
                'consolidated_at' => now(),
                'updated_at' => now(),
            ]);

        /*
        |--------------------------------------------------------------------------
        | Refresh master's legacy display fields
        |--------------------------------------------------------------------------
        */

        $latestActiveTenancy = PmsTenancy::where('pms_tenant_id', $masterId)
            ->where('status', 1)
            ->whereNull('superseded_by_tenancy_id')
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
            'status' => true,
            'message' => 'Tenant profiles consolidated successfully.',
            'master_tenant_id' => $masterId,
            'consolidated_profile_ids' => $duplicateIds,
            'tenancies_reassigned' => count($tenancyIds),
            'statements_reassigned' => $statementsReassigned,
        ]);
    });
} 

public function updateHarmonisationTenancy(Request $request, $id)
{
    $validated = $request->validate([
        'tenant_ids' => 'required|array|min:2',
        'tenant_ids.*' => 'required|integer|distinct|exists:pms_tenants,id',

        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',

        'monthly_rent' => 'required|numeric|min:0',
        'deposit' => 'required|numeric|min:0',

        'status' => 'required|in:0,1',

        'reason' => 'required|string|min:5|max:2000',
    ]);

    return DB::transaction(function () use ($validated, $id) {

        $tenancy = PmsTenancy::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        $tenantIds = collect($validated['tenant_ids'])
            ->map(fn ($value) => (int) $value);

        if (!$tenantIds->contains((int) $tenancy->pms_tenant_id)) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'This tenancy does not belong to any of the selected tenant profiles.'
                ],
            ]);
        }

        if ($tenancy->superseded_by_tenancy_id !== null) {
            throw ValidationException::withMessages([
                'tenancy' => [
                    'A superseded tenancy cannot be edited. Review its canonical tenancy instead.'
                ],
            ]);
        }

        /*
         * Enforce consistent status and end-date information.
         */
        if (
            (int) $validated['status'] === 1
            && $validated['end_date'] !== null
        ) {
            throw ValidationException::withMessages([
                'end_date' => [
                    'An active tenancy cannot have an end date. Close the tenancy instead.'
                ],
            ]);
        }

        if (
            (int) $validated['status'] === 0
            && empty($validated['end_date'])
        ) {
            throw ValidationException::withMessages([
                'end_date' => [
                    'A closed tenancy must have an end date.'
                ],
            ]);
        }

        $before = $tenancy->only([
            'pms_tenant_id',
            'pms_property_id',
            'pms_unit_id',
            'start_date',
            'end_date',
            'monthly_rent',
            'deposit',
            'status',
            'superseded_by_tenancy_id',
        ]);

        $tenancy->start_date = $validated['start_date'];
        $tenancy->end_date = $validated['end_date'];
        $tenancy->monthly_rent = $validated['monthly_rent'];
        $tenancy->deposit = $validated['deposit'];
        $tenancy->status = (int) $validated['status'];

        $tenancy->save();

        $after = $tenancy->only([
            'pms_tenant_id',
            'pms_property_id',
            'pms_unit_id',
            'start_date',
            'end_date',
            'monthly_rent',
            'deposit',
            'status',
            'superseded_by_tenancy_id',
        ]);

        $batchId = (string) Str::uuid();

        DB::table('pms_tenant_harmonisation_actions')->insert([
            'batch_id' => $batchId,
            'action_type' => 'tenancy_updated',
            'record_type' => 'pms_tenancy',
            'record_id' => $tenancy->id,
            'performed_by' => auth()->check()
                ? (string) auth()->id()
                : null,
            'reason' => $validated['reason'],
            'before_data' => json_encode($before),
            'after_data' => json_encode($after),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => "Tenancy #{$tenancy->id} updated successfully.",
            'batch_id' => $batchId,
            'tenancy' => $tenancy->fresh([
                'tenant',
                'property',
                'unit',
            ]),
        ]);
    }, 3);
}


public function updateHarmonisationStatementLink(Request $request, $id)
{
    $validated = $request->validate([
        'tenant_ids' => ['required', 'array', 'min:2'],
        'tenant_ids.*' => [
            'required',
            'integer',
            'distinct',
            'exists:pms_tenants,id'
        ],
        'tenancy_id' => [
            'present',
            'nullable',
            'integer',
            'exists:pms_tenancies,id'
        ],
        'reason' => ['required', 'string', 'min:5', 'max:2000'],
    ]);

    return DB::transaction(function () use ($validated, $id) {

        $tenantIds = collect($validated['tenant_ids'])
            ->map(fn ($value) => (int) $value)
            ->unique()
            ->values();

        $tenants = PmsTenant::whereIn('id', $tenantIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        if ($tenants->count() !== $tenantIds->count()) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'One or more selected tenant profiles could not be found.'
                ],
            ]);
        }

        if ($tenants->contains(
            fn ($tenant) => $tenant->consolidated_into_tenant_id !== null
        )) {
            throw ValidationException::withMessages([
                'tenant_ids' => [
                    'Previously consolidated profiles cannot be used in this operation.'
                ],
            ]);
        }

        $groupTenancies = PmsTenancy::whereIn(
            'pms_tenant_id',
            $tenantIds
        )
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $statement = PmsStatement::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();

        $groupTenancyIds = $groupTenancies
            ->pluck('id')
            ->map(fn ($value) => (int) $value)
            ->all();

        $belongsToGroup =
            (
                $statement->pms_tenant_id !== null
                && $tenantIds->contains(
                    (int) $statement->pms_tenant_id
                )
            )
            ||
            (
                $statement->pms_tenancy_id !== null
                && in_array(
                    (int) $statement->pms_tenancy_id,
                    $groupTenancyIds,
                    true
                )
            );

        if (!$belongsToGroup) {
            throw ValidationException::withMessages([
                'statement' => [
                    'This statement does not belong to the selected tenant group.'
                ],
            ]);
        }

        $oldTenancyId = $statement->pms_tenancy_id !== null
            ? (int) $statement->pms_tenancy_id
            : null;

        $newTenancyId = $validated['tenancy_id'] !== null
            ? (int) $validated['tenancy_id']
            : null;

        $targetTenancy = null;

        if ($newTenancyId !== null) {

            $targetTenancy = $groupTenancies->firstWhere(
                'id',
                $newTenancyId
            );

            if (!$targetTenancy) {
                throw ValidationException::withMessages([
                    'tenancy_id' => [
                        'The selected tenancy does not belong to the selected tenant group.'
                    ],
                ]);
            }

            if ($targetTenancy->superseded_by_tenancy_id !== null) {
                throw ValidationException::withMessages([
                    'tenancy_id' => [
                        'You cannot link a statement to a superseded tenancy. Select its canonical tenancy instead.'
                    ],
                ]);
            }

            if (
                (int) $targetTenancy->pms_property_id
                !== (int) $statement->pms_property_id
            ) {
                throw ValidationException::withMessages([
                    'tenancy_id' => [
                        'The selected tenancy belongs to a different property.'
                    ],
                ]);
            }

            if (
                $statement->pms_unit_id !== null
                && (int) $statement->pms_unit_id
                    !== (int) $targetTenancy->pms_unit_id
            ) {
                throw ValidationException::withMessages([
                    'tenancy_id' => [
                        'The selected tenancy belongs to a different unit from this statement.'
                    ],
                ]);
            }
        }

        if ($oldTenancyId === $newTenancyId) {
            return response()->json([
                'status' => true,
                'message' => 'The statement already has this tenancy association.',
                'statement' => $statement,
            ]);
        }

        /*
         * Capture the existing association and financial values
         * for audit purposes. These values are never modified.
         */
        $beforeData = [
            'pms_tenant_id' => $statement->pms_tenant_id,
            'pms_property_id' => $statement->pms_property_id,
            'pms_unit_id' => $statement->pms_unit_id,
            'pms_tenancy_id' => $oldTenancyId,
            'ref_no' => $statement->ref_no,
            'total' => $statement->total,
            'paid' => $statement->paid,
            'balance' => $statement->balance,
            'rent_month' => $statement->rent_month,
        ];

        // Change only the tenancy association.
        $statement->pms_tenancy_id = $newTenancyId;
        $statement->save();

        $afterData = [
            'pms_tenant_id' => $statement->pms_tenant_id,
            'pms_property_id' => $statement->pms_property_id,
            'pms_unit_id' => $statement->pms_unit_id,
            'pms_tenancy_id' => $newTenancyId,
            'ref_no' => $statement->ref_no,
            'total' => $statement->total,
            'paid' => $statement->paid,
            'balance' => $statement->balance,
            'rent_month' => $statement->rent_month,
        ];

        $batchId = (string) Str::uuid();

        DB::table('pms_tenant_harmonisation_actions')->insert([
            'batch_id' => $batchId,
            'action_type' => $newTenancyId === null
                ? 'statement_unlinked'
                : ($oldTenancyId === null
                    ? 'statement_linked'
                    : 'statement_relinked'),
            'record_type' => 'pms_statement',
            'record_id' => $statement->id,
            'performed_by' => auth()->check()
                ? (string) auth()->id()
                : null,
            'reason' => $validated['reason'],
            'before_data' => json_encode($beforeData),
            'after_data' => json_encode($afterData),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => $newTenancyId === null
                ? 'Statement successfully unlinked.'
                : ($oldTenancyId === null
                    ? 'Statement successfully linked to the tenancy.'
                    : 'Statement tenancy association successfully updated.'),
            'batch_id' => $batchId,
            'statement' => $statement->fresh(),
        ]);

    }, 3);
}

public function transfer(Request $request, $id)
{
    $validated = $request->validate([
        'pms_property_id' => 'required|exists:pms_properties,id',
        'pms_unit_id' => 'required|exists:pms_units,id',
        'start_date' => 'required|date',
    ]);

    $result = DB::transaction(function () use ($id, $validated) {

        $tenancy = PmsTenancy::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ((int) $tenancy->status !== 1) {
            throw ValidationException::withMessages([
                'tenancy' => [
                    'Only an active tenancy can be transferred.'
                ],
            ]);
        }

        $tenant = PmsTenant::whereKey($tenancy->pms_tenant_id)
            ->lockForUpdate()
            ->firstOrFail();

        $oldUnit = PmsUnit::whereKey($tenancy->pms_unit_id)
            ->lockForUpdate()
            ->firstOrFail();

        $newUnit = PmsUnit::whereKey($validated['pms_unit_id'])
            ->lockForUpdate()
            ->firstOrFail();

        // Do not allow transferring to the same unit.
        if ((int) $oldUnit->id === (int) $newUnit->id) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'The destination unit must be different from the current unit.'
                ],
            ]);
        }

        // Verify property ownership.
        if (
            (int) $newUnit->pms_property_id !==
            (int) $validated['pms_property_id']
        ) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'The selected unit does not belong to the selected property.'
                ],
            ]);
        }

        // Validate destination pricing.
        if (
            $newUnit->monthly_rent === null ||
            $newUnit->deposit === null ||
            !is_numeric($newUnit->monthly_rent) ||
            !is_numeric($newUnit->deposit) ||
            (float) $newUnit->monthly_rent <= 0 ||
            (float) $newUnit->deposit <= 0
        ) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'The destination unit must have valid monthly rent and security deposit configured.'
                ],
            ]);
        }

        // Confirm the destination is vacant.
        if ((int) $newUnit->status !== 0) {
            throw ValidationException::withMessages([
                'pms_unit_id' => [
                    'The destination unit is no longer vacant.'
                ],
            ]);
        }

        $transferDate = Carbon::parse($validated['start_date'])->startOfDay();

        $oldStartDate = Carbon::parse($tenancy->start_date)->startOfDay();

        if ($transferDate->lt($oldStartDate)) {
            throw ValidationException::withMessages([
                'start_date' => [
                    'The transfer date cannot be earlier than the existing tenancy start date.'
                ],
            ]);
        }

        // Close the existing tenancy, preserving its history.
        $tenancy->update([
            'status' => 0,
            'end_date' => $transferDate->toDateString(),
        ]);

        // Release the old unit only if no other active tenancy occupies it.
        $otherOldUnitTenancies = PmsTenancy::where(
            'pms_unit_id',
            $oldUnit->id
        )
            ->where('status', 1)
            ->exists();

        if (!$otherOldUnitTenancies) {
            $oldUnit->update(['status' => 0]);
        }

        // Create the new tenancy using destination-unit pricing.
        $newTenancy = PmsTenancy::create([
            'pms_tenant_id' => $tenant->id,
            'pms_property_id' => $newUnit->pms_property_id,
            'pms_unit_id' => $newUnit->id,
            'start_date' => $transferDate->toDateString(),
            'monthly_rent' => $newUnit->monthly_rent,
            'deposit' => $newUnit->deposit,
            'status' => 1,
        ]);

        // Mark the destination occupied.
        $newUnit->update(['status' => 1]);

        // Update legacy tenant location fields.
        $tenant->update([
            'pms_property_id' => $newUnit->pms_property_id,
            'pms_unit_id' => $newUnit->id,
            'status' => 1,
            'vacated_at' => null,
        ]);

        return [
            'old_tenancy_id' => $tenancy->id,
            'new_tenancy' => $newTenancy->fresh([
                'property',
                'unit',
                'tenant',
            ]),
        ];

    }, 3);

    return response()->json([
        'status' => true,
        'message' => 'Tenancy transferred successfully.',
        'old_tenancy_id' => $result['old_tenancy_id'],
        'new_tenancy' => $result['new_tenancy'],
    ], 200);
}
}
