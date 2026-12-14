<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage; // Si el archivo está en el storage de Laravel

class EnviarArchivoAdjunto extends Mailable
{
    use Queueable, SerializesModels;

    public $rutaDelArchivo;
    public $nombreDelArchivo;

    /**
     * Create a new message instance.
     *
     * @param  string  $rutaDelArchivo
     * @param  string  $nombreDelArchivo (opcional)
     * @return void
     */
    public function __construct(string $rutaDelArchivo, string $nombreDelArchivo = null)
    {
        $this->rutaDelArchivo = $rutaDelArchivo;
        $this->nombreDelArchivo = $nombreDelArchivo ?? basename($rutaDelArchivo);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Archivo Adjunto para Descargar')
            ->view('file_attach') // Opcional: si tienes una vista para el cuerpo del correo
            ->attach($this->rutaDelArchivo, [
                'as' => $this->nombreDelArchivo,
                'mime' => 'application/pdf', // Detecta el tipo MIME automáticamente
            ]);
    }
}
