<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your OTP Code',
        );
    }

    public function content(): Content
    {
        // Uses the markdown view we generated via artisan --markdown=emails.otp
        return new Content(
            markdown: 'emails.otp',
            with: [
                'code' => $this->code,
                'minutes' => 10, // keep in sync with backend expiry
            ],
        );
    }
}
