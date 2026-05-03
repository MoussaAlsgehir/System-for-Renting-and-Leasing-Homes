<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller
{
    public function send(User $user,string $type)
    {
        if (!$user || !$user->email) {
            return response()->json(['message' => 'Invalid user or email'], 400);
        }

        $otpCode = random_int(100000, 999999);

        Otp::create([
            'user_id'    => $user->id,
            'otp'        => $otpCode,
            'type'       => $type,
            'expires_at' => now()->addMinutes(15),
            'is_active'  => true,
        ]);

        try {
            Mail::raw("Your $type OTP is: $otpCode", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Your OTP');
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to send OTP'], 500);
        }

        return response()->json(['message' => 'OTP sent successfully'], 200);
    }

    public function verify(Request $request)
    {
        $request->validate([
           'phone'=>'required|string|regex:/^09[0-9]{8}$/|exists:users,phone',
            'otp' => 'required|digits:6',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'status'  => 0,
            ], 404);
        }

        Otp::where('user_id', $user->id)
            ->where('expires_at', '<', now())
            ->delete();

        $otp = Otp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->where('type', 'login')
            ->where('is_active', true)
            ->where('expires_at', '>=', now())
            ->first();

        if (!$otp) {
            return response()->json([
                'message' => 'Invalid or expired OTP',
                'status'  => 0,
            ], 400);
        }

        if ($user->status !== 'active') {
            return response()->json([
                "message" => "Your account is not approved yet",
                "status"  => 0
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;


        $otp->delete();

        return response()->json([
            'message' => 'OTP verified successfully',
            'status'  => 1,
            'data'    => new UserResource($user),
            'token'   => $token,
        ], 200);
    }
}
