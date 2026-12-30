<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentPeriod;
use App\Models\DocumentReminder;
// use App\Models\NotificationLog;
use App\Models\Renewal;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Semua angka dibatasi oleh Document::visibleTo (admin: semua, user: departemennya).
     */
    public function build(User $user): array
    {
        $today    = today();
        $t        = $today->toDateString();
        $docIds   = Document::visibleTo($user)->select('documents.id_document');
        $settings = (new DocumentReminder)->getTable();

        $totalDocuments = Document::visibleTo($user)->count();
        $departements   = Document::visibleTo($user)->distinct()->count('departement_id');

        $docs     = $this->documentStats($docIds, $settings, $t);
        $renewals = $this->renewalStats($docIds, $today);

        $expired  = (int) $docs->expired;
        $reminder = (int) $docs->reminder;

        return [
            'cards'             => $this->cards($totalDocuments, $departements, $reminder, $expired, $renewals),
            'expiringChart'     => $this->expiringPerMonth($docIds, $today),
            'departementChart'  => $this->statusPerDepartement($docIds, $settings, $t),
            'needsAttention'    => $this->needsAttention($docIds, $settings, $t),
            'renewalsInProgress' => $this->renewalsInProgress($docIds),
            'withoutReminder'   => $this->withoutReminder($user),
            // 'health'            => $user->role === 'admin' ? $this->health($user, $settings) : null, // sesuaikan nilai role admin
        ];
    }

    private function documentStats($docIds, string $settings, string $t): object
    {
        $expired  = '(p.expiry_date > \'1900-01-01\' AND p.expiry_date < ?)';
        $reminder = '(p.expiry_date > \'1900-01-01\' AND p.expiry_date >= ? AND s.document_id IS NOT NULL AND DATEDIFF(p.expiry_date, ?) <= s.reminder_start_days)';
        $noOpen   = "NOT EXISTS (SELECT 1 FROM renewals r WHERE r.old_document_period_id = p.id_document_period AND r.status = 'IN_PROGRESS')";

        return DB::table('document_periods as p')
            ->leftJoin("{$settings} as s", function ($join) {
                $join->on('s.document_id', '=', 'p.document_id')->where('s.is_active', '=', 1);
            })
            ->where('p.is_current', 1)
            ->whereIn('p.document_id', $docIds)
            ->selectRaw(
                "COALESCE(SUM{$expired}, 0) AS expired,
                 COALESCE(SUM{$reminder}, 0) AS reminder,
                 COALESCE(SUM((({$expired}) OR ({$reminder})) AND {$noOpen}), 0) AS need_action",
                [$t, $t, $t, $t, $t, $t]
            )
            ->first();
    }

    private function renewalStats($docIds, Carbon $today): object
    {
        return DB::table('renewals as r')
            ->join('document_periods as op', 'op.id_document_period', '=', 'r.old_document_period_id')
            ->whereIn('op.document_id', $docIds)
            ->selectRaw(
                "COALESCE(SUM(r.status = 'IN_PROGRESS'), 0) AS in_progress,
                 COALESCE(SUM(r.status = 'IN_PROGRESS' AND r.date_estimated < ?), 0) AS overdue,
                 COALESCE(SUM(r.status = 'COMPLETED' AND r.completed_at >= ?), 0) AS completed_year,
                 COALESCE(SUM(r.status = 'COMPLETED' AND r.completed_at >= ?), 0) AS completed_month",
                [$today->toDateString(), $today->copy()->startOfYear()->toDateString(), $today->copy()->startOfMonth()->toDateString()]
            )
            ->first();
    }

    private function cards(int $total, int $departements, int $reminder, int $expired, object $renewals): array
    {
        $pct = fn (int $n) => $total > 0 ? "{$n} from {$total} documents" : 'No documents';

        return [
            ['color' => 'primary', 'icon' => 'mdi-folder', 'title' => 'Total Documents',
                'subtitle' => 'All tracked documents', 'value' => $total, 'note' => "{$departements} departements", 'note_url' => null],
            ['color' => 'success', 'icon' => 'mdi-bell-ring', 'title' => 'Reminder Period',
                'subtitle' => 'In window, not yet expired', 'value' => $reminder, 'note' => $pct($reminder), 'note_url' => null],
            ['color' => 'info', 'icon' => 'mdi-progress-clock', 'title' => 'Renewal In Progress',
                'subtitle' => 'Currently being processed', 'value' => (int) $renewals->in_progress, 'note' => 'Open renewals', 'note_url' => null],
            ['color' => 'danger', 'icon' => 'mdi-alert-octagon', 'title' => 'Expired',
                'subtitle' => 'Past expiry date', 'value' => $expired, 'note' => $pct($expired), 'note_url' => null],
        ];
    }

    /** 12 bulan ke depan, bulan tanpa data diisi 0. */
    private function expiringPerMonth($docIds, Carbon $today): array
    {
        $start = $today->copy()->startOfMonth();
        $end   = $start->copy()->addMonths(11)->endOfMonth();

        $rows = DB::table('document_periods as p')
            ->where('p.is_current', 1)
            ->whereIn('p.document_id', $docIds)
            ->whereNotNull('p.expiry_date')
            ->whereBetween('p.expiry_date', [$today->toDateString(), $end->toDateString()])
            ->selectRaw("DATE_FORMAT(p.expiry_date, '%Y-%m') AS ym, COUNT(*) AS total")
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 12; $i++) {
            $month    = $start->copy()->addMonths($i);
            $labels[] = $month->format('M Y');
            $values[] = (int) ($rows[$month->format('Y-m')] ?? 0);
        }

        return ['labels' => $labels, 'values' => $values];
    }

    private function statusPerDepartement($docIds, string $settings, string $t): array
    {
        $expired  = '(p.expiry_date > \'1900-01-01\' AND p.expiry_date < ?)';
        $reminder = '(p.expiry_date > \'1900-01-01\' AND p.expiry_date >= ? AND s.document_id IS NOT NULL AND DATEDIFF(p.expiry_date, ?) <= s.reminder_start_days)';

        $rows = DB::table('document_periods as p')
            ->join('documents as d', 'd.id_document', '=', 'p.document_id')
            ->leftJoin("{$settings} as s", function ($join) {
                $join->on('s.document_id', '=', 'p.document_id')->where('s.is_active', '=', 1);
            })
            ->where('p.is_current', 1)
            ->whereIn('p.document_id', $docIds)
            ->groupBy('d.departement_id')
            ->orderBy('d.departement_id')
            ->selectRaw(
                "d.departement_id, COUNT(*) AS total,
                 COALESCE(SUM{$expired}, 0) AS expired,
                 COALESCE(SUM{$reminder}, 0) AS reminder",
                [$t, $t, $t]
            )
            ->get();

        return [
            'labels'   => $rows->pluck('departement_id')->all(),
            'active'   => $rows->map(fn ($r) => max((int) $r->total - (int) $r->expired - (int) $r->reminder, 0))->all(),
            'reminder' => $rows->map(fn ($r) => (int) $r->reminder)->all(),
            'expired'  => $rows->map(fn ($r) => (int) $r->expired)->all(),
        ];
    }

    /** Expired atau di periode reminder, dan belum ada renewal berjalan. */
    private function needsAttention($docIds, string $settings, string $t): array
    {
        return DocumentPeriod::with(['document.departement'])
            ->where('is_current', true)
            ->whereIn('document_id', $docIds)
            ->whereNotNull('expiry_date')
            ->whereNotExists(function ($q) {
                $q->selectRaw('1')->from('renewals as r')
                    ->whereColumn('r.old_document_period_id', 'document_periods.id_document_period')
                    ->where('r.status', 'IN_PROGRESS');
            })
            ->where(function ($q) use ($settings, $t) {
                $q->where('expiry_date', '<', $t)
                    ->orWhereRaw(
                        "EXISTS (SELECT 1 FROM {$settings} s WHERE s.document_id = document_periods.document_id
                         AND s.is_active = 1 AND DATEDIFF(document_periods.expiry_date, ?) <= s.reminder_start_days)",
                        [$t]
                    );
            })
            ->orderBy('expiry_date')
            ->limit(10)
            ->get()
            ->map(function ($period) {
                $expired = $period->expiry_date->lt(today());

                return [
                    'url'         => route('documents.show', $period->document_id),
                    'id'          => $period->document_id,
                    'name'        => $period->document->name,
                    'departement' => $period->document->departement?->name ?? '-',
                    'expiry'      => $period->expiry_text,
                    'days'        => $period->days_left_text,
                    'badge'       => $expired ? 'bg-danger' : 'bg-warning text-dark',
                    'label'       => $expired ? 'Expired' : 'Reminder',
                ];
            })
            ->all();
    }

    private function renewalsInProgress($docIds): array
    {
        return Renewal::with(['oldPeriod.document.departement'])
            ->where('status', 'IN_PROGRESS')
            ->whereHas('oldPeriod', fn ($q) => $q->whereIn('document_id', $docIds))
            ->orderBy('date_estimated')
            ->limit(10)
            ->get()
            ->map(fn ($renewal) => [
                'url'            => route('renewals.show', $renewal),
                'name'           => $renewal->oldPeriod->document->name,
                'id'             => $renewal->oldPeriod->document_id,
                'departement'    => $renewal->oldPeriod->document->departement?->id_departement ?? '-',
                'start'          => $renewal->date_start?->format('d-m-Y') ?? '-',
                'estimated'      => $renewal->date_estimated?->format('d-m-Y') ?? '-',
                'estimate_text'  => $renewal->estimate_text,
                'estimate_badge' => $renewal->estimate_badge,
            ])
            ->all();
    }

    /** Khusus admin: apakah sistem notifikasi benar-benar bisa menjangkau penerima. */
    // private function health(User $user, string $settings): array
    // {
    //     $lastRun = NotificationLog::max('sent_at');

    //     $withoutEmployee = DB::table('departements as dp')
    //         ->whereExists(fn ($q) => $q->selectRaw('1')->from('documents as d')->whereColumn('d.departement_id', 'dp.id_departement'))
    //         ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('employees as e')
    //             ->whereColumn('e.departement_id', 'dp.id_departement')->where('e.is_active', 1))
    //         ->pluck('dp.name')
    //         ->all();

    //     return [
    //         'last_run'         => $lastRun ? Carbon::parse($lastRun)->diffForHumans() : 'Never',
    //         'sent_7d'          => NotificationLog::where('sent_at', '>=', now()->subDays(7))->count(),
    //         'no_reminder'      => Document::visibleTo($user)
    //             ->whereDoesntHave('reminders', fn ($q) => $q->where('is_active', true))->count(),
    //         'without_employee' => $withoutEmployee,
    //     ];
    // }

    /**
     * Dokumen tanpa pengaturan reminder aktif: belum punya baris reminder, atau barisnya nonaktif.
     * Dokumen ini tidak pernah dikirimi email.
     */
    private function withoutReminder(User $user): array
    {
        return Document::with(['departement', 'currentPeriod', 'reminders'])
            ->visibleTo($user)
            ->whereDoesntHave('reminders', fn ($q) => $q->where('is_active', true))
            ->get()
            ->sortBy(fn ($document) => $document->currentPeriod?->expiry_date?->timestamp ?? PHP_INT_MAX)
            ->map(function ($document) {
                $period  = $document->currentPeriod;
                $expired = $period?->expiry_date?->lt(today());

                return [
                    'url'         => route('documents.show', $document->id_document),
                    'id'          => $document->id_document,
                    'name'        => $document->name,
                    'departement' => $document->departement?->id_departement ?? '-',
                    'certificate' => $period?->certificate_no ?? '-',
                    'expiry'      => $period?->expiry_text ?? '-',
                    'expiry_sort' => $period?->expiry_date?->format('Y-m-d') ?? '9999-12-31',
                    'days'        => $period?->expiry_date ? $period->days_left_text : '-',
                    'badge'       => $period?->status_badge ?? 'bg-secondary',
                    'status'      => $expired ? 'Expired' : ($period?->status ?? '-'),
                    'setting'     => $document->reminders ? 'Inactive' : 'Not set',
                ];
            })
            ->values()
            ->all();
    }
}