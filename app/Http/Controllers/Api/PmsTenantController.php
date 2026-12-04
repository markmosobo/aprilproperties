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

            $tenant = PmsTenant::findOrFail($id);

            $tenancy = PmsTenancy::where('pms_tenant_id', $tenant->id)
                ->where('status', 1)
                ->lockForUpdate()
                ->firstOrFail();

            // Close the tenancy.
            $tenancy->update([
                'status' => 0,
                'end_date' => now()->toDateString(),
            ]);

            // Release the unit.
            $unit = PmsUnit::where('id', $tenancy->pms_unit_id)
                ->lockForUpdate()
                ->firstOrFail();

            $unit->update([
                'status' => 0,
            ]);

            // Maintain compatibility with existing frontend code.
            $tenant->update([
                'status' => 0,
                'vacated_at' => now(),
            ]);
        });

        return response()->json([
            'status' => true,
            'message' => 'Tenancy closed successfully!',
        ], 200);
    }  
}
