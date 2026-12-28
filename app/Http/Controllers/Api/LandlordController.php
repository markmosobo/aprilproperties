<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Landlord;
use App\Services\UwaziiSmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class LandlordController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'landlord_type' => 'required|in:individual,company',
            'first_name' => 'required_if:landlord_type,individual|nullable|string|max:255',
            'last_name' => 'required_if:landlord_type,individual|nullable|string|max:255',
            'company_name' => 'required_if:landlord_type,company|nullable|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone_no' => 'nullable|string|max:30',
            'id_number' => 'nullable|string|max:50',
            'registration_number' => 'nullable|string|max:100',
            'postal_address' => 'nullable|string|max:255',
            'physical_address' => 'nullable|string|max:255',
            'commission' => 'nullable|numeric|min:0|max:100',
            'fixed_commission' => 'nullable|numeric|min:0',
        ]);

        if (
            !empty($validated['commission']) &&
            !empty($validated['fixed_commission'])
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Choose either percentage commission or fixed commission.'
            ], 422);
        }

        $landlord = Landlord::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Landlord created successfully!',
            'landlord' => $landlord
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $landlord = Landlord::findOrFail($id);

        $validated = $request->validate([
            'landlord_type' => 'sometimes|in:individual,company',
            'first_name' => 'sometimes|nullable|string|max:255',
            'last_name' => 'sometimes|nullable|string|max:255',
            'company_name' => 'sometimes|nullable|string|max:255',
            'contact_person' => 'sometimes|nullable|string|max:255',
            'email' => 'sometimes|nullable|email|max:255',
            'phone_no' => 'sometimes|nullable|string|max:30',
            'id_number' => 'sometimes|nullable|string|max:50',
            'registration_number' => 'sometimes|nullable|string|max:100',
            'postal_address' => 'sometimes|nullable|string|max:255',
            'physical_address' => 'sometimes|nullable|string|max:255',
            'commission' => 'sometimes|nullable|numeric|min:0|max:100',
            'fixed_commission' => 'sometimes|nullable|numeric|min:0',
        ]);

        $commission = $validated['commission'] ?? $landlord->commission;
        $fixedCommission = $validated['fixed_commission'] ?? $landlord->fixed_commission;

        if (
            $commission !== null &&
            $fixedCommission !== null
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Choose either percentage commission or fixed commission.'
            ], 422);
        }

        $landlord->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Landlord updated successfully!',
            'landlord' => $landlord
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $landlord = Landlord::findOrFail($id);

        if ($landlord->properties()->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'Cannot delete a landlord associated with properties.'
            ], 422);
        }

        $landlord->delete();

        return response()->json([
            'status' => true,
            'message' => 'Landlord deleted successfully!'
        ]);
    }

public function single(Request $request, $id)
{
    $landlord = Landlord::with([
        'properties.units'
    ])->findOrFail($id);

    return response()->json([
        'status' => true,
        'message' => 'Landlord retrieved successfully.',
        'landlord' => $landlord
    ], 200);
}

    public function landlordProperty(Request $request, $id)
    {
        $landlord = Landlord::findOrFail($id);

        $landlordproperty = $landlord->properties()
            ->with('units')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Retrieved successfully',
            'landlordproperty' => $landlordproperty
        ]);
    }

public function sendCustomSms(
    Request $request,
    $id,
    UwaziiSmsService $uwaziiSms
) {
    $validated = $request->validate([
        'message' => 'required|string|max:5000',
    ]);

    $landlord = Landlord::findOrFail($id);

    $phone = trim((string) $landlord->phone_no);

    if ($phone === '') {
        return response()->json([
            'status' => false,
            'message' => 'This landlord does not have a registered phone number.',
        ], 422);
    }

    try {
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

        Log::error('Custom landlord SMS failed', [
            'landlord_id' => $landlord->id,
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
        'landlord_ids' => 'required|array|min:1|max:100',
        'landlord_ids.*' => [
            'required',
            'integer',
            'distinct',
            Rule::exists((new Landlord)->getTable(), 'id'),
        ],
        'message' => 'required|string|max:5000',
    ]);

    $landlords = Landlord::whereIn(
        'id',
        $validated['landlord_ids']
    )->get();

    $sent = 0;
    $failed = 0;
    $skipped = 0;
    $results = [];

    foreach ($landlords as $landlord) {

        $name = $landlord->landlord_type === 'company'
            ? $landlord->company_name
            : trim(
                ($landlord->first_name ?? '') . ' ' .
                ($landlord->last_name ?? '')
            );

        $phone = trim((string) $landlord->phone_no);

        if ($phone === '') {
            $skipped++;

            $results[] = [
                'landlord_id' => $landlord->id,
                'landlord_name' => $name,
                'status' => 'skipped',
                'reason' => 'Missing phone number.',
            ];

            continue;
        }

        try {
            $uwaziiSms->sendSms(
                $phone,
                $validated['message']
            );

            $sent++;

            $results[] = [
                'landlord_id' => $landlord->id,
                'landlord_name' => $name,
                'status' => 'sent',
            ];

        } catch (\Throwable $e) {

            $failed++;

            Log::error('Bulk landlord SMS failed', [
                'landlord_id' => $landlord->id,
                'error' => $e->getMessage(),
            ]);

            $results[] = [
                'landlord_id' => $landlord->id,
                'landlord_name' => $name,
                'status' => 'failed',
                'reason' => 'SMS provider submission failed.',
            ];
        }
    }

    return response()->json([
        'status' => true,
        'message' => 'Bulk SMS processing completed.',
        'summary' => [
            'selected' => count($validated['landlord_ids']),
            'sent' => $sent,
            'failed' => $failed,
            'skipped' => $skipped,
        ],
        'results' => $results,
    ]);
}
}