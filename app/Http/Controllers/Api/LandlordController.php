<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Landlord;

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
        $landlord = Landlord::with('properties.units')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Retrieved successfully',
            'landlord' => $landlord
        ]);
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
}