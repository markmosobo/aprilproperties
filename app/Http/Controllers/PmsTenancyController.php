<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PmsTenant;
use App\Models\PmsTenancy;
use App\Models\PmsUnit;
use App\Models\PmsStatement;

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
  
}
