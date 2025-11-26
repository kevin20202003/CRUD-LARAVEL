<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $token;
    public $email;

    public function __construct($token, $email)
    {
        $this->token = $token;
        $this->email = $email;
    }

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
            ->subject('Recuperar Contraseña - CRUD Personas')
            ->greeting('¡Hola!')
            ->line('Recibiste este email porque solicitaste recuperar tu contraseña.')
            ->action('Resetear Contraseña', $resetUrl)
            ->line('Este enlace de reseteo expirará en 60 minutos.')
            ->line('Si no solicitaste recuperar tu contraseña, puedes ignorar este email.')
            ->salutation('Saludos, ' . config('app.name'));
    }
}
