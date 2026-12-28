<?php

namespace App\Mail;

use App\Models\Renewal;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RenewalCanceledMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Renewal $renewal)
    {
        $this->renewal->loadMissing(['oldPeriod.document.departement']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'RENEWAL CANCELED: ' . $this->renewal->oldPeriod->document->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'email.renewal-canceled');
    }
}