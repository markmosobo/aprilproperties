<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->all());
        return response()->json([
            'status' => true,
            'message' => "Profile Updated successfully!",
            'user' => $user
        ], 200);
    }

    public function changePassword(Request $request, $id)
    {
        {
            $user = User::findOrFail($id);

            if($user){
                $user->update(array('password' => Hash::make($request->new_password)));
                $user->save();
            }
            return response()->json([
                'status' => 200,
                'message' => 'Password changed successfully'
            ]);
        }
    }


    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 404,
                'message' => 'No account found with this email address.',
            ], 404);
        }

        // Generate a temporary password
        $newPassword = Str::random(12);

        // Update password
        $user->password = Hash::make($newPassword);
        $user->save();

        // Send password email
        $subject = 'Password Reset';
        $message = "Your temporary password is: $newPassword";

        try {
            Mail::to($user->email)->send(
                new ResetPasswordMail($subject, $message)
            );
        } catch (\Exception $e) {
            \Log::error('Password reset email failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'Unable to send the password reset email. Please contact support.',
            ], 500);
        }

        return response()->json([
            'status' => 200,
            'message' => 'A temporary password has been sent to your email.',
        ]);
    }

   

}
