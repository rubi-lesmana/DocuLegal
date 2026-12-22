<?php

namespace App\Mail;

use App\Models\Renewal;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class RenewalCompletedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Renewal $renewal)
    {
        $this->renewal->loadMissing([
            'oldPeriod.document.departement',
            'newPeriod.publisher', 'newPeriod.attachments',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'RENEWAL COMPLETED: ' . $this->renewal->oldPeriod->document->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'email.renewal-completed');
    }

    /**
     * Lampirkan file sertifikat yang di-upload pada periode baru.
     */
    public function attachments(): array
    {
        return $this->renewal->newPeriod->attachments
            ->filter(fn ($file) => Storage::disk('local')->exists($file->file_path))
            ->map(fn ($file) => Attachment::fromStorageDisk('local', $file->file_path)
                ->as($file->file_name)
                ->withMime($file->file_type))
            ->values()
            ->all();
    }
}