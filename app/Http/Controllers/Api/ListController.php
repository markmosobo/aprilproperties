<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Property;
use App\Models\Role;
use App\Models\Category;
use App\Models\PropertyType;
use App\Models\Condition;
use App\Models\Furnishing;
use App\Models\Location;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\About;
use App\Models\Service;
use App\Models\Contact;
use App\Models\SocialLink;
use App\Models\Message;
use App\Models\Project;
use App\Models\Landlord;
use App\Models\PmsProperty;
use App\Models\PmsUnit;
use App\Models\PmsTenant;
use App\Models\PmsExpense;
use App\Models\PmsStatement;
use App\Models\Invoice;
use App\Models\Permission;
use App\Models\Payment;
use App\Models\EmailReceipt;
use App\Models\WhatsappReceipt;
use App\Models\Activity;
use App\Models\Team;
use App\Models\Value;
use App\Models\Partner;
use App\Models\Award;
use App\Models\Mission;
use App\Models\Testimonial;
use App\Models\History;
use App\Models\Faq;
use App\Models\ContactMessage;
use App\Models\Itsupport;
use Carbon\Carbon;

class ListController extends Controller
{
    public function index()
    {
        $users = User::latest()->with('role')->get();
        $whatsappreceipts = WhatsappReceipt::latest()->with('statement', 'tenant')->get();
        $emailreceipts = EmailReceipt::latest()->with('statement', 'tenant')->get();
        $properties = Property::latest()->with('type','images')->get();
        $pmsproperties = PmsProperty::latest()->with('landlord','images','units')->get();
        $saleproperties = Property::latest()->with('type','images')->where('property_status','sale')->where('status',1)->get();
        $rentproperties = Property::latest()->with('type','images')->where('property_status','rent')->where('status',1)->get();
        $featuredproperties = Property::latest()->where('featured',1)->with('type','images')->where('status','=',1)->orWhere('status','=',2)->get();
        $roles = Role::all();
        $team = Team::all();
        $values = Value::all();
        $partners = Partner::all();
        $awards = Award::all();
        $missions = Mission::all();
        $testimonials = Testimonial::all();
        $history = History::latest()->first();
        $faqs = Faq::all();
        $contactmessages = ContactMessage::all();
        $categories = Category::all();
        $propertytypes = PropertyType::all();
        $conditions = Condition::all();
        $furnishings = Furnishing::all();
        $locations = Location::all();
        $blogs = Blog::with('category')->get();
        $featuredblogs = Blog::latest()->where('featured',1)->where('status',1)->get();
        $blogcategories = BlogCategory::all();
        $abouts = About::latest()->take(1)->get();
        $services = Service::all();
        $contacts = Contact::all();
        $activities = Activity::all();
        // Get today's date
        $todayDate = Carbon::today();

        // Get today's activities
        $todayactivities = Activity::latest()->whereDate('created_at', $todayDate)->get();
        // Get the start and end date of yesterday
        $startOfYesterday = Carbon::yesterday()->startOfDay();
        $endOfYesterday = Carbon::yesterday()->endOfDay();

        // Fetch activities for yesterday in descending order (latest first)
        $yesterdayactivities = Activity::whereBetween('created_at', [$startOfYesterday, $endOfYesterday])
                                        ->orderBy('created_at', 'desc')
                                        ->get();
        // Get the start and end date of the current month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Fetch activities for the current month in descending order (latest first)
        $monthactivities = Activity::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                                   ->orderBy('created_at', 'desc')
                                   ->get();
         // Get the start and end date of the last month
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        // Fetch activities for the last month in descending order (latest first)
        $lastmonthactivities = Activity::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                                        ->orderBy('created_at', 'desc')
                                        ->get();                          
        // Get the start and end date of the current year
        $startOfYear = Carbon::now()->startOfYear();
        $endOfYear = Carbon::now()->endOfYear();

        // Fetch activities for the current year in descending order (latest first)
        $yearactivities = Activity::whereBetween('created_at', [$startOfYear, $endOfYear])
                                   ->orderBy('created_at', 'desc')
                                   ->get();
        // Get the start and end date of last year
        $startOfLastYear = Carbon::now()->subYear()->startOfYear();
        $endOfLastYear = Carbon::now()->subYear()->endOfYear();

        // Fetch activities for last year in descending order (latest first)
        $lastyearactivities = Activity::whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
                                       ->orderBy('created_at', 'desc')
                                       ->get();
        $payments = Payment::all();
        $tillpayment = Payment::where('transfer_type', 'Mpesa Till Number')
            ->orderBy('created_at', 'desc') // Sorting by 'created_at' in descending order
            ->first();
        $sociallinks = SocialLink::all();
        $landlords = Landlord::all();
        $smslandlords = Landlord::whereNotNull('phone_no')->get();
        $units = PmsUnit::all();
        $rentedunits = PmsUnit::where('status', 1)->with('property')->get();
        $vacantunits = PmsUnit::where('status', 0)->with('property')->get();
        $permissions = Permission::all();
        $statements = PmsStatement::with('property', 'tenant','unit')->latest()->get();
        $pmsinvoices = Invoice::with('property', 'tenant')->latest()->get();
        $pmstenants = PmsTenant::orderBy('id', 'desc')->with('unit','property')->get();
        $pmsrentingtenants = PmsTenant::orderBy('id', 'desc')->with('unit','property')->where('status', 1)->get();
        $pmsvacatedtenants = PmsTenant::orderBy('id', 'desc')->with('unit','property')->where('status', 0)->get();
        $pmsexpenses = PmsExpense::with('user')->latest()->get();

        $recentblogs= Blog::with('category')->orderBy('id', 'DESC')->limit(6)->get();
        $homefeaturedproperties = Property::latest()->where('featured',1)->with('type','images')->where('status',1)->limit(6)->get();
        $recentproperties = Property::inRandomOrder()->with('type','images')->where('featured',0)->where('status',1)->limit(6)->get();
        $messages = Message::latest()->where('status',0)->with('user')->get();
        $displaymessages = Message::latest()->with('user')->where('status',0)->limit(3)->get();
        $projects = Project::all();
        $homeprojects = Project::where('featured',0)->limit(4)->get();
        $homeservices = Service::latest()->limit(6)->get();
        $featuredproject = Project::latest()->where('featured',1)->limit(1)->get();
        $openproperties = Property::latest()->with('type','images')->where('status',1)->get();
        $closedproperties = Property::latest()->with('type','images')->where('status',2)->get();

        //invoices
        //get current month
        $currentMonthYear = Carbon::now()->format('F Y');
        $awaitinginvoicing = PmsStatement::latest()
            ->where(function ($query) {
                $query->whereNull('water_bill')
                    ->orWhere('water_bill', 0);
            })
            ->where('status', 0)
            ->whereMonth('created_at', Carbon::now()->month)
            ->with(['property', 'tenant', 'unit'])
            ->get();
    //     $awaitinginvoicing = PmsStatement::latest()
    // ->where('water_bill', null)
    // ->where('status', 0)
    // ->where('rent_month', 'like', '%' . $currentMonthYear . '%')
    // ->with(['property', 'tenant', 'unit'])
    // ->get();
        $lastmonthawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->whereBetween('created_at',
        [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()])->get();
        $lastninetyawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->whereBetween('created_at',
        [Carbon::now()->subDays(89)->startOfDay(), Carbon::now()->endOfDay()])->get();
        $quarterawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->whereBetween('created_at',
        [Carbon::now()->startOfQuarter(), Carbon::now()->endOfDay()])->get();
        $yearawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->whereBetween('created_at',
        [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()])->get();
        $lastyearawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->whereBetween('created_at',
        [Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear()])->get();
        $allawaitinginvoicing = PmsStatement::latest()->where('water_bill', null)->where('status',0)->with('property','tenant','unit')->get();
        $invoicestosettle = PmsStatement::latest()->whereNotNull('water_bill')->where('status',0)->with('property','tenant','unit')->get();
        $invoicestosettlesmsnotsent = PmsStatement::latest()->whereNotNull('water_bill')->where('status',0)->where('sms_status', 0)->with('property','tenant','unit')->get();
        $invoicestosettlesmssent = PmsStatement::latest()->whereNotNull('water_bill')->where('status',0)->where('sms_status', 1)->with('property','tenant','unit')->get();
        $settledinvoices = PmsStatement::latest()->whereNotNull('water_bill')->where('status',1)->with('property','tenant','unit')->get();

        //dashboard count
        $pmsPropertyCount = PmsProperty::all()->count();
        $pmsVacantPropertyCount = PmsUnit::where('status', 0)->count();
        $pmsRentedPropertyCount = PmsUnit::where('status', 1)->count();
        $usersCount = User::all()->count();
        $tenantsCount = PmsTenant::all()->count();
        $rentingTenantsCount = PmsTenant::where('status', 1)->count();
        $vacatedTenantsCount = PmsTenant::where('status', 0)->count();
        $landlordsCount = Landlord::all()->count();

        $tickets = Itsupport::with('author')->get();

        return response()->json([
            "lists" => [
                'users' => $users,
                'whatsappreceipts' => $whatsappreceipts,
                'emailreceipts' => $emailreceipts,
                'properties' => $properties,
                'roles' => $roles,
                'team' => $team,
                'values' => $values,
                'partners' => $partners,
                'awards' => $awards,
                'missions' => $missions,
                'testimonials' => $testimonials,
                'history' => $history,
                'faqs' => $faqs,
                'contactmessages' => $contactmessages,
                'categories' => $categories,
                'propertytypes' => $propertytypes,
                "conditions" => $conditions,
                'furnishings' => $furnishings,
                'locations' => $locations,
                'tickets' => $tickets,
                'blogs' => $blogs,
                'blogcategories' => $blogcategories,
                'abouts' => $abouts,
                'services' => $services,
                'homeservices' => $homeservices,
                'contacts' => $contacts,
                'activities' => $activities,
                'todayactivities' => $todayactivities,
                'yesterdayactivities' => $yesterdayactivities,
                'monthactivities' => $monthactivities,
                'lastmonthactivities' => $lastmonthactivities,
                'yearactivities' => $yearactivities,
                'lastyearactivities' => $lastyearactivities,
                'payments' => $payments,
                'tillpayment' => $tillpayment,
                'sociallinks' => $sociallinks,
                'saleproperties' => $saleproperties,
                'rentproperties' => $rentproperties,
                'featuredproperties' => $featuredproperties,
                'featuredblogs' => $featuredblogs,
                'recentblogs' => $recentblogs,
                'homefeaturedproperties' => $homefeaturedproperties,
                'recentproperties' => $recentproperties,
                'messages' =>$messages,
                'displaymessages' => $displaymessages,
                'projects' => $projects,
                'homeprojects' => $homeprojects,
                'featuredproject' => $featuredproject,
                'closedproperties' => $closedproperties,
                'openproperties' => $openproperties,
                'landlords' => $landlords,
                'smslandlords' => $smslandlords,
                'pmsproperties' => $pmsproperties,
                'units' => $units,
                'rentedunits' => $rentedunits,
                'vacantunits' => $vacantunits,
                'permissions' => $permissions,
                'pmstenants' => $pmstenants,
                'pmsrentingtenants' => $pmsrentingtenants,
                'pmsvacatedtenants' => $pmsvacatedtenants,
                'pmsexpenses' => $pmsexpenses,
                'statements' => $statements,
                'pmsinvoices' => $pmsinvoices,
                'awaitinginvoicing' => $awaitinginvoicing,
                'lastmonthawaitinginvoicing' => $lastmonthawaitinginvoicing,
                'lastninetyawaitinginvoicing' => $lastninetyawaitinginvoicing,
                'quarterawaitinginvoicing' => $quarterawaitinginvoicing,
                'yearawaitinginvoicing' => $yearawaitinginvoicing,
                'lastyearawaitinginvoicing' => $lastyearawaitinginvoicing,
                'allawaitinginvoicing' => $allawaitinginvoicing,
                'invoicestosettle' => $invoicestosettle,
                'invoicestosettlesmsnotsent' => $invoicestosettlesmsnotsent,
                'invoicestosettlesmssent' => $invoicestosettlesmssent,
                'settledinvoices' => $settledinvoices,

                'pmspropertycount' => $pmsPropertyCount,
                'pmsvacantpropertycount' => $pmsVacantPropertyCount,
                'pmsrentedpropertycount' => $pmsRentedPropertyCount,
                'userscount' => $usersCount,
                'landlordscount' => $landlordsCount,
                'tenantscount' => $tenantsCount,
                'rentingtenantscount' => $rentingTenantsCount,
                'vacatedtenantscount' => $vacatedTenantsCount,

                
            ]
        ]);

    }

public function permissions()
{
    $permissions = Permission::orderBy('name', 'asc')->get();

    return response()->json([
        'status' => true,
        'message' => 'Permissions retrieved successfully.',
        'permissions' => $permissions,
    ], 200);
}

