<?php
declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $code,
        public readonly string $recipientName,
        public readonly string $purpose, // 'verification' | 'reset'
    ) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->purpose) {
            'reset'  => 'Código de restablecimiento del sistema — Turnos F112',
            default  => 'Código de verificación — Turnos F112',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.otp');
    }

    public function attachments(): array
    {
        return [];
    }
}