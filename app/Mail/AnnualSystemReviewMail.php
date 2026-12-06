<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AnnualSystemReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Collection $projects,
        public int $reminderNumber,
        public int $year
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Annual System Review & Project Code Check ({$this->year}) — Reminder {$this->reminderNumber}/3",
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.annual-system-review',
        );
    }
}
