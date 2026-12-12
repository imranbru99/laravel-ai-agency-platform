<?php

namespace App\Mail;

use App\Models\LeadEmailDraft;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadApprovedEmailMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly LeadEmailDraft $draft) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->draft->subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.lead-approved');
    }
}
