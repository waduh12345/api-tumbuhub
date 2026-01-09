<?php

namespace App\Notifications;

use App\Models\Program\Program;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class InviteNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly Program $program,
        public readonly string $email,
        public readonly string $subject,
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->markdown('mail.invite', [
                'program' => $this->program,
                'acceptUrl' => URL::signedRoute('api.v1.invite.accept', [
                    'program' => $this->program->id,
                    'email' => $this->email,
                ]),
            ]);
    }
}
