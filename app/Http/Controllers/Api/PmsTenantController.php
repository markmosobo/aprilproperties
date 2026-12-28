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
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PmsStatement;
use Carbon\Carbon;
use App\Services\UwaziiSmsService;
use Illuminate\Support\Facades\Log;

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

    public function downloadTenancyHistoryPdf(Request $request, $tenantId)
    {
        $request->validate([
            'tenancy_id' => ['nullable', 'integer', 'exists:pms_tenancies,id'],
        ]);

        $tenant = PmsTenant::with([
            'tenancies.property',
            'tenancies.unit',
        ])->findOrFail($tenantId);

        $tenancies = $tenant->tenancies;

        // If an individual tenancy was requested, ensure it belongs
        // to the selected tenant.
        if ($request->filled('tenancy_id')) {
            $tenancies = $tenancies->filter(function ($tenancy) use ($request) {
                return (int) $tenancy->id === (int) $request->tenancy_id;
            });

            if ($tenancies->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'The selected tenancy does not belong to this tenant.',
                ], 404);
            }
        }

        $tenancies = $tenancies
            ->sortBy('start_date')
            ->values();

        $fullName = collect([
            $tenant->first_name,
            $tenant->middle_name,
            $tenant->last_name,
        ])->filter()->implode(' ');

        $activeCount = $tenancies->filter(
            fn ($tenancy) => (int) $tenancy->status === 1
        )->count();

        $previousCount = $tenancies->count() - $activeCount;

        $reportType = $request->filled('tenancy_id')
            ? 'Individual Tenancy Summary'
            : 'Historical Tenancy Summary';

        $pdf = Pdf::loadView('pdf.tenants.tenancy-history', [
            'tenant' => $tenant,
            'fullName' => $fullName,
            'tenancies' => $tenancies,
            'activeCount' => $activeCount,
            'previousCount' => $previousCount,
            'reportType' => $reportType,
            'isIndividual' => $request->filled('tenancy_id'),
            'generatedAt' => now(),
        ]);

        $pdf->setPaper('a4', 'landscape');

        $filename = $request->filled('tenancy_id')
            ? "Tenancy-{$request->tenancy_id}-Tenant-{$tenant->id}.pdf"
            : "Tenant-History-{$tenant->id}.pdf";

        return $pdf->download($filename);
    }
    
    public function sendCustomSms(
        Request $request,
        $id,
        UwaziiSmsService $uwaziiSms
    ) {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $tenant = PmsTenant::findOrFail($id);

        $phone = $tenant->phone_number;

        if (!$phone) {
            return response()->json([
                'status' => false,
                'message' => 'The tenant does not have a registered phone number.',
            ], 422);
        }

        try {
            // Send using the existing server-side Uwazii service.
            $result = $uwaziiSms->sendSms(
                $phone,
                $validated['message']
            );

            return response()->json([
                'status' => true,
                'message' => 'Custom SMS processed successfully.',
                'provider_response' => $result,
            ]);

        } catch (\Throwable $e) {
            Log::error('Custom tenant SMS failed', [
                'pms_tenant_id' => $tenant->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'SMS could not be processed. Please try again.',
            ], 500);
        }
    }


public function sendBulkSms(
    Request $request,
    UwaziiSmsService $uwaziiSms
) {
    $validated = $request->validate([
        'tenant_ids' => 'required|array|min:1|max:100',
        'tenant_ids.*' => [
            'required',
            'integer',
            'distinct',
            'exists:pms_tenants,id',
        ],
        'message' => 'required|string|max:5000',
    ]);

    $tenants = PmsTenant::whereIn(
        'id',
        $validated['tenant_ids']
    )->get();

    $sent = 0;
    $failed = 0;
    $skipped = 0;

    $results = [];

    foreach ($tenants as $tenant) {

        $tenantName = collect([
            $tenant->first_name,
            $tenant->middle_name,
            $tenant->last_name,
        ])->filter()->implode(' ');

        // Never send to absorbed tenant profiles.
        if ($tenant->consolidated_into_tenant_id !== null) {

            $skipped++;

            $results[] = [
                'tenant_id' => $tenant->id,
                'tenant_name' => $tenantName,
                'status' => 'skipped',
                'reason' => 'Consolidated tenant profile.',
            ];

            continue;
        }

        $phone = trim((string) $tenant->phone_number);

        if ($phone === '') {

            $skipped++;

            $results[] = [
                'tenant_id' => $tenant->id,
                'tenant_name' => $tenantName,
                'status' => 'skipped',
                'reason' => 'Missing phone number.',
            ];

            continue;
        }

        try {

            $providerResponse = $uwaziiSms->sendSms(
                $phone,
                $validated['message']
            );

            $sent++;

            $results[] = [
                'tenant_id' => $tenant->id,
                'tenant_name' => $tenantName,
                'status' => 'sent',
            ];

        } catch (\Throwable $e) {

            $failed++;

            Log::error('Bulk tenant SMS failed', [
                'pms_tenant_id' => $tenant->id,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            $results[] = [
                'tenant_id' => $tenant->id,
                'tenant_name' => $tenantName,
                'status' => 'failed',
                'reason' => 'SMS provider submission failed.',
            ];

        }

    }

    return response()->json([
        'status' => true,
        'message' => 'Bulk SMS processing completed.',
        'summary' => [
            'selected' => count($validated['tenant_ids']),
            'sent' => $sent,
            'failed' => $failed,
            'skipped' => $skipped,
        ],
        'results' => $results,
    ]);
}


}
