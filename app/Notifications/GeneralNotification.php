<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class GeneralNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly string $type,
        public readonly string $message,
        public readonly string $url,
        public $date,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->type,
            'message' => $this->message,
            'date' => $this->date,
            'url' => $this->url,
        ];
    }

    public function withDelay(object $notifiable): array
    {
        return [
            'database' => now()->addSeconds(2),
        ];
    }
}
