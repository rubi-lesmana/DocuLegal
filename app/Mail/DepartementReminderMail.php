<?php

namespace App\Mail;

use App\Models\Departement;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DepartementReminderMail extends Mailable
{
    use SerializesModels;

    /**
     * @param Collection $reminders dokumen yang sudah masuk periode reminder
     * @param Collection $pendings  dokumen dengan renewal yang belum selesai (H-14)
     */
    public function __construct(
        public Departement $departement,
        public Collection $reminders,
        public Collection $pendings,
    ) {
    }

    public function envelope(): Envelope
    {
        $total = $this->reminders->count() + $this->pendings->count();

        return new Envelope(
            subject: "DOCUMENT REMINDER: {$this->departement->name} ({$total} documents)",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'email.departement-reminder',
            with: [
                'title'       => 'DOCUMENT REMINDER',
                'departement' => $this->departement,
                'reminders'   => $this->reminders,
                'pendings'    => $this->pendings,
            ],
        );
    }
}