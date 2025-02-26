<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/team/').$photo_name);

        }else{
            $photo_name = '';
        }
        $team = Team::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'biography' => $request->biography,
            'description' => $request->description,
            'phone_number' => $request->phone_number,
            'email_address' => $request->email_address,
            'status' => 0,
            'image' => $photo_name
        ]);

        return response()->json([
            'status' => true,
            'message' => "Team Created successfully!",
            'team' => $team
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/team/').$photo_name);
            $team->update([
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'biography' => $request->biography,
                'description' => $request->description,
                'phone_number' => $request->phone_number,
                'email_address' => $request->email_address,
                'image' => $photo_name
            ]);

        }
        else{
            $team->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Team Updated successfully!",
            'team' => $team
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $team = Team::findOrFail($id);
        if($team){
        $team->delete();

        return response()->json([
            'status' => true,
            'message' => "Team Deleted successfully!",
        ], 200);
        }
    }    
}
