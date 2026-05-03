<?php

namespace App\Http\Controllers;


use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\OtpController;
use App\Models\Otp;
use App\Models\Profile;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request)
    {

        $user=User::where('email',$request->email)->first();
        if($user){
        app(OtpController::class)->send($user, 'registration');

        return response()->json([
            'message' => 'Account already registered. A verification code has been resent to your email.',
            'status'  => 1,
        ], 200);

    }
        $user = User::create([
            'phone'       => $request['phone'],
            'role'        => $request['role'],
            'email'       => $request['email'],
            'password'    => Hash::make($request['password']),
            'is_verified' => false,
        ]);

        Setting::create([
            'user_id' => $user->id,
        ]);

        $profileData = [
            'user_id'       => $user->id,
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'date_of_birth' => $request->date_of_birth,
        ];

        if ($request->hasFile('profile_picture')) {
            $profileData['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        }

        if ($request->hasFile('national_id_image')) {
            $profileData['national_id_image'] = $request->file('national_id_image')
                ->store('national_id_images', 'public');
        }

        Profile::create($profileData);

        app(OtpController::class)->send($user, 'registration');

        return response()->json([
            'message' => 'Registered successfully. A verification code has been sent to your email.',
            'status'  => 1,
        ], 201);
    }

    public function registerConfirm(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $otp = Otp::where('user_id', $user->id)
            ->where('type', 'registration')
            ->where('is_active', true)
            ->orderBy('id', 'desc')
            ->first();

        if (!$otp) {
            return response()->json(['message' => 'OTP not found'], 404);
        }

        if ($otp->expires_at < now()) {
            $otp->delete();
            return response()->json(['message' => 'OTP expired'], 400);
        }

        if ($otp->otp != $request->otp) {
            return response()->json(['message' => 'Invalid OTP'], 400);
        }

        $otp->delete();

        $user->update(['is_verified' => true]);

        return response()->json([
            'message' => 'Email verified successfully',
            'status'  => 1,
        ]);
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'type'  => 'required|string|in:registration,login',
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        Otp::where('user_id', $user->id)->delete();

        if ($request->type === 'registration') {
            app(OtpController::class)->send($user, 'registration');
        }

        if ($request->type === 'login') {
            app(OtpController::class)->send($user, 'login');
        }


        return response()->json([
            'message' => 'OTP resent successfully',
            'status'  => 1,
        ], 200);
    }


    public function login(LoginUserRequest $request)
    {
        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Invalid phone or password',
                'status'  => 0
            ], 401);
        }

        if ($user->is_verified != true) {
            $user->delete();
            return response()->json([
                'message' => 'Your email is not verified. Please verify your email before logging in.',
                'status'  => 0
            ], 403);
        }

        if (!($user && Hash::check($request->password, $user->password))) {
            return response()->json([
                'message' => 'Invalid phone or password',
                'status'  => 0
            ], 401);
        }

        if ($user->status !== 'active') {
            return response()->json([
                'message' => 'Your account is not approved yet by admin,Wait a While ,and try again later',
                'status'  => 0
            ], 403);
        }

        app(OtpController::class)->send($user, 'login');

        return response()->json([
            'message' => 'A verification code has been sent to your email. Please verify to complete login.',
            'status'  => 1,
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'Logged out successfully',
            'status'  => 1
        ], 200);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|regex:/^09[0-9]{8}$/|exists:users,phone'
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'status'  => 0
            ], 404);
        }

        app(OtpController::class)->send($user, 'password_reset');

        return response()->json([
            'message' => 'OTP sent successfully for password reset',
            'user_id' => $user->id,
            'status'  => 1
        ], 200);
    }


    public function resetPasswordVerify(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string|regex:/^09[0-9]{8}$/|exists:users,phone',
            'otp'      => 'required|string',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'status'  => 0
            ], 404);
        }

        $otpRecord = Otp::where('user_id', $user->id)
            ->where('type', 'password_reset')
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'message' => 'Invalid or expired OTP',
                'status'  => 0
            ], 400);
        }

        $otpRecord->delete();

        return response()->json([
            'message' => 'Verity reset Password successfully',
            'status'  => 1
        ], 200);
    }

    public function approveUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->status === 'active') {
            return response()->json([
                "message" => "User is already active",
                "status"  => 1
            ], 200);
        }

        $user->update(['status' => 'active']);

        return response()->json([
            "message" => "User approved successfully",
            "status"  => 1,
            "user_id" => $user->id
        ], 200);
    }
    public function checkPassword(Request $request)
    {

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated',
                'status'  => 0
            ], 401);
        }

        $request->validate([
            'password' => 'required|string|min:8',
        ]);


        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid password',
                'status'  => 0
            ], 401);
        }



        return response()->json([
            'message' => 'Password verified successfully',
            'status'  => 1
        ], 200);
    }
    public function changePhoneNumberConfirm(Request $request)
    {
        $userId = Auth::user()->id;
        $userInfo = User::findOrFail($userId);

        $request->validate([
            'phone' => 'required|string|regex:/^09[0-9]{8}$/|unique:users,phone',
        ]);

        $userInfo->update([
            'phone' => $request->phone
        ]);


        return response()->json([
            'message' => 'Phone number updated successfully',
            'new_phone' => $userInfo->phone,
            'status'  => 1
        ], 200);
    }

    public function changeEmail(Request $request)
    {

        $userInfo = Auth::user();

        $request->validate(
            [
                'email' => [
                    'required',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                    'unique:users,email'
                ]
            ]
        );

        if ($request->email === $userInfo->email) {
            return response()->json([
                'message' => 'The new email address must be different from the current one',
                'status'  => 0
            ], 400);
        }


        app(OtpController::class)->send($userInfo, $request->email);

        return response()->json([
            'message' => 'A verification code has been sent to your email. Please verify to complete update email.',
            'status'  => 1
        ], 200);
    }

    public function changeEmailConfirm(Request $request)
    {
        $userInfo = Auth::user();

        $request->validate([
            'email' => [
                'required',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ],
            'otp' => 'required|string|digits:6',
        ]);

        Otp::where('user_id', $userInfo->id)
            ->where('expires_at', '<', now())
            ->delete();

        $otp = Otp::where('user_id', $userInfo->id)
            ->where('otp', $request->otp)
            ->where('type', $request->email)
            ->where('is_active', true)
            ->where('expires_at', '>=', now())
            ->first();

        if (!$otp) {
            return response()->json([
                'message' => 'Invalid or expired OTP',
                'status'  => 0,
            ], 400);
        }

        if ($otp->type !== $request->email) {
            return response()->json([
                'message' => 'The OTP does not match the provided email address',
                'status'  => 0,
            ], 400);
        }

        $userInfo->update([
            'email' => $otp->type
        ]);

        $otp->delete();

        return response()->json([
            'message'   => 'Email updated successfully',
            'status'    => 1
        ], 200);
    }

    public function changePasswordConfirm(Request $request)
    {

        $userId = Auth::user()->id;
        $userInfo = User::findOrFail($userId);

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $userInfo->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Password updated successfully',
            'status'  => 1
        ], 200);
    }
    public function resetPasswordConfirm(Request $request)
    {

        $request->validate([
            'phone'=>'required|string|regex:/^09[0-9]{8}$/|exists:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $userInfo = User::where('phone',$request->phone)->first();

        $userInfo->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Password updated successfully',
            'status'  => 1
        ], 200);
    }
}
