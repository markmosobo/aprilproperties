<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\PmsStatement;
use App\Models\PmsTenant;
use App\Models\PmsUnit;
use App\Models\Invoice;
use App\Models\Landlord;
use App\Models\WhatsappReceipt;
use App\Models\EmailReceipt;
use App\Models\WhatsappReminder;
use App\Models\EmailReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use App\Models\PmsTenancy;
use App\Models\InvoiceAudit;
use Illuminate\Support\Facades\DB;
use App\Models\SmsReminder;
use App\Models\SmsReceipt;
use App\Models\PmsPayment;
use App\Services\UwaziiSmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PmsStatementController extends Controller
{
    public function store(Request $request)
    {
        // Get start of the current month and format the date
        $startOfMonth = Carbon::now()->startOfMonth();
        $formattedDate = $startOfMonth->format('M Y');
        
        // Get the current date and format it for reference number
        $orgDate = now();
        $newDate = $orgDate->format('YmdHis'); // Using Carbon formatting
        $refno = "INV" . $newDate . " " . $request->pms_tenant_id; // Proper string concatenation
        
        // Determine the payment status based on balance
        $payStatus = $request->balance <= 0 ? 1 : 0; // Ternary operator for cleaner code

        // Create the PmsStatement
        $pmsstatement = PmsStatement::create([
            'ref_no' => $refno,
            'pms_property_id' => $request->pms_property_id,
            'pms_tenant_id' => $request->pms_tenant_id,
            'pms_unit_id' => $request->pms_unit_id,
            'details' => 'Rent + Deposit ' . $request->unit_number . ' - ' . $formattedDate, // Proper string concatenation
            'total' => $request->total,
            'paid' => $request->paid,
            'balance' => $request->balance,
            'status' => $payStatus, // Status for rented unit
            'payment_method' => $request->payment_method,
            'water_bill' => 0,
            'deposit' => $request->deposit
        ]);

        // Return a JSON response
        return response()->json([
            'status' => true,
            'message' => "Statement Created successfully!",
            'pmsstatement' => $pmsstatement
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $pmsstatement = PmsStatement::findOrFail($id);

        if ($pmsstatement) {
            if($request->balance <= 0)
            {
                $pmsstatement->update([
                    'total' => $request->total,
                    'paid' => $request->paid,
                    'balance' => $request->balance,
                    'status' => 1,
                ]);                
            }
            else
            {
                $pmsstatement->update([
                    'total' => $request->total,
                    'paid' => $request->paid,
                    'balance' => $request->balance,
                    'status' => 0,
                ]);
            }    
                

            return response()->json([
                'status' => true,
                'message' => "Statement Updated successfully!",
                'statement' => $pmsstatement
            ], 200);
        }
    }

    public function editStatement(Request $request, $id)
    {
        $pmsstatement = PmsStatement::findOrFail($id);

        if ($pmsstatement) {
                $pmsstatement->update([
                    'total' => $request->total,
                    'paid' => $request->paid,
                    'balance' => $request->balance,
                    'water_bill' => $request->water_bill,
                    'prev_arrears' => $request->prev_arrears || 0,
                    'overpayment' => $request->overpayment || 0,
                ]);                   
                

            return response()->json([
                'status' => true,
                'message' => "Statement Updated successfully!",
                'statement' => $pmsstatement
            ], 200);
        }
    }

    public function destroy(Request $request, $id)
    {
        $pmsstatement = PmsStatement::findOrFail($id);
        if($pmsstatement){
        $pmsstatement->delete();

        return response()->json([
            'status' => true,
            'message' => "Invoice Deleted successfully!",
        ], 200);
        }
    }

public function settle(Request $request, $id)
{
    $validated = $request->validate([
        'amount_paid' => 'required|numeric|gt:0',
        'paid' => 'required|numeric|min:0',
        'balance' => 'required|numeric',
        'payment_method' => 'required|string|max:255',
        'mpesa_code' => 'nullable|string|max:255',
        'paid_at' => 'required|date',
        'payment_date' => 'nullable|date',
        'notes' => 'nullable|string',
    ]);

    try {

        $statement = DB::transaction(function () use ($validated, $id) {

            $pmsstatement = PmsStatement::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Do not accept payments against voided statements.
            if ($pmsstatement->is_void) {
                throw new \Exception('Cannot receive payment for a voided statement.');
            }

            // Record this individual transaction.
            PmsPayment::create([
                'statement_id' => $pmsstatement->id,
                'amount_paid' => $validated['amount_paid'],
                'payment_date' => $validated['payment_date']
                    ?? $validated['paid_at'],
                'payment_method' => $validated['payment_method'],
                'mpesa_code' => $validated['mpesa_code'] ?? null,
                'received_by' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            // Update the statement's cumulative payment summary.
            $pmsstatement->update([
                'paid' => $validated['paid'],
                'balance' => $validated['balance'],
                'paid_at' => $validated['paid_at'],
                'status' => $validated['balance'] <= 0 ? 1 : 0,
            ]);

            // Update associated invoice status.
            $invoice = Invoice::where(
                'statement_id',
                $pmsstatement->id
            )->first();

            if ($invoice) {
                $invoice->update([
                    'status' => $validated['balance'] <= 0 ? 1 : 0,
                ]);
            }

            return $pmsstatement->fresh()->load('payments.user');
        });

        return response()->json([
            'status' => true,
            'message' => 'Payment recorded successfully!',
            'statement' => $statement,
        ], 200);

    } catch (\Throwable $e) {

        \Log::error('Statement settlement failed', [
            'statement_id' => $id,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Unable to record payment.',
            'error' => $e->getMessage(),
        ], 500);
    }
}

    public function invoice(Request $request, $id)
    {
        $validated = $request->validate([
            'water_bill' => 'nullable|numeric|min:0',
            'electricity_bill' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $pmsstatement = PmsStatement::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent invoicing a voided statement.
            if ($pmsstatement->is_void) {
                return response()->json([
                    'status' => false,
                    'message' => 'A voided statement cannot be invoiced.',
                ], 422);
            }

            // Read the additional charges.
            $waterBill = (float) ($validated['water_bill'] ?? 0);

            // Electricity is applicable only to property ID 11.
            $electricityBill = (int) $pmsstatement->pms_property_id === 11
                ? (float) ($validated['electricity_bill'] ?? 0)
                : 0;

            // Remove previously added utility charges to avoid double-counting.
            $baseTotal = (float) $pmsstatement->total
                - (float) ($pmsstatement->water_bill ?? 0)
                - (float) ($pmsstatement->electricity_bill ?? 0);

            // Recalculate the invoice total.
            $newTotal = $baseTotal + $waterBill + $electricityBill;

            // Recalculate the outstanding balance using our agreed accounting structure.
            $paid = (float) $pmsstatement->paid;
            $arrears = (float) ($pmsstatement->prev_arrears ?? 0);
            $overpayment = (float) ($pmsstatement->overpayment ?? 0);

            $newBalance = $newTotal + $arrears - $overpayment - $paid;

            $newStatus = $newBalance <= 0 ? 1 : 0;

            // Update the statement.
            $pmsstatement->update([
                'water_bill' => $waterBill,
                'electricity_bill' => $electricityBill,
                'total' => $newTotal,
                'balance' => $newBalance,
                'status' => $newStatus,
            ]);

            // Create or update the corresponding invoice.
            Invoice::updateOrCreate(
                ['statement_id' => $pmsstatement->id],
                [
                    'ref_no' => $pmsstatement->ref_no,
                    'pms_property_id' => $pmsstatement->pms_property_id,
                    'pms_tenant_id' => $pmsstatement->pms_tenant_id,
                    'pms_unit_id' => $pmsstatement->pms_unit_id,
                    'details' => "Rent+Deposit - " . $pmsstatement->details,
                    'total' => $newTotal,
                    'status' => $newStatus,
                    'water_bill' => $waterBill,
                    'electricity_bill' => $electricityBill,
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Statement invoiced successfully.',
                'statement' => $pmsstatement->fresh(),
            ], 200);
        });
    }


    public function single(Request $request, $id)
    {
        $pmsstatement = PmsStatement::with('tenant','property')->where('id', $id)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsstatement' => $pmsstatement
        ], 200);
    } 

    public function propertyStatements(Request $request, $id)
    {
        // Assuming $month is like 'September 2024'
        $month = Carbon::now()->format('F Y');

        // Query to filter by the 'rent_month' field in "September 2024" format
        $pmspropertystatements = PmsStatement::with('tenant', 'property', 'unit')
            ->where('pms_property_id', $id)
            ->where('rent_month', $month) // Correlate directly to rent_month column
            ->get();
        $pmspropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
        ->where('rent_month', $month)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmspropertystatements' => $pmspropertystatements,
            'pmspropertyrentingstatements' => $pmspropertyrentingstatements
        ], 200);
    }

    public function propertyLastMonthStatements(Request $request, $id)
    {
        // Get last month in the format 'F Y' (e.g., 'August 2024')
        $lastMonth = Carbon::now()->subMonth()->format('F Y');

        // Query to filter by the 'rent_month' field for last month
        $pmslastmonthpropertystatements = PmsStatement::with('tenant', 'property', 'unit')
            ->where('pms_property_id', $id)
            ->where('rent_month', $lastMonth) // Correlate directly to rent_month column for last month
            ->get();
        $pmslastmonthpropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
        ->where('rent_month',
        $lastMonth)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastmonthpropertystatements' => $pmslastmonthpropertystatements,
            'pmslastmonthpropertyrentingstatements' => $pmslastmonthpropertyrentingstatements,
        ], 200);
    }

    public function propertyLastNinetyStatements(Request $request, $id)
    {
        $pmslastninetypropertystatements = PmsStatement::with('tenant','property','unit')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->subDays(89)->startOfDay(), Carbon::now()->endOfDay()])->get();
        $pmslastninetypropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
        ->whereBetween('created_at',
        [Carbon::now()->subDays(89)->startOfDay(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastninetypropertystatements' => $pmslastninetypropertystatements,
            'pmslastninetypropertyrentingstatements' => $pmslastninetypropertyrentingstatements,
        ], 200);
    }    

    public function propertyYearStatements(Request $request, $id)
    {
        $pmsyearpropertystatements = PmsStatement::with('tenant','property','unit')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->get();
        $pmsyearpropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
       ->whereBetween('created_at',
        [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsyearpropertystatements' => $pmsyearpropertystatements,
            'pmsyearpropertyrentingstatements' => $pmsyearpropertyrentingstatements,
        ], 200);
    }

     public function propertyQuarterStatements(Request $request, $id)
    {
        $pmsquarterpropertystatements = PmsStatement::with('tenant','property','unit')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfQuarter(), Carbon::now()->endOfDay()])->get();
        $pmsquarterpropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
       ->whereBetween('created_at',
        [Carbon::now()->startOfQuarter(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsquarterpropertystatements' => $pmsquarterpropertystatements,
            'pmsquarterpropertyrentingstatements' => $pmsquarterpropertyrentingstatements,
        ], 200);
    }

     public function propertyLastYearStatements(Request $request, $id)
    {
        $pmslastyearpropertystatements = PmsStatement::with('tenant','property','unit')->where('pms_property_id', $id)->whereBetween('created_at',
        [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()])->get();
        $pmslastyearpropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)
        ->whereBetween('created_at',
        [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastyearpropertystatements' => $pmslastyearpropertystatements,
            'pmslastyearpropertyrentingstatements' => $pmslastyearpropertyrentingstatements,
        ], 200);
    }

    public function propertyAllStatements(Request $request, $id)
    {
        $pmsallpropertystatements = PmsStatement::with('tenant','property','unit')->where('pms_property_id', $id)->get();
        $pmsallpropertyrentingstatements = PmsStatement::with('tenant','property','unit')
        ->where('pms_tenant_id', '!=', null)
        ->where('pms_property_id', $id)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsallpropertystatements' => $pmsallpropertystatements,
            'pmsallpropertyrentingstatements' => $pmsallpropertyrentingstatements,
        ], 200);
    } 

    public function tenantStatements(Request $request, $id)
    {
        $pmstenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->whereMonth('created_at', Carbon::now()->month)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmstenantstatements' => $pmstenantstatements
        ], 200);
    }

    public function tenantLastMonthStatements(Request $request, $id)
    {
        // Get last month in the format 'F Y' (e.g., 'August 2024')
        $lastMonth = Carbon::now()->subMonth()->format('F Y');

        $pmslastmonthtenantstatement = PmsStatement::with('tenant', 'property', 'unit')
        ->where('pms_tenant_id', $id)
        ->latest() // orders by created_at by default
        ->first(); // gets the most recent record


        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastmonthtenantstatement' => $pmslastmonthtenantstatement
        ], 200);
    } 

    public function tenantLastNinetyStatements(Request $request, $id)
    {
        $pmslastninetytenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->whereBetween('created_at',
        [Carbon::now()->subDays(89)->startOfDay(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastninetytenantstatements' => $pmslastninetytenantstatements
        ], 200);
    } 

    public function tenantYearStatements(Request $request, $id)
    {
        $pmsyeartenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsyeartenantstatements' => $pmsyeartenantstatements
        ], 200);
    }

    public function tenantQuarterStatements(Request $request, $id)
    {
        $pmsquartertenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->whereBetween('created_at',
        [Carbon::now()->startOfQuarter(), Carbon::now()->endOfDay()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsquartertenantstatements' => $pmsquartertenantstatements
        ], 200);
    } 

    public function tenantLastYearStatements(Request $request, $id)
    {
        $pmslastyeartenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->whereBetween('created_at',
        [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmslastyeartenantstatements' => $pmslastyeartenantstatements
        ], 200);
    } 

    public function tenantAllStatements(Request $request, $id)
    {
        $pmsalltenantstatements = PmsStatement::with('tenant','property','unit')->where('pms_tenant_id', $id)->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'pmsalltenantstatements' => $pmsalltenantstatements
        ], 200);
    }

    public function overPayment(Request $request, $id)
    {
        // Get the start and end dates for the last month
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        $lastmonthtenantstatement = PmsStatement::where('pms_tenant_id', $id)
        ->whereBetween('created_at',
        [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])->get();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'lastmonthtenantstatement' => $lastmonthtenantstatement
        ], 200);
    } 

    public function updateTenantLastMonthStatement(Request $request, $id)
    {

        $lastMonthStatement = PmsStatement::where('pms_tenant_id', $id)
                        ->latest()
                        ->skip(1)
                        ->first();

        if($lastMonthStatement){
            $lastMonthStatement->balance = 0;
            $lastMonthStatement->prev_arrears = 0;
            $lastMonthStatement->overpayment = 0;
            $lastMonthStatement->save();
            
            return response()->json([
                'status' => true,
                'message' => "Last month's statement updated successfully!",
                'lastmonthstatement' => $lastMonthStatement
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'lastmonthstatement' => $lastMonthStatement,
                'message' => "No last month statement found for the tenant with ID: $id",
            ], 404);
        }
    }

    public function singleInvoice(Request $request, $id)
    {
        $invoice = Invoice::with('tenant','property','unit')->where('statement_id', $id)->first();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'invoice' => $invoice
        ], 200);
    }

     public function invoiceDate(Request $request, $id)
    {
        $invoice = Invoice::with('tenant','property','unit')->where('statement_id', $id)->first();

        return response()->json([
            'status' => true,
            'message' => "retrieved",
            'invoice' => $invoice
        ], 200);
    }

   public function landlordStatements(Request $request, $id)
    {
        $landlord = Landlord::findOrFail($id);
        
        $pmslandlordstatements = PmsStatement::with('tenant', 'property', 'unit')
            ->whereHas('property.landlord', function ($query) use ($landlord) {
                $query->where('landlord_id', $landlord->id);
            })
            ->whereMonth('created_at', Carbon::now()->month)
            ->get();

        return response()->json([
            'status' => true,
            'message' => "Retrieved",
            'pmslandlordstatements' => $pmslandlordstatements
        ], 200);
    }

    public function generateMonthlyStatements()
    {
        try {
            // Execute the artisan command
            Artisan::call('generate:monthly-statements');

            // Optionally, you can return a response to indicate success
            return response()->json(['message' => 'Monthly statements generated successfully']);

        } catch (\Exception $e) {
            // Handle any errors
            return response()->json(['error' => 'Failed to generate monthly statements'], 500);
        }
    }

    public function createInvoice(Request $request)
    {
        $request->validate([
            'pms_tenant_id' => 'required|exists:pms_tenants,id',
            'rentMonth' => 'required|string',
        ]);

        $tenant = PmsTenant::findOrFail($request->pms_tenant_id);

        // Resolve the tenancy covering the billing month
        $tenancy = $this->resolveTenancy(
            $request->pms_tenant_id,
            $request->rentMonth,
            $request->pms_property_id ?? null,
            $request->pms_unit_id ?? null,
            $request->pms_tenancy_id ?? null
        );

        $unit = $tenancy->unit;

        if (!$unit) {
            throw ValidationException::withMessages([
                'unit' => 'The selected tenancy does not have a valid unit.',
            ]);
        }

        $formattedDate = $request->rentMonth;
        $unitId = $tenancy->pms_unit_id;

        $orgDate = now();
        $date = str_replace('-"', '/', $orgDate);
        $newDate = date("YmdHis", strtotime($date));

        $prevArrears = $request->prev_arrears ?? 0;
        $overPayment = $request->overpayment ?? 0;

        $monthlyTotal = (float) $unit->monthly_rent
            + (float) $unit->garbage_fee
            + (float) $unit->security_fee;

        $balance = $monthlyTotal
                + $prevArrears
                - $overPayment;

        $refno = "INV" . $newDate . $tenant->id;

        // Check for an existing invoice for this tenancy and month
        $existingEntry = PmsStatement::where('pms_tenancy_id', $tenancy->id)
            ->where('rent_month', $formattedDate)
            ->first();

        // Also protect against duplicates created before tenancy linking
        if (!$existingEntry) {
            $existingEntry = PmsStatement::where('pms_tenant_id', $tenant->id)
                ->where('pms_unit_id', $unitId)
                ->where('rent_month', $formattedDate)
                ->first();
        }

        if ($existingEntry) {
            return response()->json([
                'status' => false,
                'message' => "An invoice for this tenant and rent month already exists.",
            ], 409);
        }

        $data = [
            'ref_no' => $refno,
            'pms_property_id' => $tenancy->pms_property_id,
            'pms_tenant_id' => $tenancy->pms_tenant_id,
            'pms_unit_id' => $tenancy->pms_unit_id,
            'pms_tenancy_id' => $tenancy->id,
            'unit_number' => $unit->unit_number,
            'details' => "Rent-" . $unit->unit_number . "-" . $formattedDate,
            'rent_month' => $formattedDate,
            'status' => 0,
            'total' => $monthlyTotal,
            'paid' => 0,
            'balance' => $balance,
            'prev_arrears' => $prevArrears,
            'overpayment' => $overPayment,
        ];

        $statement = PmsStatement::create($data);

        return response()->json([
            'status' => true,
            'message' => "Invoice created successfully.",
            'tenant' => $tenant,
            'tenancy' => $tenancy,
            'data' => $statement,
        ], 200);
    }

    private function resolveTenancy(
            $tenantId,
            $rentMonth,
            $propertyId = null,
            $unitId = null,
            $tenancyId = null
        ) {
        try {
            $monthStart = Carbon::createFromFormat('!F Y', $rentMonth)
                ->startOfMonth();

            $monthEnd = $monthStart->copy()->endOfMonth();

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'rentMonth' => 'Invalid rent month. Expected format: December 2026.',
            ]);
        }

        $query = PmsTenancy::with('tenant', 'property', 'unit')
            ->where('pms_tenant_id', $tenantId)
            ->whereNull('end_date')
            ->whereDate('start_date', '<=', $monthEnd);

        if ($propertyId) {
            $query->where('pms_property_id', $propertyId);
        }

        if ($unitId) {
            $query->where('pms_unit_id', $unitId);
        }

        // If a specific tenancy was selected, use that exact record.
        if ($tenancyId) {
            $query->where('id', $tenancyId);
        }

        $tenancies = $query->get();

        if ($tenancies->count() === 0) {

            throw ValidationException::withMessages([
                'tenancy' => $tenancyId
                    ? 'The selected tenancy does not belong to this tenant or does not cover the selected rent month.'
                    : 'No tenancy was found for this tenant during the selected rent month.',
            ]);
        }

        if ($tenancies->count() > 1) {
            throw ValidationException::withMessages([
                'tenancy' => 'Multiple tenancies match this tenant and rent month. Please select the specific tenancy before invoicing.',
            ]);
        }

        return $tenancies->first();
    }


    private function getPreviousStatementCarryForward($tenancy, $rentMonth)
    {
        $monthStart = Carbon::createFromFormat('!F Y', $rentMonth)
            ->startOfMonth();

        // Find statements belonging to this tenancy, including legacy
        // statements that were created before tenancy linking.
        $statements = PmsStatement::query()
            ->where('pms_tenant_id', $tenancy->pms_tenant_id)
            ->where('pms_unit_id', $tenancy->pms_unit_id)
            ->where(function ($query) use ($tenancy) {
                $query->where('pms_tenancy_id', $tenancy->id)
                    ->orWhereNull('pms_tenancy_id');
            })
            ->where(function ($query) {
                $query->whereNull('is_void')
                    ->orWhere('is_void', false);
            })
            ->whereNotNull('rent_month')
            ->get()
            ->filter(function ($statement) use ($monthStart) {
                try {
                    $statementMonth = Carbon::createFromFormat(
                        '!F Y',
                        $statement->rent_month
                    )->startOfMonth();

                    return $statementMonth->lt($monthStart);

                } catch (\Exception $e) {
                    // Ignore historical records with invalid month formats.
                    return false;
                }
            });

        // Most recent billing month first.
        $previousStatement = $statements
            ->sortByDesc(function ($statement) {
                try {
                    $month = Carbon::createFromFormat(
                        '!F Y',
                        $statement->rent_month
                    );

                    return $month->format('Ym')
                        . str_pad($statement->id, 12, '0', STR_PAD_LEFT);

                } catch (\Exception $e) {
                    return '000000000000000000';
                }
            })
            ->first();

        $previousBalance = (float) ($previousStatement->balance ?? 0);

        return [
            'prev_arrears' => max($previousBalance, 0),
            'overpayment' => max(-$previousBalance, 0),
            'previous_statement_id' => $previousStatement?->id,
            'previous_balance' => $previousBalance,
        ];
    }


    public function updateEmailCount(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer|exists:pms_statements,id',
        ]);

        // Find the statement by ID and increment the email_count
        $statement = PmsStatement::find($request->id);
        $statement->increment('email_count');

        //save message
        $emailreminder = EmailReminder::create([
            'statement_id' => $request->id,
            'pms_tenant_id' => $request->tenantId,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $emailreminder->save();

        return response()->json(['message' => 'Email count updated successfully']);
    }

     public function updateWhatsappCount(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer|exists:pms_statements,id',
        ]);

        // Find the statement by ID and increment the email_count
        $statement = PmsStatement::find($request->id);
        $statement->increment('whatsapp_count');

        //save message
        $whatsappreminder = WhatsappReminder::create([
            'statement_id' => $request->id,
            'pms_tenant_id' => $request->tenantId,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $whatsappreminder->save();

        return response()->json(['message' => 'Whatsapp count updated successfully']);
    }

     public function updateSmsCount(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer|exists:pms_statements,id',
        ]);

        // Find the statement by ID and increment the email_count
        $statement = PmsStatement::find($request->id);
        $statement->increment('sms_count');

        return response()->json(['message' => 'SMS count updated successfully']);
    }

    public function updateEmailReceiptCount(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer|exists:pms_statements,id',
        ]);

        // Find the statement by ID and increment the email_count
        $statement = PmsStatement::find($request->id);
        $statement->increment('email_receipt_count');

        //save message
        $emailreceipt = EmailReceipt::create([
            'statement_id' => $request->id,
            'pms_tenant_id' => $request->tenantId,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $emailreceipt->save();

        return response()->json(['message' => 'Email receipt count updated successfully']);
    }

    public function updateWhatsappReceiptCount(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer|exists:pms_statements,id',
        ]);

        // Find the statement by ID and increment the email_count
        $statement = PmsStatement::find($request->id);
        $statement->increment('whatsapp_receipt_count');

        //save message
        $whatsappreceipt = WhatsappReceipt::create([
            'statement_id' => $request->id,
            'pms_tenant_id' => $request->tenantId,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);
        $whatsappreceipt->save();

        return response()->json([
            'message' => 'Whatsapp receipt count updated successfully',
            'data' => $whatsappreceipt
        ]);
    }


    public function bulkCreateInvoices(Request $request)
    {
        $request->validate([
            'pms_property_id' => 'required|exists:pms_properties,id',
            'rentMonth' => 'required|string',
        ]);

        $rentMonth = $request->rentMonth;
        $propertyId = $request->pms_property_id;

        try {
            $monthStart = Carbon::createFromFormat('!F Y', $rentMonth)
                ->startOfMonth();

            $monthEnd = $monthStart->copy()->endOfMonth();

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'rentMonth' => 'Invalid rent month. Expected format: December 2026.',
            ]);
        }

        $tenancies = PmsTenancy::with(['tenant', 'unit'])
            ->where('pms_property_id', $propertyId)
            ->whereNull('end_date')
            ->whereDate('start_date', '<=', $monthEnd)
            ->whereHas('tenant', function ($query) {
                $query->whereNull('consolidated_into_tenant_id');
            })
            ->whereHas('unit')
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($tenancies as $tenancy) {

            $tenant = $tenancy->tenant;
            $unit = $tenancy->unit;

            $exists = PmsStatement::where('rent_month', $rentMonth)
                ->where(function ($query) use ($tenancy, $tenant, $unit) {
                    $query->where('pms_tenancy_id', $tenancy->id)
                        ->orWhere(function ($legacyQuery) use ($tenant, $unit) {
                            $legacyQuery->where('pms_tenant_id', $tenant->id)
                                ->where('pms_unit_id', $unit->id);
                        });
                })
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            // Current month's charges only.
            $total = (float) $unit->monthly_rent
                + (float) $unit->garbage_fee
                + (float) $unit->security_fee;

            // Use the same carry-forward calculation as individual creation.
            $carryForward = $this->getPreviousStatementCarryForward(
                $tenancy,
                $rentMonth
            );

            $prevArrears = $carryForward['prev_arrears'];
            $overpayment = $carryForward['overpayment'];

            $paid = 0;

            $balance = $total
                + $prevArrears
                - $overpayment
                - $paid;

            PmsStatement::create([
                'ref_no' => 'INV' . now()->format('YmdHis') . $tenancy->id,
                'pms_property_id' => $tenancy->pms_property_id,
                'pms_tenant_id' => $tenancy->pms_tenant_id,
                'pms_unit_id' => $tenancy->pms_unit_id,
                'pms_tenancy_id' => $tenancy->id,
                'unit_number' => $unit->unit_number,
                'details' => "Rent-{$unit->unit_number}-{$rentMonth}",
                'rent_month' => $rentMonth,
                'status' => $balance <= 0 ? 1 : 0,
                'total' => $total,
                'paid' => $paid,
                'balance' => $balance,
                'prev_arrears' => $prevArrears,
                'overpayment' => $overpayment,
            ]);

            $created++;
        }

        return response()->json([
            'status' => true,
            'created' => $created,
            'skipped' => $skipped,
            'message' => 'Bulk statement generation completed.',
        ]);
    }


    public function voidStatement(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $statement = PmsStatement::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent voiding an already voided statement
            if ($statement->is_void) {
                return response()->json([
                    'message' => 'This statement has already been voided.'
                ], 422);
            }

            // Only Not Settled statements can be voided
            if ((int) $statement->status !== 0) {
                return response()->json([
                    'message' => 'Only unsettled statements can be voided. Settled and vacant statements are protected.'
                ], 422);
            }

            if ($statement->paid > 0) {
                return response()->json([
                    'message' => 'Statements with recorded payments cannot be voided. Please process a payment reversal first.'
                ], 422);
            }

            $oldValues = [
                'status' => $statement->status,
                'total' => $statement->total,
                'paid' => $statement->paid,
                'balance' => $statement->balance,
                'is_void' => $statement->is_void,
            ];

            $statement->update([
                'is_void' => true,
                'voided_at' => now(),
                'voided_by' => auth()->id(),
                'void_reason' => $validated['reason'],
            ]);

            $newValues = [
                'status' => $statement->status,
                'total' => $statement->total,
                'paid' => $statement->paid,
                'balance' => $statement->balance,
                'is_void' => true,
            ];

            InvoiceAudit::create([
                'invoice_id' => $statement->id,
                'user_id' => auth()->id(),
                'action' => 'voided',
                'description' => $validated['reason'],
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'created_at' => now(),
            ]);

            return response()->json([
                'message' => 'Statement voided successfully.',
                'statement' => $statement->fresh(),
            ]);
        });
    }

    public function statementAudit(Request $request, $id)
    {
        $statement = PmsStatement::with([
            'tenant',
            'property',
            'unit',
        ])->findOrFail($id);

        $audits = $statement->audits()
            ->with('user:id,first_name,last_name,email')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'statement' => $statement,
            'audits' => $audits,
        ]);
    }   

    public function replaceVoidedStatement(Request $request, $id)
    {

        return DB::transaction(function () use ($id) {

            // Lock the original statement
            $original = PmsStatement::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only voided statements can be replaced
            if (!$original->is_void) {
                return response()->json([
                    'status' => false,
                    'message' => 'Only voided statements can be replaced.'
                ], 422);
            }

            // Prevent multiple replacements
            if ($original->replacement_statement_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'This statement already has a replacement.'
                ], 422);
            }

            // Check for an existing active invoice
            $existingInvoice = PmsStatement::where(
                    'pms_tenancy_id',
                    $original->pms_tenancy_id
                )
                ->where('rent_month', $original->rent_month)
                ->where('is_void', false)
                ->where('id', '!=', $original->id)
                ->lockForUpdate()
                ->first();

            // Generate a fresh invoice reference
            $newReference = 'INV'
                . now()->format('YmdHis')
                . $original->pms_tenant_id;

            // Copy original billing details
            $replacement = $original->replicate();

            $replacement->ref_no = $newReference;

            // Reset payment and settlement details
            $replacement->paid = 0;

            $replacement->balance =
                (float) $replacement->total
                + (float) ($replacement->prev_arrears ?? 0)
                - (float) ($replacement->overpayment ?? 0);

            $replacement->status = $replacement->balance <= 0 ? 1 : 0;

            // Reset void information
            $replacement->is_void = false;
            $replacement->voided_at = null;
            $replacement->voided_by = null;
            $replacement->void_reason = null;

            // Link replacement to original
            $replacement->replaces_statement_id = $original->id;
            $replacement->replacement_statement_id = null;

            $replacement->save();

            // Link original to replacement
            $original->replacement_statement_id = $replacement->id;
            $original->save();

            // Audit the original statement
            InvoiceAudit::create([
                'invoice_id' => $original->id,
                'user_id' => auth()->id(),
                'action' => 'replacement_issued',
                'description' => 'Replacement invoice issued: ' . $replacement->ref_no,
                'old_values' => [
                    'replacement_statement_id' => null,
                ],
                'new_values' => [
                    'replacement_statement_id' => $replacement->id,
                    'replacement_ref_no' => $replacement->ref_no,
                ],
                'created_at' => now(),
            ]);

            // Audit the new statement
            InvoiceAudit::create([
                'invoice_id' => $replacement->id,
                'user_id' => auth()->id(),
                'action' => 'replacement_created',
                'description' => 'Replacement for invoice ' . $original->ref_no,
                'old_values' => null,
                'new_values' => [
                    'replaces_statement_id' => $original->id,
                    'replaces_ref_no' => $original->ref_no,
                    'total' => $replacement->total,
                    'paid' => 0,
                    'balance' => $replacement->balance,
                ],
                'created_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Replacement invoice created successfully.',
                'original' => $original->fresh(),
                'replacement' => $replacement->fresh(),
            ], 201);
        });
    }

    public function sendSmsActivity(
        Request $request,
        $id,
        UwaziiSmsService $uwaziiSms
    ) {
        $validated = $request->validate([
            'type' => 'required|in:reminder,receipt',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $statement = PmsStatement::with('tenant')->findOrFail($id);

        if (!$statement->tenant) {
            return response()->json([
                'status' => false,
                'message' => 'No tenant is associated with this invoice.',
            ], 422);
        }

        $phone = $statement->tenant->phone_number;

        if (!$phone) {
            return response()->json([
                'status' => false,
                'message' => 'The tenant does not have a registered phone number.',
            ], 422);
        }

        // A receipt should only be issued when a payment has been recorded.
        if ($validated['type'] === 'receipt' && (float) $statement->paid <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'There is no recorded payment for this invoice.',
            ], 422);
        }

        try {
            // Send using the server-side Uwazii service.
            $result = $uwaziiSms->sendSms(
                $phone,
                $validated['message']
            );

            // Record only after the provider reports successful processing.
            if ($validated['type'] === 'reminder') {
                $record = SmsReminder::create([
                    'statement_id' => $statement->id,
                    'pms_tenant_id' => $statement->pms_tenant_id,
                    'subject' => $validated['subject'] ?? 'Invoice Reminder',
                    'message' => $validated['message'],
                ]);
            } else {
                $record = SmsReceipt::create([
                    'statement_id' => $statement->id,
                    'pms_tenant_id' => $statement->pms_tenant_id,
                    'subject' => $validated['subject'] ?? 'Payment Receipt',
                    'message' => $validated['message'],
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => $validated['type'] === 'reminder'
                    ? 'SMS reminder processed successfully.'
                    : 'SMS receipt processed successfully.',
                'data' => $record,
                'provider_response' => $result,
            ]);

        } catch (\Throwable $e) {
            Log::error('SMS activity failed', [
                'statement_id' => $statement->id,
                'type' => $validated['type'],
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'SMS could not be processed. Please try again.',
            ], 500);
        }
    }

    public function monthlyRentStatement(Request $request)
    {
        $validated = $request->validate([
            'from_month' => 'required|date_format:Y-m',
            'to_month' => 'required|date_format:Y-m|after_or_equal:from_month',
            'property_id' => 'nullable',
        ]);

        $fromMonth = \Carbon\Carbon::createFromFormat(
            'Y-m',
            $validated['from_month']
        )->startOfMonth();

        $toMonth = \Carbon\Carbon::createFromFormat(
            'Y-m',
            $validated['to_month']
        )->startOfMonth();

        // Build month labels matching the existing database format.
        $months = [];

        $cursor = $fromMonth->copy();

        while ($cursor->lte($toMonth)) {
            $months[] = $cursor->format('F Y');
            $cursor->addMonth();
        }

        $query = PmsStatement::with([
            'property.landlord',
            'tenant',
            'unit',
        ])
        ->whereIn('rent_month', $months)
        ->where(function ($query) {
            $query->whereNull('is_void')
                ->orWhere('is_void', false);
        });

        if (
            !empty($validated['property_id']) &&
            $validated['property_id'] !== 'all'
        ) {
            $query->where(
                'pms_property_id',
                $validated['property_id']
            );
        }

        $statements = $query
            ->orderBy('pms_property_id')
            ->orderBy('rent_month')
            ->orderBy('id')
            ->get();

        // --------------------------------------------------
        // PROPERTY BREAKDOWN
        // --------------------------------------------------

        $properties = $statements
            ->groupBy('pms_property_id')
            ->map(function ($items) {

                $property = $items->first()->property;
                $landlord = $property?->landlord;

                // --------------------------------------------------
                // COMMISSION CONFIGURATION
                // Property settings take precedence.
                // Landlord settings are the fallback.
                // --------------------------------------------------

                $propertyCommission = (float) (
                    $property->commission ?? 0
                );

                $propertyFixedCommission = (float) (
                    $property->fixed_commission ?? 0
                );

                $landlordCommission = (float) (
                    $landlord->commission ?? 0
                );

                $landlordFixedCommission = (float) (
                    $landlord->fixed_commission ?? 0
                );

                $commissionRate = $propertyCommission > 0
                    ? $propertyCommission
                    : $landlordCommission;

                $fixedCommission = $propertyFixedCommission > 0
                    ? $propertyFixedCommission
                    : $landlordFixedCommission;

                $commissionType = 'none';
                $commissionAmount = 0;

                // --------------------------------------------------
                // GROUP BY RENT MONTH
                // This prevents fixed commission from being charged
                // only once for the entire selected date range.
                // --------------------------------------------------

                $monthlyGroups = $items->groupBy('rent_month');

                foreach ($monthlyGroups as $monthItems) {

                    $monthlyRent = $monthItems->sum(function ($statement) {
                        return (float) (
                            $statement->unit?->monthly_rent ?? 0
                        );
                    });

                    if ($commissionRate > 0) {

                        $commissionAmount +=
                            $monthlyRent * ($commissionRate / 100);

                        $commissionType = 'percentage';

                    } elseif ($fixedCommission > 0) {

                        // One fixed commission per property per month.
                        $commissionAmount += $fixedCommission;

                        $commissionType = 'fixed';
                    }
                }

                $commissionAmount = round($commissionAmount, 2);

                // --------------------------------------------------
                // PROPERTY FINANCIAL TOTALS
                // --------------------------------------------------

                $totalRent = $items->sum(function ($statement) {
                    return (float) (
                        $statement->unit?->monthly_rent ?? 0
                    );
                });

                $totalGarbage = $items->sum(function ($statement) {
                    return (float) (
                        $statement->unit?->garbage_fee ?? 0
                    );
                });

                $totalSecurity = $items->sum(function ($statement) {
                    return (float) (
                        $statement->unit?->security_fee ?? 0
                    );
                });

                $totalWater = $items->sum('water_bill');
                $totalElectricity = $items->sum('electricity_bill');

                $totalPaid = $items->sum('paid');
                $totalDeposits = $items->sum('deposit');

                $totalDue = $items->sum('total');
                $totalArrears = $items->sum('prev_arrears');
                $totalOverpayments = $items->sum('overpayment');
                $totalBalance = $items->sum('balance');

                // --------------------------------------------------
                // TENANT STATEMENT DETAILS
                // --------------------------------------------------

                $details = $items->values()->map(function ($statement) {

                    return [
                        'id' => $statement->id,

                        'unit_number' => $statement->unit_number
                            ?? $statement->unit?->unit_number,

                        'tenant_name' => $statement->tenant
                            ? trim(
                                ($statement->tenant->first_name ?? '') . ' ' .
                                ($statement->tenant->last_name ?? '')
                            )
                            : 'N/A',

                        'due' => (float) ($statement->total ?? 0),

                        'rent' => (float) (
                            $statement->unit?->monthly_rent ?? 0
                        ),

                        'garbage' => (float) (
                            $statement->unit?->garbage_fee ?? 0
                        ),

                        'security' => (float) (
                            $statement->unit?->security_fee ?? 0
                        ),

                        'water' => (float) ($statement->water_bill ?? 0),

                        'electricity' => (float) (
                            $statement->electricity_bill ?? 0
                        ),

                        'arrears' => (float) (
                            $statement->prev_arrears ?? 0
                        ),

                        'deposit' => (float) (
                            $statement->deposit ?? 0
                        ),

                        'overpayment' => (float) (
                            $statement->overpayment ?? 0
                        ),

                        'paid' => (float) ($statement->paid ?? 0),

                        'balance' => (float) (
                            $statement->balance ?? 0
                        ),

                        'date' => $statement->paid_at,

                        'status' => $statement->status,

                        'rent_month' => $statement->rent_month,
                    ];
                });

                return [
                    'property' => $property,

                    'commission_rate' => $commissionRate,
                    'fixed_commission' => $fixedCommission,
                    'commission_type' => $commissionType,
                    'commission_amount' => $commissionAmount,

                    'total_due' => $totalDue,
                    'total_charges' => $totalDue,

                    'total_rent' => $totalRent,
                    'total_garbage' => $totalGarbage,
                    'total_security' => $totalSecurity,
                    'total_water' => $totalWater,
                    'total_electricity' => $totalElectricity,

                    'previous_arrears' => $totalArrears,
                    'overpayments' => $totalOverpayments,
                    'total_deposits' => $totalDeposits,

                    'total_paid' => $totalPaid,
                    'total_balance' => $totalBalance,

                    'months_count' => $monthlyGroups->count(),

                    'statements' => $details,
                ];
            })
            ->values();

        // --------------------------------------------------
        // PORTFOLIO TOTALS
        // --------------------------------------------------

        $totalRent = $properties->sum('total_rent');
        $totalGarbage = $properties->sum('total_garbage');
        $totalSecurity = $properties->sum('total_security');
        $totalWater = $properties->sum('total_water');
        $totalElectricity = $properties->sum('total_electricity');

        $totalCommission = $properties->sum('commission_amount');

        $totalPaid = $properties->sum('total_paid');
        $totalDeposits = $properties->sum('total_deposits');

        $totalDue = $properties->sum('total_due');
        $totalBalance = $properties->sum('total_balance');

        // These remain placeholders until actual expense and
        // housing levy records are connected to this report.
        $expenses = 0;
        $housingLevy = 0;

        // --------------------------------------------------
        // RECONCILIATION
        // --------------------------------------------------

        $netRentCollection = $totalPaid
            - $totalCommission
            - $totalDeposits
            - $expenses
            - $housingLevy
            - $totalGarbage
            - $totalWater
            - $totalElectricity;

        $availableProperties = \App\Models\PmsProperty::orderBy('name')
        ->get(['id', 'name']);

        return response()->json([
            'status' => true,

            'from_month' => $validated['from_month'],
            'to_month' => $validated['to_month'],

            'property_id' => $validated['property_id'] ?? 'all',

            'months' => $months,
            'available_properties' => $availableProperties,

            'generated_at' => now()->format('d M Y, h:i A'),

            'summary' => [
                'total_due' => $totalDue,
                'total_charges' => $totalDue,

                'total_rent' => $totalRent,
                'total_garbage' => $totalGarbage,
                'total_security' => $totalSecurity,
                'total_water' => $totalWater,
                'total_electricity' => $totalElectricity,

                'previous_arrears' => $statements->sum('prev_arrears'),
                'overpayments' => $statements->sum('overpayment'),

                'total_deposits' => $totalDeposits,
                'total_paid' => $totalPaid,
                'total_balance' => $totalBalance,

                'total_commission' => $totalCommission,

                'properties_count' => $properties->count(),
                'statements_count' => $statements->count(),
                'months_count' => count($months),
            ],

            'reconciliation' => [
                'total_collections' => $totalPaid,
                'commission_on_rent_billed' => $totalCommission,
                'deposits_received' => $totalDeposits,

                'expenses' => $expenses,
                'housing_levy' => $housingLevy,

                'pay_garbage' => $totalGarbage,
                'pay_water' => $totalWater,
                'pay_electricity' => $totalElectricity,

                'net_rent_collection' => $netRentCollection,
            ],

            'properties' => $properties,
        ]);
    }

    public function paymentHistory($id)
{
    $statement = PmsStatement::with([
        'payments' => function ($query) {
            $query->orderBy('payment_date', 'desc')
                  ->orderBy('id', 'desc');
        }
    ])->findOrFail($id);

    return response()->json([
        'status' => true,
        'payments' => $statement->payments
    ]);
}

}