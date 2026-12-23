<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SandaSelected extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $selector,
        public User $employee
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You Have Been Selected for Sanda',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sanda-selected',
        );
    }
}
