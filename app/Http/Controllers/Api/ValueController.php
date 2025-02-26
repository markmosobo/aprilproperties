<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Value;

class ValueController extends Controller
{
    public function store(Request $request)
    {
        $value = Value::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Value Created successfully!",
            'value' => $value
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $value = Value::findOrFail($id);
        if($value){
            $value->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

        }
        else{
            $value->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Team Updated successfully!",
            'team' => $team
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $value = Value::findOrFail($id);
        if($value){
        $value->delete();

        return response()->json([
            'status' => true,
            'message' => "Value Deleted successfully!",
        ], 200);
        }
    }    
}
