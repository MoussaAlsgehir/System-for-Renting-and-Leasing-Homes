<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();


        $notifications = $user->notifications()->paginate(15);

        return response()->json([
            'status' => 1,
            'data' => $notifications
        ]);
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
        }

        return response()->json(['status' => 1, 'message' => 'Notification marked as read']);
    }
    public function destroy($id)
    {
      
        $notification = auth()->user()->notifications()->where('id', $id)->first();

        if ($notification) {
            $notification->delete();
            return response()->json(['status' => 1, 'message' => 'تم حذف الإشعار بنجاح']);
        }

        return response()->json(['status' => 0, 'message' => 'الإشعار غير موجود'], 404);
    }
}
