<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentHistory extends Model
{
    protected $table = 'document_histories';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'document_id', 'line_no', 'transaction_date', 'issuer', 'certificate_number', 'document_date', 
        'validity_period', 'validity_unit', 'due_date', 'reminder', 'date_process', 
        'date_estimate', 'status', 'changed_by',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'document_date'    => 'date:Y-m-d',
        'due_date'         => 'date:Y-m-d',
        'reminder'         => 'date:Y-m-d',
        'date_process'     => 'date:Y-m-d',
        'date_estimate'    => 'date:Y-m-d',
    ];

    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id', 'id_document');
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by', 'id');
    }
}
