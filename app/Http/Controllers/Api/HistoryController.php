<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\History;

class HistoryController extends Controller
{
    public function store(Request $request)
    {
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/history/').$photo_name);

        }else{
            $photo_name = '';
        }
        $history = History::create([
            'content' => $request->content,
            'image' => $photo_name
        ]);

        return response()->json([
            'status' => true,
            'message' => "History Created successfully!",
            'history' => $history
        ], 200);
    } 
    
    public function update(Request $request, $id)
    {
        $history = History::findOrFail($id);
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/history/').$photo_name);
            $history->update([
                'content' => $request->content,
                'image' => $photo_name
            ]);

        }
        else{
            $history->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "History Updated successfully!",
            'history' => $history
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $history = History::findOrFail($id);
        if($history){
        $history->delete();

        return response()->json([
            'status' => true,
            'message' => "History Deleted successfully!",
        ], 200);
        }
    }    
}
