<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Spatie\OneTimePasswords\Models\OneTimePassword;

class OtpNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly OneTimePassword $oneTimePassword,
        public readonly string $subject = 'Your Verification Code',
        public readonly string $purpose = 'verify your email address',
        public readonly int $expiresIn = 5,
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
            ->subject($this->subject.' - OTP: '.$this->oneTimePassword->password)
            ->markdown('mail.otp', [
                'oneTimePassword' => $this->oneTimePassword,
                'user' => $notifiable,
                'purpose' => $this->purpose,
                'expiresIn' => $this->expiresIn,
            ]);
    }
}
