<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Firebase\Messaging\AndroidConfig;

class NewBookingNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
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
                        'طلب حجز جديد! 🏠',
                        'لديك طلب حجز جديد لشقتك'
                    ))
                    ->withAndroidConfig([
                        'priority' => 'high',
                        'ttl' => '0s',
                        'notification' => [
                            'channel_id' => 'booking_channel_v2',
                            'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                            'notification_priority' => 'PRIORITY_MAX',
                        ],
                    ])
                    ->withData([
                        'booking_id' => (string) $this->booking->id,
                        'type' => 'booking',
                    ]);

                $messaging->send($message);
                \Log::info("FCM Sent successfully to: " . $notifiable->fcm_token);
            } catch (\Exception $e) {
                \Log::error("FCM Error: " . $e->getMessage());
            }
        }

        return [
            'booking_id'      => $this->booking->id,
            'apartment_title' => $this->booking->apartment->title ?? 'شقة',
            'message'         => 'لديك طلب حجز جديد',
            'type'            => 'booking',
        ];
    }
}
