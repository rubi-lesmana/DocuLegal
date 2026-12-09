<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentReminder extends Model
{
    protected $table = 'document_reminders';
    protected $primaryKey = 'document_id';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'document_id',
        'reminder_start_days',
        'reminder_interval_days',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id', 'id_document');
    }
}
