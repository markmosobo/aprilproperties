<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsExpense;
use Carbon\Carbon;

class PmsExpenseController extends Controller
{

public function store(Request $request)
{
    $validated = $request->validate([
        'pms_property_id' => 'required|exists:pms_properties,id',
        'pms_unit_id' => 'nullable|exists:pms_units,id',
        'payment_type' => 'required|string|max:255',
        'amount_paid' => 'required|numeric|min:0.01',
        'paid_to' => 'required|string|max:255',
        'checked_by' => 'required|exists:users,id',
        'rentMonth' => 'required|string|max:50',
    ]);

    $refno = 'APRL' . now()->format('YmdHis');

    $expense = PmsExpense::create([
        'pms_unit_id' => $validated['pms_unit_id'] ?? null,
        'pms_property_id' => $validated['pms_property_id'],
        'payment_type' => $validated['payment_type'],
        'amount_paid' => $validated['amount_paid'],
        'paid_to' => $validated['paid_to'],
        'checked_by' => $validated['checked_by'],
        'ref_no' => $refno,
        'rent_month' => $validated['rentMonth'],
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Expense created successfully!',
        'expense' => $expense->load('user', 'unit', 'property'),
    ], 201);
}

public function update(Request $request, $id)
{
    $expense = PmsExpense::findOrFail($id);

    $validated = $request->validate([
        'pms_property_id' => 'sometimes|required|exists:pms_properties,id',
        'pms_unit_id' => 'nullable|exists:pms_units,id',
        'payment_type' => 'sometimes|required|string|max:255',
        'amount_paid' => 'sometimes|required|numeric|min:0.01',
        'paid_to' => 'sometimes|required|string|max:255',
        'rent_month' => 'sometimes|required|string|max:50',
    ]);

    $expense->update($validated);

    return response()->json([
        'status' => true,
        'message' => 'Expense updated successfully!',
        'expense' => $expense->load('user', 'unit', 'property'),
    ], 200);
}


    public function destroy(Request $request, $id)
    {
        $expense = PmsExpense::findOrFail($id);
        if($expense){
        $expense->delete();

        return response()->json([
            'status' => true,
            'message' => "Expense Deleted successfully!",
        ], 200);
        }
    } 

    public function single(Request $request, $id)
    {
        $pmsexpense = PmsExpense::with('user','unit','property')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => "retreived",
            'pmsexpense' => $pmsexpense
        ], 200);
    }

    public function propertyExpenses(Request $request, $id)
    {
        $pmspropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereMonth('created_at', Carbon::now()->month)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmspropertyexpenses' => $pmspropertyexpenses
        ], 200);
    } 

    public function propertyLastMonthExpenses(Request $request, $id)
    {
        $pmslastmonthpropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastmonthpropertyexpenses' => $pmslastmonthpropertyexpenses
        ], 200);
    }

    public function propertyLastNinetyExpenses(Request $request, $id)
    {
        $pmslastninetypropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->subDays(89)->startOfDay(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastninetypropertyexpenses' => $pmslastninetypropertyexpenses
        ], 200);
    }

    public function propertyYearExpenses(Request $request, $id)
    {
        $pmsyearpropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsyearpropertyexpenses' => $pmsyearpropertyexpenses
        ], 200);
    }

    public function propertyQuarterExpenses(Request $request, $id)
    {
        $pmsquarterpropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfQuarter(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsquarterpropertyexpenses' => $pmsquarterpropertyexpenses
        ], 200);
    }

    public function propertyLastYearExpenses(Request $request, $id)
    {
        $pmslastyearpropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastyearpropertyexpenses' => $pmslastyearpropertyexpenses
        ], 200);
    }

    public function propertyAllExpenses(Request $request, $id)
    {
        $pmsallpropertyexpenses = PmsExpense::with('user','unit','property')->where('pms_property_id', $id)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsallpropertyexpenses' => $pmsallpropertyexpenses
        ], 200);
    }       

}
