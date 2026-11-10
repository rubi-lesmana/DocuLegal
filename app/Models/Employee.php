<?php

namespace App\Models;

use App\Models\Departement;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $primaryKey = 'id_employee';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_employee',
        'name',
        'email',
        'departement_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'departement_id', 'id_departement');
    }
}
