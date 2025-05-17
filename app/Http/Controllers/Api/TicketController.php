<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Itsupport;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;

class TicketController extends Controller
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
                \Image::make($request->image)->save(storage_path('app/public/tickets/').$photo_name);

            }else{
                $photo_name = '';
            }
        $ticket = Itsupport::create([
            'title' => $request->title,
            'content' => $request->content,
            'created_by' => $request->created_by,
            'status' => '0',
            'image_path' => $photo_name
        ]);

        //mail me as the IT support
        $title = $request->input('title');
        $content = $request->input('content');
        $email = 'mmosobo@gmail.com';
        Mail::to($email)->send(new TicketMail($title, $content));


        return response()->json([
            'status' => true,
            'message' => "Ticket Created successfully!",
            'ticket' => $ticket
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
        $ticket = Itsupport::findOrFail($id);
        if(!empty($request->image)){
            $photo_name = time().'.' . explode('/', explode(':', substr($request->image,0,strpos($request->image, ';')))[1])[1];
            \Image::make($request->image)->save(storage_path('app/public/blogs/').$photo_name);
            $ticket->update([
                'title' => $request->title,
                'content' => $request->content,
                'created_by' => $request->created_by,
                'status' => '0',
                'image_path' => $photo_name
            ]);

        }
        else{
            $ticket->update($request->all());
        }


        return response()->json([
            'status' => true,
            'message' => "Ticket Updated successfully!",
            'ticket' => $ticket
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $ticket = Itsupport::findOrFail($id);
        if($ticket){
        $ticket->delete();

        return response()->json([
            'status' => true,
            'message' => "Ticket Deleted successfully!",
        ], 200);
        }
    }

    public function single(Request $request, $id)
    {
        $ticket = Itsupport::with('author')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => "ticket",
            'ticket' => $ticket
        ], 200);
    }

    public function approve(Request $request, $id)
    {
        $ticket = Itsupport::findOrFail($id);

        if($ticket){
            $ticket->update(array('status' => 1));
            $ticket->save();
        }
    }

    public function archive(Request $request, $id)
    {
        $ticket = Itsupport::findOrFail($id);

        if($ticket){
            $ticket->update(array('status' => 2));
            $ticket->save();
        }
    }

    public function unarchive(Request $request, $id)
    {
        $ticket = Itsupport::findOrFail($id);

        if($ticket){
            $ticket->update(array('status' => 1));
            $ticket->save();
        }
    } 
    
    public function reply(Request $request, $id)
    {
        $ticket = Itsupport::findOrFail($id);
        
        $ticket->update([
            'status' => 1,
            'reply' => $request->replyText
        ]);


        return response()->json([
            'status' => true,
            'message' => "Ticket Updated successfully!",
            'ticket' => $ticket
        ], 200);
    }
    
    public function userTickets(Request $request, $id)
    {
        $usertickets = Itsupport::where('created_by', $id)->with('author')->findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => "usertickets",
            'usertickets' => $usertickets
        ], 200);
    }
    
}
