<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConsultationSubmission extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $submission) {}

    public function envelope(): Envelope
    {
        $practice = $this->submission['practice'] === 'privacy' ? 'Privacy & Compliance' : 'Immigration';

        return new Envelope(
            replyTo: [new Address($this->submission['email'], $this->submission['name'])],
            subject: "New {$practice} consultation request",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.consultation-submission');
    }
}
