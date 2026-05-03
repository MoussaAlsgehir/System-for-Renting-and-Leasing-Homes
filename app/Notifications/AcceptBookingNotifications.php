<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

use Illuminate\Notifications\Notification;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Firebase\Messaging\AndroidConfig;

class AcceptBookingNotifications extends Notification implements ShouldQueue
{
    use Queueable;
    protected $booking;
    /**
     * Create a new notification instance.
     */
    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase(object $notifiable): array
    {
        if (!empty($notifiable->fcm_token)) {
            try {
                $messaging = app('firebase.messaging');

                $message = CloudMessage::withTarget('token', $notifiable->fcm_token)
                    ->withNotification(FcmNotification::create(
                        ' تم قبول حجزك!🏠',
                        "وافق صاحب الشقة على طلب الحجز الخاص بك."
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
            'message'         =>       ' تم قبول حجزك!🏠',
            'type'            => 'booking',
        ];
    }
}
