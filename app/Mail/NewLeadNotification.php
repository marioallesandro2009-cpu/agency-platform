<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Not queued on purpose: see LeadController::store(). */
class NewLeadNotification extends Mailable
{
    use SerializesModels;

    public function __construct(public Lead $lead)
    {
        //
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Lead Baru: {$this->lead->name}",
            // "Reply" in the inbox goes to the prospect, not back to the website.
            replyTo: $this->lead->email ? [new Address($this->lead->email, $this->lead->name)] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: "emails.leads.new-lead",
        );
    }
}
