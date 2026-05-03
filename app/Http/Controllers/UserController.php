<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function updateFcmToken(Request $request)
    {
        $request->validate(['fcm_token' => 'required']);
        $request->user()->update(['fcm_token' => $request->fcm_token]);
        return response()->json(['status' => 1, 'message' => 'Token updated']);
    }
}
