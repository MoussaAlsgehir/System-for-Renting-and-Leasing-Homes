<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;

class NewMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $messageData;

    public function __construct($messageData)
    {
        $this->messageData = $messageData;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
       
        if (!empty($notifiable->fcm_token)) {
            try {
                $messaging = app('firebase.messaging');

                $message = CloudMessage::withTarget('token', $notifiable->fcm_token)
                    ->withNotification(FcmNotification::create(
                        'رسالة جديدة من ' . $this->messageData['sender_name'],
                        $this->messageData['text']
                    ))
                    ->withAndroidConfig([
                        'priority' => 'high',
                        'ttl' => '0s',
                        'notification' => [
                            'channel_id' => 'chat_channel', 
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                        ],
                    ])
                    ->withData([
                        'type' => 'chat', 
                        'sender_id' => (string) $this->messageData['sender_id'],
                        'sender_name' => $this->messageData['sender_name'],
                    ]);

                $messaging->send($message);
                \Log::info("Chat FCM Sent to: " . $notifiable->fcm_token);
            } catch (\Exception $e) {
                \Log::error("Chat FCM Error: " . $e->getMessage());
            }
        }

      
        return [
            'sender_id'   => $this->messageData['sender_id'],
            'sender_name' => $this->messageData['sender_name'],
            'message'     => $this->messageData['text'],
            'type'        => 'chat',
        ];
    }
}