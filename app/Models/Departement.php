<?php

namespace App\Models;

use App\Models\Document;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    protected $table = 'departements';
    protected $primaryKey = 'id_departement';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_departement',
        'name',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'departement_id', 'id_departement');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'departement_id', 'id_departement');
    }
    
    public function users()
    {
        return $this->hasMany(User::class, 'departement_id', 'id_departement');
    }
}
