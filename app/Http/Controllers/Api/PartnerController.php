<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function store(Request $request)
    {
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/partners/').$photo_name);

        }else{
            $photo_name = '';
        }
        $partner = Partner::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $photo_name
        ]);

        return response()->json([
            'status' => true,
            'message' => "Partner Created successfully!",
            'partner' => $partner
        ], 200);
    }

    public function update(Request $request, $id)
    {

        $partner = Partner::findOrFail($id);
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/partners/').$photo_name);
            $partner->update([
                'name' => $request->name,
                'description' => $request->description,
                'image' => $photo_name
            ]);

        }
        else{
            $partner->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Partner Updated successfully!",
            'partner' => $partner
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);
        if($partner){
        $partner->delete();

        return response()->json([
            'status' => true,
            'message' => "Partner Deleted successfully!",
        ], 200);
        }
    }    
}
