<?php

namespace App\Mail;

use App\Models\WorkoutSession;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SessionCompleteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WorkoutSession $session) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[ProgRest] Mission Complete — ' . $this->session->routine->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.session-complete',
        );
    }
}
