<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\User;
use Carbon\Carbon;

class ActivityController extends Controller
{
    /**
     * Store an activity record.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $activity = Activity::create([
            'description' => $validated['description'],
            'user_id' => $validated['user_id'],
        ]);

        return response()->json([
            'status' => true,
            'activity' => $activity
        ]);
    }

    /**
     * Delete an activity record.
     */
    public function destroy(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $activity->delete();

        return response()->json([
            'status' => true,
            'message' => 'Activity deleted successfully!'
        ], 200);
    }

    /**
     * Latest six activities for the dashboard.
     */
    public function dashboardActivities(Request $request)
    {
        $dashboardactivities = Activity::latest()
            ->limit(6)
            ->get();

        return response()->json([
            'status' => true,
            'dashboardactivities' => $dashboardactivities
        ]);
    }

    /**
     * Latest six activities belonging to a particular user.
     */
    public function userDashboardActivities(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        $userdashboardactivities = Activity::where('user_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        return response()->json([
            'status' => true,
            'userdashboardactivities' => $userdashboardactivities
        ]);
    }

    /**
     * User activity history with date filtering and pagination.
     *
     * GET /api/useractivities/{id}?from_date=2026-12-01&to_date=2026-12-30&page=1
     */
    public function userActivities(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Validate optional date filters.
        $validated = $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ]);

        // Base query for this user.
        $query = Activity::where('user_id', $user->id);

        // Apply the start date.
        if (!empty($validated['from_date'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $validated['from_date']
            );
        }

        // Apply the end date.
        if (!empty($validated['to_date'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $validated['to_date']
            );
        }

        // Paginate the matching records.
        $useractivities = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Overall activity count, independent of the selected dates.
        $totalActivities = Activity::where('user_id', $user->id)
            ->count();

        // Today's activity count, independent of the selected dates.
        $todayActivities = Activity::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();

        return response()->json([
            'status' => true,
            'user' => $user,

            'useractivities' => $useractivities,

            'total_activities' => $totalActivities,
            'today_activities' => $todayActivities,
        ]);
    }
}
