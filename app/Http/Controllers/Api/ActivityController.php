<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;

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

    public function userDashboardActivities(Request $request, $id)
    {
        // Retrieve the user by ID and check if they exist
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Fetch the latest 6 activities of the user
        $userdashboardactivities = Activity::where('user_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        return response()->json([
            'status' => true,
            'userdashboardactivities' => $userdashboardactivities
        ]);
    }

    public function userActivities(Request $request, $id)
    {
        // Retrieve the user by ID and check if they exist
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        $useractivities = Activity::latest()->where('user_id', $user->id)->get();
        // Get today's date
        $todayDate = Carbon::today();

        // Get today's activities
        $usertodayactivities = Activity::latest()->where('user_id', $user->id)->whereDate('created_at', $todayDate)->get();
        // Get the start and end date of yesterday
        $startOfYesterday = Carbon::yesterday()->startOfDay();
        $endOfYesterday = Carbon::yesterday()->endOfDay();

        // Fetch activities for yesterday in descending order (latest first)
        $useryesterdayactivities = Activity::where('user_id', $user->id)->whereBetween('created_at', [$startOfYesterday, $endOfYesterday])
                                        ->orderBy('created_at', 'desc')
                                        ->get();
        // Get the start and end date of the current month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Fetch activities for the current month in descending order (latest first)
        $usermonthactivities = Activity::where('user_id', $user->id)->
                                    whereBetween('created_at', [$startOfMonth, $endOfMonth])
                                   ->orderBy('created_at', 'desc')
                                   ->get();
         // Get the start and end date of the last month
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        // Fetch activities for the last month in descending order (latest first)
        $userlastmonthactivities = Activity::where('user_id', $user->id)->
                                        whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
                                        ->orderBy('created_at', 'desc')
                                        ->get();                          
        // Get the start and end date of the current year
        $startOfYear = Carbon::now()->startOfYear();
        $endOfYear = Carbon::now()->endOfYear();

        // Fetch activities for the current year in descending order (latest first)
        $useryearactivities = Activity::where('user_id', $user->id)->
                                    whereBetween('created_at', [$startOfYear, $endOfYear])
                                   ->orderBy('created_at', 'desc')
                                   ->get();
        // Get the start and end date of last year
        $startOfLastYear = Carbon::now()->subYear()->startOfYear();
        $endOfLastYear = Carbon::now()->subYear()->endOfYear();

        // Fetch activities for last year in descending order (latest first)
        $userlastyearactivities = Activity::where('user_id', $user->id)->
                                        whereBetween('created_at', [$startOfLastYear, $endOfLastYear])
                                       ->orderBy('created_at', 'desc')
                                       ->get();

        return response()->json([
            'status' => true,
                'useractivities' => $useractivities,
                'usertodayactivities' => $usertodayactivities,
                'useryesterdayactivities' => $useryesterdayactivities,
                'usermonthactivities' => $usermonthactivities,
                'userlastmonthactivities' => $userlastmonthactivities,
                'useryearactivities' => $useryearactivities,
                'userlastyearactivities' => $userlastyearactivities,
        ]);                               

    }
  
}
