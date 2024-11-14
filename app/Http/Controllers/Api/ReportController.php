<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsStatement;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        
        $december = 'December ' . Carbon::now()->format('Y');
        $november = 'November ' . Carbon::now()->format('Y');
        $october = 'October ' . Carbon::now()->format('Y');
        $september = 'September ' . Carbon::now()->format('Y');
        $august = 'August ' . Carbon::now()->format('Y');
        $july = 'July ' . Carbon::now()->format('Y');
        $june = 'June ' . Carbon::now()->format('Y');
        $may = 'May ' . Carbon::now()->format('Y');
        $april = 'April ' . Carbon::now()->format('Y');
        $march = 'March ' . Carbon::now()->format('Y');
        $february = 'February ' . Carbon::now()->format('Y');
        $january = 'January ' . Carbon::now()->format('Y');

        $decemberyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $december)->get();
        $decemberyearrevenue = $decemberyearinvoices->sum('unit.monthly_rent');

        $novemberyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $november)->get();
        $novemberyearrevenue = $novemberyearinvoices->sum('unit.monthly_rent');

        $octoberyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $october)->get();
        $octoberyearrevenue = $octoberyearinvoices->sum('unit.monthly_rent');

        $septemberyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $september)->get();
        $septemberyearrevenue = $septemberyearinvoices->sum('unit.monthly_rent');

        $augustyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $august)->get();
        $augustyearrevenue = $augustyearinvoices->sum('unit.monthly_rent');

        $julyyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $july)->get();
        $julyyearrevenue = $julyyearinvoices->sum('unit.monthly_rent');

        $juneyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $june)->get();
        $juneyearrevenue = $juneyearinvoices->sum('unit.monthly_rent');

        $mayyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $may)->get();
        $mayyearrevenue = $mayyearinvoices->sum('unit.monthly_rent');

        $aprilyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $april)->get();
        $aprilyearrevenue = $aprilyearinvoices->sum('unit.monthly_rent');

        $marchyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $march)->get();
        $marchyearrevenue = $marchyearinvoices->sum('unit.monthly_rent');

        $februaryyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $february)->get();
        $februaryyearrevenue = $februaryyearinvoices->sum('unit.monthly_rent');

        $januaryyearinvoices = PmsStatement::latest()->whereNotNull('water_bill')->with('tenant','property','unit')->where('rent_month', $january)->get();
        $januaryyearrevenue = $januaryyearinvoices->sum('unit.monthly_rent');

        return response()->json([
            'status' => true,
            'decemberyearrevenue' => $decemberyearrevenue,
            'novemberyearrevenue' => $novemberyearrevenue,
            'octoberyearrevenue' => $octoberyearrevenue,
            'septemberyearrevenue' => $septemberyearrevenue,
            'augustyearrevenue' => $augustyearrevenue,
            'julyyearrevenue' => $julyyearrevenue,
            'juneyearrevenue' => $juneyearrevenue,
            'mayyearrevenue' => $mayyearrevenue,
            'aprilyearrevenue' => $aprilyearrevenue,
            'marchyearrevenue' => $marchyearrevenue,
            'februaryyearrevenue' => $februaryyearrevenue,
            'januaryyearrevenue' => $januaryyearrevenue,
        ], 200);

    }
}
