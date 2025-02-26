<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mission;

class MissionController extends Controller
{
    public function store(Request $request)
    {
        $mission = Mission::create([
            'mission' => $request->mission,
            'vision' => $request->vision,
        ]);

        return response()->json([
            'status' => true,
            'message' => "Mission Created successfully!",
            'mission' => $mission
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $mission = Mission::findOrFail($id);
        if($mission){
            $mission->update([
                'vision' => $request->vision,
                'mission' => $request->mission,
            ]);

        }
        else{
            $mission->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Mission Updated successfully!",
            'mission' => $mission
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $mission = Mission::findOrFail($id);
        if($mission){
        $mission->delete();

        return response()->json([
            'status' => true,
            'message' => "Mission Deleted successfully!",
        ], 200);
        }
    }     
}
