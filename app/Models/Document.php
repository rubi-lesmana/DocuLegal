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
    public function scopeInReminderPeriod(Builder $query): Builder
    {
        $settings = (new DocumentReminder)->getTable();

        return $query
            ->whereHas('reminders', fn (Builder $r) => $r->where('is_active', true))
            ->whereHas('currentPeriod', function (Builder $period) use ($settings) {
                $period->whereNotNull('expiry_date')
                    ->whereRaw(
                        "DATEDIFF(document_periods.expiry_date, ?) <= (
                            SELECT s.reminder_start_days FROM {$settings} s
                            WHERE s.document_id = document_periods.document_id)",
                        [today()->toDateString()]
                    );
            });
    }

    public function getReminderDateAttribute(): ?Carbon
    {
        $reminder = $this->reminders;
        $period   = $this->currentPeriod;

        if (! $reminder || ! $reminder->is_active || ! $period || $period->is_lifetime) {
            return null;
        }

        return $period->expiry_date->copy()->subDays($reminder->reminder_start_days);
    }

    public function getReminderStatusAttribute(): string
    {
        $date = $this->reminder_date;

        if (! $date) {
            return 'No Reminder';
        }
        if (! $this->reminder->is_active) {
            return 'Nonaktif';
        }

        return $date->isFuture() ? 'Start ' . $date->format('d-m-Y') : 'In Progress';
    }

    // Active: pengaturan ada dan aktif | Inactive: ada tapi dinonaktifkan | Not yet: belum ada pengaturan
    public function getReminderStateAttribute(): string
    {
        $reminder = $this->reminders;

        return match (true) {
            $reminder === null  => 'Not yet',
            $reminder->is_active => 'Active',
            default             => 'Inactive',
        };
    }

    public function getReminderStateBadgeAttribute(): string
    {
        return match ($this->reminder_state) {
            'Active'   => 'bg-success',
            'Inactive' => 'bg-secondary',
            default    => 'bg-warning text-dark',
        };
    }



    public function getLabelAttribute(): string
    {
        return $this->id_publisher . ' - ' . $this->name;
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
