<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function search(Request $request){
        $data = $request->all();
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $properties = Property::query()
            ->where('title', 'LIKE', "%{$search}%")
            ->orWhere('description','LIKE', "%{$search}%")
            ->orWhere('address','LIKE', "%{$search}%")
            ->orWhere('estate_name','LIKE', "%{$search}%")
            ->orWhere('location','LIKE', "%{$search}%")
            ->orWhere('description','LIKE', "%{$search}%")
            ->orWhere('category_id', $categoryId)
            ->get();

        return response()->json([
            'status' => 'success',
            'properties' => $properties
        ]);
    }

    public function sendSms(Request $request)
    {
        $token = $request->token;
        $tenantName = $request->tenantName;        
        $dueAmount = $request->dueAmount;        
        $dueWater = $request->dueWater;        
        $number = $request->number;

        // // Clean the phone number and ensure it has the 254 prefix
        // if (substr($number, 0, 1) === '0') {
        //     // Remove the leading zero and add the 254 prefix
        //     $number = '254' . substr($number, 1);
        // } elseif (substr($number, 0, 3) !== '254') {
        //     // If the number is not already prefixed with 254, add it
        //     $number = '254' . $number;
        // }

        // Create the personalized message
        $message = "Hello $tenantName, your invoice is ready. Amount due: $dueAmount, including water charges of $dueWater. Please make the payment by the due date. Thank you.";
       
        $data = json_encode(array (
            array (
                'number' => array($number),
                'senderID' => 'Uwazii',
                'text' => $message,
                'type' => 'sms'
            ),
        ));
        var_dump($data);
        
        $url = "https://restapi.uwaziimobile.com/v1/send";
        $curl = curl_init($url); 
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); 
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $headers = array();
        $headers[] = "Content-Type: application/json";
        $headers[] = "X-Access-Token: ".$token;  
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($curl);
        curl_close($curl);
       
        $result = json_decode($response,true);
        print_r($result);
    }

    public function sendTenantSms(Request $request)
    {
        $token = $request->token;
        $message = $request->message;        
        $number = $request->number;
       
        $data = json_encode(array (
            array (
                'number' => array($number),
                'senderID' => 'Uwazii',
                'text' => $message,
                'type' => 'sms'
            ),
        ));
        var_dump($data);
        
        $url = "https://restapi.uwaziimobile.com/v1/send";
        $curl = curl_init($url); 
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); 
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $headers = array();
        $headers[] = "Content-Type: application/json";
        $headers[] = "X-Access-Token: ".$token;  
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($curl);
        curl_close($curl);
       
        $result = json_decode($response,true);
        print_r($result);
    }

    public function sendLandlordSms(Request $request)
    {
        $token = $request->token;
        $message = $request->message;        
        $number = $request->number;
       
        $data = json_encode(array (
            array (
                'number' => array($number),
                'senderID' => 'Uwazii',
                'text' => $message,
                'type' => 'sms'
            ),
        ));
        var_dump($data);
        
        $url = "https://restapi.uwaziimobile.com/v1/send";
        $curl = curl_init($url); 
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 1); 
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2); 
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $headers = array();
        $headers[] = "Content-Type: application/json";
        $headers[] = "X-Access-Token: ".$token;  
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($curl);
        curl_close($curl);
       
        $result = json_decode($response,true);
        print_r($result);
    }

    public function universalSearch(Request $request)
    {
        $query = $request->input('query');
        if (!$query) {
            return response()->json([]);
        }

        $results = [];
        $searchables = [
            'landlords' => ['first_name', 'last_name', 'email', 'phone_no', 'id_number', 'address', 'commission', 'fixed_commission'],
            'pms_properties' => ['name', 'units_no'],
            'pms_tenants' => ['first_name', 'middle_name', 'last_name', 'id_number', 'phone_number', 'email_address'],
            'pms_expenses' => ['ref_no', 'payment_type', 'paid_to', 'amount_paid'],
            'pms_statements' => ['ref_no', 'details', 'payment_method', 'mpesa_code', 'total', 'paid', 'balance'],
            'pms_units' => ['unit_number', 'type', 'deposit', 'monthly_rent', 'garbage_fee'],
            'payments' => ['bank_name', 'account_name', 'account_number', 'paybill_number', 'transfer_type'],
            'contacts' => ['address', 'phone', 'email', 'phone_2']
        ];

        foreach ($searchables as $table => $columns) {
            $queryBuilder = DB::table($table);

            foreach ($columns as $column) {
                $queryBuilder->orWhere($column, 'LIKE', "%{$query}%");
            }

            // Limit the number of results per table to avoid performance issues
            $tableResults = $queryBuilder->limit(10)->get();
            if ($tableResults->isNotEmpty()) {
                foreach ($tableResults as $result) {
                    $results[] = [
                        'table' => $table,
                        'result' => (array) $result, // Ensure the result is an array
                    ];
                }
            }
        }

        return response()->json($results);
    }

}
