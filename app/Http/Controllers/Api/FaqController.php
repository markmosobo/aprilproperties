<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    public function store(Request $request)
    {
        $faq = Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
            'status' => 0,
        ]);

        return response()->json([
            'status' => true,
            'message' => "FAQ Created successfully!",
            'faq' => $faq
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        if($faq){
            $faq->update([
                'question' => $request->question,
                'answer' => $request->answer,
            ]);

        }
        else{
            $faq->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "FAQ Updated successfully!",
            'faq' => $faq
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        if($faq){
        $faq->delete();

        return response()->json([
            'status' => true,
            'message' => "FAQ Deleted successfully!",
        ], 200);
        }
    }     
}
