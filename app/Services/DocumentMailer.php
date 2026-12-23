<?php

namespace App\Services;

use App\Models\Document;
use App\Models\EmailCc;
use App\Models\Employee;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DocumentMailer
{
    /**
     * Kirim email ke employee aktif di departemen dokumen, CC global.
     *
     * @return int jumlah penerima yang berhasil dikirimi
     */
    public function send(Document $document, Mailable $mail): int
    {
        return $this->sendToDepartement($document->departement_id, $mail);
    }

    /**
     * Satu email untuk semua penerima (To: semua employee, Cc: CC global).
     * Jika ditolak server (misalnya ada alamat yang tidak valid), jatuh ke
     * pengiriman per penerima agar alamat yang valid tetap menerima.
     *
     * @return int jumlah penerima yang berhasil dikirimi
     */
    public function sendToDepartement(string $departementId, Mailable $mail): int
    {
        $to = Employee::active()
            ->where('departement_id', $departementId)
            ->pluck('email')->unique()->values()->all();

        if (empty($to)) {
            return 0;
        }

        // CC global, tanpa orang yang sudah ada di To
        $cc = array_values(array_diff(EmailCc::emails(), $to));

        // 1. Satu email untuk semua penerima
        try {
            Mail::to($to)->cc($cc)->send(clone $mail);

            return count($to);
        } catch (\Throwable $e) {
            Log::warning('Document email (batch) failed, retrying per recipient', [
                'mail'  => $mail::class,
                'error' => $e->getMessage(),
            ]);
        }

        // 2. Cadangan: per penerima, CC dikirim sekali pada email pertama yang berhasil
        $ccPending = $cc;
        $sent = 0;

        foreach ($to as $email) {
            try {
                Mail::to($email)->cc($ccPending)->send(clone $mail);
                $ccPending = [];
                $sent++;
            } catch (\Throwable $e) {
                Log::error('Document email failed', [
                    'mail'      => $mail::class,
                    'recipient' => $email,
                    'error'     => $e->getMessage(),
                ]);
            }
        }

        return $sent;
    }
}