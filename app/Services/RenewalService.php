<?php

namespace App\Services;

use App\Mail\RenewalCompletedMail;
use App\Mail\RenewalStartedMail;
use App\Models\Document;
use App\Models\DocumentPeriod;
use App\Models\EmailCc;
use App\Models\Employee;
use App\Models\Renewal;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RenewalService
{
    public function start(Document $document, array $data): Renewal
    {
        $renewal = DB::transaction(function () use ($document, $data) {
            // Kunci periode aktif agar klik ganda tidak membuat dua perpanjangan
            $period = $document->currentPeriod()->lockForUpdate()->first();

            abort_if(! $period || ! $period->expiry_date, 422, 'This document does not have an expiry date that can be renewed.');

            // Sudah ada yang berjalan: pakai yang itu
            $existing = $period->activeRenewal()->first();

            if ($existing) {
                return $existing;
            }

            return Renewal::create([
                'old_document_period_id' => $period->id_document_period,
                'status'                 => 'IN_PROGRESS',
                'date_start'             => $data['date_start'],
                'date_estimated'         => $data['date_estimated'],
            ]);
        });

        // Email dikirim setelah commit, dan hanya untuk renewal yang baru dibuat
        if ($renewal->wasRecentlyCreated) {
            $this->sendMail($document, new RenewalStartedMail($renewal));
        }

        return $renewal;
    }

    private function sendMail(Document $document, Mailable $mail): void
    {
        $to = Employee::active()
            ->where('departement_id', $document->departement_id)
            ->pluck('email')->unique()->all();

        if (empty($to)) {
            return;
        }

        // CC global, tanpa orang yang sudah ada di To
        $cc = array_values(array_diff(EmailCc::emails(), $to));

        // Gagal kirim email tidak boleh membatalkan proses yang sudah tersimpan
        try {
            Mail::to($to)->cc($cc)->send($mail);
        } catch (\Throwable $e) {
            Log::error('Renewal email failed', [
                'mail'  => $mail::class,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function complete(Renewal $renewal, array $data, int $userId): DocumentPeriod
    {
        $storedPath = null;

        try {
            $new = DB::transaction(function () use ($renewal, $data, $userId, &$storedPath) {
                // 1. Kunci data, pastikan perpanjangan masih berjalan
                $renewal = Renewal::lockForUpdate()->findOrFail($renewal->getKey());
                abort_unless($renewal->status === 'IN_PROGRESS', 422, 'This renewal is already closed.');

                $old = DocumentPeriod::lockForUpdate()->findOrFail($renewal->old_document_period_id);
                abort_unless($old->is_current, 422, 'This period is not the current one.');

                // 2. Periode lama jadi riwayat (harus lebih dulu, karena unique current_key)
                $old->update(['is_current' => false]);

                // 3. Periode baru; ID DP-xxxx-V{n+1} dibuat otomatis oleh model
                $new = DocumentPeriod::create([
                    'document_id'    => $old->document_id,
                    'publisher_id'   => $data['publisher_id'],
                    'certificate_no' => trim($data['certificate_no']),
                    'issue_date'     => $data['issue_date'],
                    'expiry_date'    => $data['expiry_date'] ?? null,
                    'is_current'     => true,
                ]);

                // 4. Lampiran sertifikat baru (opsional)
                $file = $data['attachment'] ?? null;

                if ($file) {
                    $storedPath = $this->storeAttachment($new, $file, $userId);
                }

                // 5. Hubungkan perpanjangan ke periode baru
                $renewal->update([
                    'new_document_period_id' => $new->id_document_period,
                    'status'                 => 'COMPLETED',
                    'completed_at'           => $data['completed_at'] ?? today(),
                    'notes'                  => $data['notes'] ?? null,
                ]);

                return $new;
            });
        } catch (Throwable $e) {
            if ($storedPath) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $e;
        }

        // Email dikirim setelah commit
        $renewal->refresh();
        $this->sendMail($renewal->oldPeriod->document, new RenewalCompletedMail($renewal));

        return $new;
    }

    public function cancel(Renewal $renewal, ?string $notes): Renewal
    {
        return DB::transaction(function () use ($renewal, $notes) {
            $renewal = Renewal::lockForUpdate()->findOrFail($renewal->getKey());
            abort_unless($renewal->status === 'IN_PROGRESS', 422, 'This renewal is already closed.');

            $renewal->update([
                'status' => 'CANCELED',
                'notes'  => $notes ?: $renewal->notes,
            ]);

            return $renewal;
        });
    }

    private function storeAttachment(DocumentPeriod $period, UploadedFile $file, int $userId): string
    {
        $path = $file->store("attachments/{$period->document_id}", 'local');

        $period->attachments()->create([
            'file_name'   => $file->getClientOriginalName(),
            'file_path'   => $path,
            'file_type'   => $file->getMimeType(), // samakan dengan yang dipakai di DocumentService
            'file_size'   => $file->getSize(),
            'uploaded_by' => $userId,
        ]);

        return $path;
    }
}