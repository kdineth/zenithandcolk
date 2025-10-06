<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    public int $minutes;
    public ?string $actionUrl;

    public function __construct(string $code, int $minutes = 10, ?string $actionUrl = null)
    {
        $this->code = $code;
        $this->minutes = $minutes;
        $this->actionUrl = $actionUrl;
    }

    public function build()
    {
        return $this->subject(config('app.name').' OTP Code')
            ->markdown('emails.otp', [
                'code'         => $this->code,
                'minutes'      => $this->minutes,
                'actionUrl'    => $this->actionUrl,
                'supportEmail' => config('mail.from.address'),
            ]);
    }
}
