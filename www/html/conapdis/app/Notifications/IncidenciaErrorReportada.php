<?php

namespace App\Notifications;

use App\Models\Incidencia;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class IncidenciaErrorReportada extends Notification
{
    use Queueable;

    public function __construct(private readonly Incidencia $incidencia)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $inc = $this->incidencia;
        $subject = 'Incidencia (Error) #' . $inc->id . ' - Prioridad 1';

        $adminUrl = route('admin.incidencias.show', ['incidencia' => $inc->id]);

        return (new MailMessage())
            ->subject($subject)
            ->view('emails.incidencias.error', [
                'inc' => $inc,
                'adminUrl' => $adminUrl,
            ]);
    }
}
