<?php

namespace App\Notifications\Auth;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public function __construct(
        private readonly string $token,
        private readonly string $email,
        private readonly int $expireMinutes = 60
    ) {
        $this->onQueue('emails');
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $this->email,
        ]);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi — ' . config('app.name', 'Universitas Tiara Bunda'))
            ->greeting('Halo, ' . ($notifiable->name ?? 'Administrator') . '!')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun portal administrasi Anda.')
            ->action('Atur Ulang Kata Sandi', $resetUrl)
            ->line("Tautan ini hanya berlaku selama {$this->expireMinutes} menit dan hanya dapat digunakan satu kali.")
            ->line('Jika Anda tidak merasa meminta pengaturan ulang kata sandi, abaikan email ini. Akun Anda tetap aman.')
            ->salutation('Salam hangat, Tim IT ' . config('app.name', 'Universitas Tiara Bunda'));
    }
}
