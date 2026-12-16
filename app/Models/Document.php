<?php

namespace App\Models;

use App\Models\Departement;
use App\Models\DocumentHistory;
use App\Models\DocumentPeriod;
use App\Models\DocumentReminder;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Document extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id_document';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_document',
        'name',
        'departement_id',
        'original_document',
        'copy_document',
        'added_by',
    ];

    public function scopeVisibleTo(Builder $query, $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if (blank($user->departement_id)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('departement_id', $user->departement_id);
    }

    public function reminders()
    {
        return $this->hasOne(DocumentReminder::class, 'document_id', 'id_document');
    }

    // Tanggal reminder mulai dikirim
    public function getReminderDateAttribute(): ?Carbon
    {
        $expiry = $this->currentPeriod?->expiry_date;

        if (! $expiry) {
            return null; // berlaku selamanya atau belum ada periode
        }

        $days = $this->reminder?->reminder_start_days ?? 90;

        return $expiry->copy()->subDays($days);
    }

    public function getLabelAttribute(): string
    {
        return $this->id_publisher . ' - ' . $this->name;
    }

    // Teks status reminder untuk tabel
    public function getReminderStatusAttribute(): string
    {
        $date = $this->reminder_date;

        if (! $date) {
            return 'Tidak ada reminder';
        }
        if ($this->reminder && ! $this->reminder->is_active) {
            return 'Nonaktif';
        }

        return $date->isFuture() ? 'Mulai ' . $date->format('d-m-Y') : 'Sedang berjalan';
    }


    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'id_departement');
    }

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by', 'id');
    }

    public function histories()
    {
        return $this->hasOne(DocumentHistory::class, 'document_id', 'id_document')
            ->ofMany('line_no', 'max');
    }

    public function periods()
    {
        return $this->hasMany(DocumentPeriod::class, 'document_id', 'id_document');
    }

    public function currentPeriod()
    {
        return $this->hasOne(DocumentPeriod::class, 'document_id', 'id_document')
            ->where('is_current', true);
    }
}
