<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Renewal extends Model
{
    use HasUlids;

    protected $table = 'renewals';
    protected $primaryKey = 'id_renewal';

    protected $fillable = [
        'old_document_period_id', 'new_document_period_id',
        'status','date_start', 'date_estimated', 'submitted_at', 'completed_at', 'notes',
    ];

    protected $casts = [
        'date_start'        => 'date',
        'date_estimated'    => 'date',
        'completed_at'      => 'date',
    ];

    public function oldPeriod()
    {
        return $this->belongsTo(DocumentPeriod::class, 'old_document_period_id', 'id_document_period');
    }

    public function newPeriod()
    {
        return $this->belongsTo(DocumentPeriod::class, 'new_document_period_id', 'id_document_period');
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->status === 'IN_PROGRESS';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'IN_PROGRESS'   => 'In Progress',
            'COMPLETED'     => 'Completed',
            default         => 'Cancelled',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'IN_PROGRESS'   => 'badge-info badge-pill',
            'COMPLETED'     => 'badge-success badge-pill',
            default         => 'badge-secondary badge-pill',
        };
    }
}