    public function editPermission(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        if ($permission) {
                $permission->update([
                    'code' => $request->code,
                    'name' => $request->name
                ]);                   
                

            return response()->json([
                'status' => true,
                'message' => "Permission Updated successfully!",
                'permission' => $permission
            ], 200);
        }
    }

    public function destroy(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        if($permission){
        $permission->delete();

        return response()->json([
            'status' => true,
            'message' => "Permission Deleted successfully!",
        ], 200);
        }
    }

    public function savePermission(Request $request)
    {
        $permission = Permission::create([
            'code' => $request->code,
            'name' => $request->name,             
        ]);

        return response()->json([
            'status' => true,
            'message' => "Permission Created successfully!",
            'permission' => $permission
        ], 200);

            
    }

    public function awaiting()
    {

            $awaitinginvoicing = PmsStatement::latest()
            ->where(function ($query) {
                $query->whereNull('water_bill');
            })
            ->where('status', 0)
            ->whereMonth('created_at', Carbon::now()->month)
            ->with(['property', 'tenant', 'unit'])
            ->get();


            $pmstenants = PmsTenant::whereNull('consolidated_into_tenant_id')
                ->orderBy('id', 'desc')
                ->with(['unit', 'property'])
                ->get();

        $pmsexpenses = PmsExpense::with('user')
            ->latest()
            ->get();

        $pmsproperties = PmsProperty::latest()
        ->with('landlord', 'images', 'units')
        ->get();
    

        return response()->json([
            'awaitinginvoicing' => $awaitinginvoicing,
            'pmstenants'        => $pmstenants,
            'pmsexpenses'       => $pmsexpenses,
            'pmsproperties'       => $pmsproperties,
        ]);
    }

