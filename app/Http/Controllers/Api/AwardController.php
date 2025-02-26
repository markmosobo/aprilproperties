<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Award;

class AwardController extends Controller
{
    public function store(Request $request)
    {
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/awards/').$photo_name);

        }else{
            $photo_name = '';
        }

        $award = Award::create([
            'name' => $request->name,
            'address' => $request->address,
            'image' => $photo_name,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Award Created successfully!",
            'award' => $award
        ], 200);
    }

    public function update(Request $request, $id)
    {

    $award = Award::findOrFail($id);
    if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/awards/').$photo_name);
            $award->update([
                'name' => $request->name,
                'address' => $request->address,
                'image' => $photo_name,
                'description' => $request->description,
            ]);

        }
        else{
            $award->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Award Updated successfully!",
            'award' => $award
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $award = Award::findOrFail($id);
        if($award){
        $award->delete();

        return response()->json([
            'status' => true,
            'message' => "Award Deleted successfully!",
        ], 200);
        }
    }     
}
