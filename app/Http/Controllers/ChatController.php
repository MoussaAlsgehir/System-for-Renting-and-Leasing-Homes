<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\MessagesReadEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * جلب رسائل المحادثة بين المستخدم الحالي ومستخدم آخر
     */
    public function getMessages($receiverId)
    {
        $userId = Auth::id();

        $messages = Message::where(function ($query) use ($userId, $receiverId) {
            $query->where('sender_id', $userId)->where('receiver_id', $receiverId);
        })->orWhere(function ($query) use ($userId, $receiverId) {
            $query->where('sender_id', $receiverId)->where('receiver_id', $userId);
        })
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'body' => $messages
        ]);
    }

    /**
   
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        // 1. حفظ الرسالة في قاعدة البيانات
        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        // 2. البث اللحظي عبر Pusher (للمستخدم المتصل حالياً)
        broadcast(new MessageSent($message))->toOthers();

        // 3. إرسال إشعار FCM (للمستخدم إذا كان التطبيق مغلقاً أو في الخلفية)
        $receiver = \App\Models\User::find($request->receiver_id);

        // نتحقق من وجود التوكن لتجنب الأخطاء
        if ($receiver && !empty($receiver->fcm_token)) {
            $receiver->notify(new \App\Notifications\NewMessageNotification([
                'sender_id'   => Auth::id(),
                'sender_name' => Auth::user()->profile->first_name,
                'text'        => $request->message,
            ]));
        }

        return response()->json([
            'status' => 'success',
            'message' => $message
        ]);
    }
    public function getConversations()
    {
        $authId = auth()->id();

        $conversations = Message::where('sender_id', $authId)
            ->orWhere('receiver_id', $authId)
            ->with([
                'sender.profile:id,user_id,first_name,last_name',
                'receiver.profile:id,user_id,first_name,last_name'
            ])
            ->latest()
            ->get()
            ->unique(function ($message) use ($authId) {
                return $message->sender_id == $authId ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($message) use ($authId) {
                $otherUser = $message->sender_id == $authId ? $message->receiver : $message->sender;

                $unreadCount = Message::where('sender_id', $otherUser->id)
                    ->where('receiver_id', $authId)
                    ->where('status', '<', 2)
                    ->count();


                $isOnline = $otherUser->last_seen && $otherUser->last_seen > now()->subMinutes(5);

                $message->other_user = [
                    'id'   => $otherUser->id,
                    'name' => ($otherUser->profile->first_name ?? 'User') . ' ' . ($otherUser->profile->last_name ?? ''),
                    'image' => $otherUser->profile->image ?? null,
                ];


                $message->unread_count = $unreadCount;
                $message->is_online = $isOnline;
                $message->last_message = $message->message;

                return $message;
            })
            ->values();

        return response()->json([
            'status' => 'success',
            'body' => $conversations
        ]);
    }
    public function markAsRead(Request $request)
    {
        $senderId = $request->sender_id;
        $receiverId = auth()->id();

        Message::where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->where('status', '<', 2)
            ->update(['status' => 2]);


        broadcast(new MessagesReadEvent($senderId, $receiverId))->toOthers();

        return response()->json(['status' => 'success']);
    }
}
