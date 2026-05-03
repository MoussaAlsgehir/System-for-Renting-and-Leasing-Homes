<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource (admin only).
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized access",
                "data"    => null,
                "status"  => 0
            ], 403);
        }

        $settings = Setting::all();

        return response()->json([
            "message" => "Settings retrieved successfully",
            "data"    => SettingResource::collection($settings),
            "status"  => 1
        ], 200);
    }

    /**
     * Store a newly created setting for the current user.
     */
    public function store(StoreSettingRequest $request)
    {
        $user = Auth::user()->load('setting');

        if ($user->setting) {
            return response()->json([
                "message" => "Setting already exists for this user",
                "data"    => null,
                "status"  => 0
            ], 400);
        }

        $validatedData = $request->validated();

        $setting = Setting::create([
            'user_id'  => $user->id,
            'theme'    => $validatedData['theme'],
            'language' => $validatedData['language'],
        ]);

        return response()->json([
            "message" => "Setting created successfully",
            "data"    => new SettingResource($setting),
            "status"  => 1
        ], 201);
    }

    /**
     * Show the current user's setting.
     */
    public function show()
    {
        $user = Auth::user()->load('setting');

        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                "message" => "Setting not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        return response()->json([
            "message" => "Setting retrieved successfully",
            "data"    => new SettingResource($setting),
            "status"  => 1
        ], 200);
    }

    /**
     * Update the current user's setting.
     */
    public function update(UpdateSettingRequest $request)
    {
        $user = Auth::user()->load('setting');
        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                "message" => "Setting not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        $validatedData = $request->validated();
        $setting->update($validatedData);

        return response()->json([
            "message" => "Setting updated successfully",
            "data"    => new SettingResource($setting),
            "status"  => 1
        ], 200);
    }

    /**
     * Delete the current user's setting.
     */
    public function destroy()
    {
        $user = Auth::user()->load('setting');
        $setting = $user->setting;

        if (!$setting) {
            return response()->json([
                "message" => "Setting not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        $setting->delete();

        return response()->json([
            "message" => "Setting deleted successfully",
            "data"    => null,
            "status"  => 1
        ], 200);
    }
}
