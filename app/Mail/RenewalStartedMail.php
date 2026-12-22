<?php

namespace App\Mail;

use App\Models\Renewal;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RenewalStartedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Renewal $renewal)
    {
        $this->renewal->loadMissing(['oldPeriod.document.departement', 'oldPeriod.publisher']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'RENEWAL STARTED: ' . $this->renewal->oldPeriod->document->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'email.renewal-started');
    }
}