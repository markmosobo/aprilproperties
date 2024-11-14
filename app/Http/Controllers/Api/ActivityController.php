<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
        $activity = Activity::create([
            'description' => $request->description,
            'user_id' => $request->user_id
        ]);
        $activity->save();

        return response()->json([
            'status' => true,
            'activity' => $activity
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);
        if($activity){
        $activity->delete();

        return response()->json([
            'status' => true,
            'message' => "Activity Deleted successfully!",
        ], 200);
        }
    }

    public function dashboardActivities(Request $request)
    {
        $dashboardactivities = Activity::latest()->limit(6)->get();

        return response()->json([
            'status' => true,
            'dashboardactivities' => $dashboardactivities
        ]);
    }
}
