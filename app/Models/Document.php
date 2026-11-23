<?php

namespace App\Models;

use App\Models\Departement;
use App\Models\DocumentHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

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
}
