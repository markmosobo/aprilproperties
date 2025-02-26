<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function update(Request $request,  $id)
    {
        $contactmessage = ContactMessage::findOrFail($id);

        if($contactmessage){
            $contactmessage->update(array('status' => 1));
            $contactmessage->save();
        }

        return response()->json([
            'status' => true,
            'message' => "Message Updated successfully!",
            'contactmessage' => $contactmessage
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        $contactmessage = ContactMessage::findOrFail($id);
        if($contactmessage){
        $contactmessage->delete();

        return response()->json([
            'status' => true,
            'contactmessage' => "Contact Deleted successfully!",
        ], 200);
        }
    }

}
