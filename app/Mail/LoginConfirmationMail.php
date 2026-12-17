<?php

namespace App\Mail;

use App\Models\LoginConfirmationRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public LoginConfirmationRequest $confirmation,
        public string $approveUrl,
        public string $denyUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Apakah Ini Anda? - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.login-confirmation',
            with: [
                'user' => $this->user,
                'confirmation' => $this->confirmation,
                'approveUrl' => $this->approveUrl,
                'denyUrl' => $this->denyUrl,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}