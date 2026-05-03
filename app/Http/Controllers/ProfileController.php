<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\UserResource;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $profiles = Profile::all();

            return response()->json([
                "message" => "Profiles retrieved successfully",
                "data"    => ProfileResource::collection($profiles),
                "status"  => 1
            ], 200);
        }

        return response()->json([
            "message" => "Unauthorized access",
            "data"    => null,
            "status"  => 0
        ], 403);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfileRequest $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                "message" => "User not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        $profileExists = Profile::where('user_id', $user->id)->first();
        if ($profileExists) {
            return response()->json([
                "message" => "Profile already exists for this user",
                "data"    => null,
                "status"  => 0
            ], 400);
        }

        $validatedData = $request->validated();
        $validatedData['user_id'] = $user->id;

        if ($request->hasFile('profile_picture')) {
            $validatedData['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        }

        if ($request->hasFile('national_id_image')) {
            $validatedData['national_id_image'] = $request->file('national_id_image')
                ->store('national_id_images', 'public');
        }

        $profile = Profile::create($validatedData);

        return response()->json([
            "message" => "Profile created successfully",
            "data"    => [
                "profile" => new ProfileResource($profile),
                "user"    => new UserResource($user)
            ],
            "status"  => 1
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $user = Auth::user()->load('profile');
        $profile = $user->profile;

        if (!$profile) {
            return response()->json([
                "message" => "Profile not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        if ($user->id !== $profile->user_id) {
            return response()->json([
                "message" => "Unauthorized access",
                "data"    => null,
                "status"  => 0
            ], 403);
        }

        return response()->json([
            "message" => "Profile retrieved successfully",
            "data"    => [
                "profile" => new ProfileResource($profile),
            ],
            "status"  => 1
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user()->load('profile');
        $profile = $user->profile;
        if (!$profile) {
            return response()->json([
                "message" => "Profile not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        if ($user->id !== $profile->user_id) {
            return response()->json([
                "message" => "Unauthorized access",
                "data"    => null,
                "status"  => 0
            ], 403);
        }

        $validatedData = $request->validated();

        if ($request->hasFile('profile_picture')) {
            if ($profile->profile_picture) {
                Storage::disk('public')->delete($profile->profile_picture);
            }
            $validatedData['profile_picture'] = $request->file('profile_picture')
                ->store('profile_pictures', 'public');
        }

        if ($request->hasFile('national_id_image')) {
            if ($profile->national_id_image) {
                Storage::disk('public')->delete($profile->national_id_image);
            }
            $validatedData['national_id_image'] = $request->file('national_id_image')
                ->store('national_id_images', 'public');
        }

        $profile->update($validatedData);

        return response()->json([
            "message" => "Profile updated successfully",
            "data"    => [
                "profile" => new ProfileResource($profile),
            ],
            "status"  => 1
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $user = Auth::user()->load('profile');
        $profile = $user->profile;

        if (!$profile) {
            return response()->json([
                "message" => "Profile not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        if ($user->id !== $profile->user_id && $user->role !== 'admin') {
            return response()->json([
                "message" => "Unauthorized access",
                "data"    => null,
                "status"  => 0
            ], 403);
        }

        if ($profile->profile_picture) {
            Storage::disk('public')->delete($profile->profile_picture);
        }
        if ($profile->national_id_image) {
            Storage::disk('public')->delete($profile->national_id_image);
        }

        $profile->delete();

        return response()->json([
            "message" => "Profile deleted successfully",
            "data"    => null,
            "status"  => 1
        ], 200);
    }

    public function getFile(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:profile_picture,national_id_image',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                "message" => "Unauthenticated",
                "data"    => null,
                "status"  => 0
            ], 401);
        }

        $user->load('profile');
        $profile = $user->profile;

        if (!$profile) {
            return response()->json([
                "message" => "Profile not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        if ($user->id !== $profile->user_id) {
            return response()->json([
                "message" => "Unauthorized access",
                "data"    => null,
                "status"  => 0
            ], 403);
        }

        $filePath = $profile->{$request->type};

        $disk = Storage::disk('public');

        if (!$filePath || !$disk->exists($filePath)) {
            return response()->json([
                "message" => "File not found",
                "data"    => null,
                "status"  => 0
            ], 404);
        }

        $safeFileName = basename($filePath);

        $stream = $disk->readStream($filePath);

        if ($stream === false) {
            return response()->json([
                "message" => "Unable to read file",
                "data"    => null,
                "status"  => 0
            ], 500);
        }

        $mime = $disk->mimeType($filePath) ?: 'application/octet-stream';
        $size = $disk->size($filePath);

        return response()->stream(function () use ($stream) {
            if (is_resource($stream)) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type'        => $mime,
            'Content-Length'      => $size,
            'Content-Disposition' => 'inline; filename="' . $safeFileName . '"',
        ]);
    }
}