    public function getInvoicesToSettle(Request $request)
    {
        $search = trim($request->input('search', ''));

        $query = PmsStatement::query()
            ->where('status', 0)
            ->whereNotNull('water_bill')
            ->with([
                'property:id,name,account_number,paybill_number',
                'tenant:id,first_name,last_name,phone_number,email_address',
                'unit:id,unit_number,account_number,paybill_number,monthly_rent,security_fee,garbage_fee,type',
            ])
            ->withCount([
                'smsReminders',
                'smsReceipts',
            ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('details', 'like', "%{$search}%")
                    ->orWhere('ref_no', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tenant) use ($search) {
                        $tenant->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('property', function ($property) use ($search) {
                        $property->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('unit', function ($unit) use ($search) {
                        $unit->where('unit_number', 'like', "%{$search}%");
                    });
            });
        }

        return response()->json(
            $query->orderByDesc('id')->paginate(50)
        );
    }

    public function settledInvoices()
    {
        $settledinvoices = PmsStatement::latest()
            ->whereNotNull('water_bill')
            ->where('status', 1)
            ->with(['property', 'tenant', 'unit'])
            ->get();

        $pmsexpenses = PmsExpense::with('user')->latest()->get();

        return response()->json([
            'settledinvoices' => $settledinvoices,
            'pmsexpenses'     => $pmsexpenses,
        ]);
    }

    public function landlords()
    {
        $landlords = Landlord::latest()->get();

        return response()->json([
            'landlords' => $landlords
        ]);
    }

    public function dashboard()
    {
        /* =============================
         | COUNTS
         ============================= */
        $pmsPropertyCount = PmsProperty::all()->count();
        $pmsVacantPropertyCount = PmsUnit::where('status', 0)->count();
        $pmsRentedPropertyCount = PmsUnit::where('status', 1)->count();
        $usersCount = User::all()->count();
        $tenantsCount = PmsTenant::all()->count();
        $rentingTenantsCount = PmsTenant::where('status', 1)->count();
        $vacatedTenantsCount = PmsTenant::where('status', 0)->count();
        $landlordsCount = Landlord::all()->count();

        /* =============================
         | INVOICE COUNTS
         ============================= */
        $allAwaitingInvoicing = PmsStatement::whereNull('water_bill')
            ->where('status', 0)
            ->get();

        $invoicesToSettle = PmsStatement::whereNotNull('water_bill')
            ->where('status', 0)
            ->get();

        $settledInvoices = PmsStatement::where('status', 1)->get();



        return response()->json([
            'dashboard' => [
                'pmspropertycount' => $pmsPropertyCount,
                'pmsvacantpropertycount' => $pmsVacantPropertyCount,
                'pmsrentedpropertycount' => $pmsRentedPropertyCount,

                'userscount' => $usersCount,
                'landlordscount' => $landlordsCount,
                'tenantscount' => $tenantsCount,
                'rentingtenantscount' => $rentingTenantsCount,
                'vacatedtenantscount' => $vacatedTenantsCount,

                'allawaitinginvoicing' => $allAwaitingInvoicing,
                'invoicestosettle' => $invoicesToSettle,
                'settledinvoices' => $settledInvoices,

            ]
        ]);
    }

    public function properties()
    {
        $pmsproperties = PmsProperty::latest()
            ->with(['landlord', 'images', 'units'])
            ->get();

        $landlords = Landlord::all();

        return response()->json([
            'pmsproperties' => $pmsproperties,
            'landlords' => $landlords,
        ]);
    }

public function rentedUnits()
{
    $rentedunits = PmsUnit::where('status', 1)
        ->with([
            'property:id,name,landlord_id,paybill_number,account_number'
        ])
        ->orderBy('pms_property_id')
        ->orderBy('unit_number')
        ->get()
        ->map(function ($unit) {
            return [
                'id' => $unit->id,
                'unit_number' => $unit->unit_number,
                'type' => $unit->type,

                // Property details
                'property_id' => $unit->pms_property_id,
                'property_name' => $unit->property?->name,

                // Financial details
                'monthly_rent' => (float) $unit->monthly_rent,
                'deposit' => (float) $unit->deposit,
                'garbage_fee' => (float) $unit->garbage_fee,
                'security_fee' => (float) $unit->security_fee,

                // Payment details
                'paybill_number' => $unit->paybill_number
                    ?: $unit->property?->paybill_number,

                'account_number' => $unit->account_number
                    ?: $unit->property?->account_number,

                // Utility details
                'water_meter' => $unit->water_meter,
                'electricity_meter' => $unit->electricity_meter,

                // Status
                'status' => $unit->status,
                'status_label' => 'Rented',
            ];
        });

    return response()->json([
        'success' => true,
        'total' => $rentedunits->count(),
        'rentedunits' => $rentedunits,
    ]);
}

    public function vacantUnits()
    {
        $vacantunits = PmsUnit::where('status', 0)
        ->with('property')
        ->get();


        return response()->json([
            'vacantunits' => $vacantunits,
        ]);
    }   

public function tenants(Request $request)
{
    $search = trim($request->input('search', ''));

    $perPage = (int) $request->input('per_page', 15);
    $perPage = min(max($perPage, 10), 100);

    $pmsproperties = PmsProperty::latest()
        ->with('landlord', 'images', 'units')
        ->get();

    $units = PmsUnit::all();

    $pmstenants = PmsTenant::primaryProfiles()
        ->with([
            'property',
            'unit',
            'activeTenancies',
            'consolidatedProfiles'
        ])
        ->when($search !== '', function ($query) use ($search) {

            $like = '%' . $search . '%';

            $query->where(function ($q) use ($like, $search) {

                $q->where('first_name', 'LIKE', $like)
                    ->orWhere('middle_name', 'LIKE', $like)
                    ->orWhere('last_name', 'LIKE', $like)
                    ->orWhere('id_number', 'LIKE', $like)
                    ->orWhere('phone_number', 'LIKE', $like)
                    ->orWhere('email_address', 'LIKE', $like)

                    ->orWhereHas('property', function ($propertyQuery) use ($like) {
                        $propertyQuery->where('name', 'LIKE', $like);
                    })

                    ->orWhereHas('unit', function ($unitQuery) use ($like) {
                        $unitQuery->where('unit_number', 'LIKE', $like);
                    });

                $status = strtolower($search);

                if (in_array($status, ['renting', 'active'], true)) {
                    $q->orWhere('status', 1);
                } elseif ($status === 'vacated') {
                    $q->orWhere('status', 0);
                } elseif ($status === 'closed') {
                    $q->orWhere('status', 2);
                }
            });
        })
        ->orderBy('first_name')
        ->orderBy('id')
        ->paginate($perPage)
        ->withQueryString();

    return response()->json([
        'pmsproperties' => $pmsproperties,
        'units' => $units,
        'pmstenants' => $pmstenants,
    ]);
}

public function tenantDuplicates()
{
    $tenants = PmsTenant::primaryProfiles()
        ->with([
            'property',
            'unit',
            'activeTenancies',
            'consolidatedProfiles'
        ])
        ->get();

    $duplicateGroups = $tenants
        ->groupBy(function ($tenant) {

            $fullName = [
                $tenant->first_name,
                $tenant->middle_name,
                $tenant->last_name
            ];

            $fullName = collect($fullName)
                ->filter()
                ->implode(' ');

            $fullName = strtolower($fullName);
            $fullName = preg_replace('/\s+/', ' ', trim($fullName));

            $phone = preg_replace(
                '/\D/',
                '',
                (string) ($tenant->phone_number ?? '')
            );

            if (!$fullName || !$phone) {
                return 'unique_' . $tenant->id;
            }

            return $fullName . '|' . $phone;
        })
        ->filter(function ($group) {
            return $group->count() > 1;
        })
        ->values();

    return response()->json([
        'duplicateGroups' => $duplicateGroups
    ]);
}

    public function rentingTenants()
    {
        $pmsproperties = PmsProperty::latest()->with('landlord','images','units')->get();

        $pmsrentingtenants = PmsTenant::orderBy('id', 'desc')
            ->with('unit','property')
            ->where('status', 1)
            ->get();

        return response()->json([
            'pmsproperties' => $pmsproperties,
            'pmsrentingtenants' => $pmsrentingtenants
        ]);
    }

    public function vacatedTenants()
    {
        $pmsproperties = PmsProperty::latest()->with('landlord','images','units')->get();

        $pmsvacatedtenants = PmsTenant::orderBy('id', 'desc')
            ->with('unit','property')
            ->where('status', 0)
            ->get();

        return response()->json([
            'pmsproperties' => $pmsproperties,
            'pmsvacatedtenants' => $pmsvacatedtenants
        ]);
    }

    public function expenses()
    {
        // Get latest expenses with user relationship
        $pmsexpenses = PmsExpense::with('user')->latest()->get();

        // Get all units with property relationship
        $units = PmsUnit::with('property')->get();

        // Get all tenants with unit and property
        $pmstenants = PmsTenant::orderBy('id', 'desc')->with('unit', 'property')->get();

        // Get all properties with landlord, images, and units
        $pmsproperties = PmsProperty::latest()->with('landlord', 'images', 'units')->get();

        // Return as JSON
        return response()->json([
            'pmsexpenses' => $pmsexpenses,
            'units' => $units,
            'pmstenants' => $pmstenants,
            'pmsproperties' => $pmsproperties,
        ]);
    }

    public function payments()
    {
        return response()->json([
            'lists' => [
                'payments' => Payment::orderBy('id')->get(),
                'contacts' => Contact::orderBy('id')->get(),
            ]
        ], 200);
    }

    public function contacts()
    {
        return response()->json([
            'lists' => [
                'contacts' => Contact::orderBy('id')->get(),
            ]
        ], 200);
    }    

public function users()
{
    $users = User::latest()->with('role')->get();

    $permissions = Permission::select(
        'id',
        'module',
        'code',
        'name'
    )
    ->orderBy('module')
    ->orderBy('name')
    ->get();

    return response()->json([
        'users' => $users,
        'roles' => Role::orderBy('id')
        ->get(['id', 'name', 'slug']),
        'permissions' => $permissions,
    ]);
}   

    public function todayActivities()
    {
        // Get today's date
        $todayDate = Carbon::today();

        // Get today's activities
        $todayactivities = Activity::latest()->whereDate('created_at', $todayDate)->get();

        // Return as JSON
        return response()->json([
            'todayactivities' => $todayactivities,
        ]);
    }
    
    public function yesterdayActivities()
    {
        // Get the start and end date of yesterday
        $startOfYesterday = Carbon::yesterday()->startOfDay();
        $endOfYesterday = Carbon::yesterday()->endOfDay();

        // Fetch activities for yesterday in descending order (latest first)
        $yesterdayactivities = Activity::whereBetween('created_at', [$startOfYesterday, $endOfYesterday])
                                        ->orderBy('created_at', 'desc')
                                        ->get();

        // Return as JSON
        return response()->json([
            'yesterdayactivities' => $yesterdayactivities,
        ]);
    }
    
    public function monthActivities()
    {
        // Get the start and end date of the current month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Fetch activities for the current month in descending order (latest first)
        $monthactivities = Activity::whereBetween('created_at', [$startOfMonth, $endOfMonth])
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        // Return as JSON
        return response()->json([
            'monthactivities' => $monthactivities,
        ]);
    }
    
    public function lastMonthActivities()
    {
         // Get the start and end date of the last month
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        // Fetch activities for the last month in descending order (latest first)
        $lastmonthactivities = Activity::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                                        ->orderBy('created_at', 'desc')
                                        ->get();

        // Return as JSON
        return response()->json([
            'lastmonthactivities' => $lastmonthactivities,
        ]);
    }
    
    public function yearActivities()
    {
        $yearactivities = Activity::whereYear('created_at', now()->year)
            ->latest() // shorthand for orderBy('created_at', 'desc')
            ->get();


        // Return as JSON
        return response()->json([
            'yearactivities' => $yearactivities,
        ]);
    }
    
    public function lastYearActivities()
    {
        // Get the start and end date of last year
        $startOfLastYear = Carbon::now()->subYear()->startOfYear();
        $endOfLastYear = Carbon::now()->subYear()->endOfYear();

        // Fetch activities for last year in descending order (latest first)
        $lastyearactivities = Activity::whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
                                       ->orderBy('created_at', 'desc')
                                       ->get();

        // Return as JSON
        return response()->json([
            'lastyearactivities' => $lastyearactivities,
        ]);
    }
    
    public function activities()
    {
        $activities = Activity::all();

        // Return as JSON
        return response()->json([
            'activities' => $activities,
        ]);
    }   
    
public function tickets()
{
    $tickets = Itsupport::select([
            'id',
            'title',
            'content',
            'status',
            'image_path',
            'created_by',
            'created_at',
        ])
        ->with('author:id,first_name,last_name')
        ->latest('id')
        ->get();

    return response()->json([
        'tickets' => $tickets
    ]);
}

public function userTickets($id)
{
    $tickets = Itsupport::select([
            'id',
            'title',
            'content',
            'status',
            'image_path',
            'created_by',
            'created_at',
        ])
        ->where('created_by', $id)
        ->with('author:id,first_name,last_name')
        ->latest('id')
        ->get();

    return response()->json([
        'usertickets' => $tickets
    ]);
}    
}
