<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/testimonials/').$photo_name);

        }else{
            $photo_name = '';
        }

        $testimonial = Testimonial::create([
            'name' => $request->name,
            'content' => $request->content,
            'image' => $photo_name
        ]);

        return response()->json([
            'status' => true,
            'message' => "Testimonial Created successfully!",
            'testimonial' => $testimonial
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if($testimonial){
            $testimonial->update([
               'name' => $request->name,
               'content' => $request->content,
            ]);

        }
        else{
            $testimonial->update($request->all());
        }

        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/testimonials/').$photo_name);
            $testimonial->update([
                'name' => $request->name,
                'content' => $request->content,
                'image' => $photo_name
            ]);

        }
        else{
            $testimonial->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Testimonial Updated successfully!",
            'testimonial' => $testimonial
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $testimonial = Testimonial::findOrFail($id);
        if($testimonial){
        $testimonial->delete();

        return response()->json([
            'status' => true,
            'message' => "Testimonial Deleted successfully!",
        ], 200);
        }
    }     
}
