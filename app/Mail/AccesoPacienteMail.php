<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Persona;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccesoPacienteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $persona;
    public $password;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Persona $persona, $password)
    {
        $this->user = $user;
        $this->persona = $persona;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '¡Bienvenido! Tus accesos al Portal del Paciente',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.paciente.acceso',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
