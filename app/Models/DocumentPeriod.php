<?php

namespace App\Models;

use App\Models\Attachment;
use App\Models\Renewal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DocumentPeriod extends Model
{
    protected $primaryKey = 'id_document_period';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'document_id',
        'publisher_id',
        'certificate_no',
        'issue_date',
        'expiry_date',
        'is_current',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'is_current' => 'boolean',
    ];

    protected static function booted(): void
    {
        // ID otomatis: DP-{4 angka terakhir id_document}-V{urutan berikutnya}
        // Contoh: DOC0399 -> DP-0399-V1, lalu DP-0399-V2
        static::creating(function (self $period) {
            if ($period->getKey()) {
                return;
            }

            // Kunci baris dokumen agar dua proses tidak mengambil urutan yang sama.
            // Efektif jika pembuatan periode berada di dalam DB::transaction().
            DB::table('documents')->where('id_document', $period->document_id)->lockForUpdate()->first();

            $max = static::where('document_id', $period->document_id)
                ->selectRaw("MAX(CAST(SUBSTRING_INDEX(id_document_period, '-V', -1) AS UNSIGNED)) AS n")
                ->value('n');

            $period->id_document_period = 'DP-' . substr($period->document_id, -4) . '-V' . (((int) $max) + 1);
        });
    }

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id', 'id_document');
    }

    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id', 'id_publisher');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'document_period_id', 'id_document_period');
    }

    public function renewals()
    {
        return $this->hasMany(Renewal::class, 'old_document_period_id', 'id_document_period');
    }

   // NULL atau 0000-00-00 = lifetime
public function getIsLifetimeAttribute(): bool
{
    $raw = $this->getRawOriginal('expiry_date');

    return ! $raw || $raw < '1900-01-01';
}

public function getStatusAttribute(): string
{
    if ($this->is_lifetime) {
        return 'Lifetime';
    }

    if ($this->expiry_date->isPast()) {
        return 'Expired';
    }

    return today()->diffInDays($this->expiry_date) <= 90 ? 'Expiring soon' : 'Active';
}

public function getExpiryLabelAttribute(): string
{
    return $this->is_lifetime
        ? 'Lifetime'
        : $this->expiry_date->format('d-m-Y');
}

    public function activeRenewal()
    {
        return $this->hasOne(Renewal::class, 'old_document_period_id', 'id_document_period')
            ->whereIn('status', ['IN_PROGRESS', 'COMPLETED']);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Active'        => 'bg-success',
            'Expiring soon' => 'bg-warning text-dark',
            'Expired'       => 'bg-danger',
            default         => 'bg-info', // Lifetime
        };
    }

    public function getDaysLeftTextAttribute(): string
    {
        if (! $this->expiry_date) {
            return '-';
        }

        $days = (int) today()->diffInDays($this->expiry_date, false);

        return $days >= 0 ? "{$days} days" : abs($days) . ' days overdue';
    }

    public function getExpiryTextAttribute(): string
    {
        return $this->expiry_date?->format('d-m-Y') ?? 'Lifetime';
    }
}
