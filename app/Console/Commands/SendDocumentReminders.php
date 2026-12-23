<?php

namespace App\Console\Commands;

use App\Mail\DepartementReminderMail;
use App\Models\Document;
use App\Models\NotificationLog;
use App\Services\DocumentMailer;
use Illuminate\Console\Command;

class SendDocumentReminders extends Command
{
    protected $signature = 'documents:send-reminders
                            {--dry-run : Tampilkan saja, jangan kirim email}
                            {--document= : Proses satu dokumen saja (ID)}';

    protected $description = 'Kirim email reminder dokumen sesuai pengaturan reminder, dan pengingat renewal yang belum selesai';

    // Renewal masih IN_PROGRESS pada H-14 -> kirim pengingat "belum selesai" (sekali per periode)
    private const PENDING_DAYS = 14;

    public function handle(DocumentMailer $mailer): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $documents = Document::with(['departement', 'reminders', 'currentPeriod.publisher', 'currentPeriod.activeRenewal'])
            ->when($this->option('document'), fn ($q, $id) => $q->where('id_document', $id))
            ->whereHas('reminders', fn ($q) => $q->where('is_active', true))
            ->whereHas('currentPeriod', fn ($q) => $q->whereNotNull('expiry_date'))
            ->get();

        // Kelompokkan dokumen yang perlu dikirimi per departemen
        $groups = [];

        foreach ($documents as $document) {
            $kind = $this->kindToSend($document);

            if ($kind) {
                $groups[$document->departement_id][$kind][] = $document;
            }
        }

        $sent = 0;

        foreach ($groups as $departementId => $group) {
            $reminders = collect($group[NotificationLog::REMINDER] ?? [])
                ->sortBy(fn ($d) => $d->currentPeriod->expiry_date)->values();
            $pendings = collect($group[NotificationLog::RENEWAL_PENDING] ?? [])
                ->sortBy(fn ($d) => $d->currentPeriod->expiry_date)->values();

            $departement = $reminders->first()?->departement ?? $pendings->first()?->departement;

            if (! $departement) {
                $this->warn("Departemen {$departementId} tidak ditemukan, dilewati.");
                continue;
            }

            if ($dryRun) {
                $this->line("[dry-run] {$departementId}: {$reminders->count()} reminder, {$pendings->count()} renewal belum selesai");
                foreach ($reminders->concat($pendings) as $document) {
                    $this->line("           - {$document->id_document} {$document->name}");
                }
                continue;
            }

            $count = $mailer->sendToDepartement(
                $departementId,
                new DepartementReminderMail($departement, $reminders, $pendings)
            );

            if ($count === 0) {
                $this->warn("{$departementId}: tidak ada penerima/terkirim");
                continue;
            }

            // Catat hanya bila ada email yang benar-benar terkirim
            $now = now();

            foreach ([NotificationLog::REMINDER => $reminders, NotificationLog::RENEWAL_PENDING => $pendings] as $type => $list) {
                foreach ($list as $document) {
                    NotificationLog::create([
                        'document_period_id' => $document->currentPeriod->id_document_period,
                        'type'               => $type,
                        'recipients'         => $count,
                        'sent_at'            => $now,
                    ]);
                }
            }

            $sent++;
            $this->info("{$departementId}: {$reminders->count()} reminder, {$pendings->count()} belum selesai -> {$count} penerima");
        }

        $this->info($dryRun ? 'Dry-run selesai.' : "Selesai. {$sent} departemen dikirimi.");

        return self::SUCCESS;
    }

    private function kindToSend(Document $document): ?string
    {
        $period   = $document->currentPeriod;
        $reminder = $document->reminders;
        $daysLeft = today()->diffInDays($period->expiry_date, false); // negatif = sudah lewat

        // Renewal sudah berjalan: stop reminder biasa
        if ($period->activeRenewal) {
            $pending = $period->activeRenewal->status === 'IN_PROGRESS'
                && $daysLeft <= self::PENDING_DAYS
                && ! $this->alreadySent($period->id_document_period, NotificationLog::RENEWAL_PENDING);

            return $pending ? NotificationLog::RENEWAL_PENDING : null;
        }

        // Belum masuk periode reminder
        if ($daysLeft > $reminder->reminder_start_days) {
            return null;
        }

        // Ulangi sesuai interval sejak reminder terakhir
        $last = NotificationLog::where('document_period_id', $period->id_document_period)
            ->where('type', NotificationLog::REMINDER)
            ->max('sent_at');

        if (! $last) {
            return NotificationLog::REMINDER;
        }

        $interval = max(1, (int) $reminder->reminder_interval_days);

        return \Illuminate\Support\Carbon::parse($last)->startOfDay()->diffInDays(today()) >= $interval
            ? NotificationLog::REMINDER
            : null;
    }

    private function alreadySent(string $periodId, string $type): bool
    {
        return NotificationLog::where('document_period_id', $periodId)->where('type', $type)->exists();
    }
}