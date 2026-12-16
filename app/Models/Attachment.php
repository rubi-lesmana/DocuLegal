<?php

namespace App\Models;

use App\Models\DocumentPeriod;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Number;

class Attachment extends Model
{
    use HasUlids, SoftDeletes;

    protected $primaryKey = 'id_attachment';
    public $timestamps = false;
    protected $fillable = [
        'document_period_id',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'uploaded_by',
        'uploaded_at',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'file_size' => 'integer',
    ];

    public function getSizeTextAttribute(): string
    {
        return Number::fileSize((int) $this->file_size, precision: 1);
    }

    public function period()
    {
        return $this->belongsTo(DocumentPeriod::class, 'document_period_id', 'id_document_period');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by', 'id');
    }
}
