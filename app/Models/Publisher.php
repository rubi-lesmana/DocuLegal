<?php

namespace App\Models;

use App\Models\DocumentPeriod;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    protected $table = 'publishers';
    protected $primaryKey = 'id_publisher';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_publisher',
        'name',
        'is_active',
    ];

    public static function generateId(): string
    {
        $last = static::lockForUpdate()
            ->where('id_publisher', 'like', 'PUB%')
            ->orderByRaw('CAST(SUBSTRING(id_publisher, 4) AS UNSIGNED) DESC')
            ->value('id_publisher');

        $next = $last ? ((int) substr($last, 3)) + 1 : 1;

        return 'PUB' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function getLabelAttribute(): string
    {
        return "{$this->id_publisher} - {$this->name}";
    }

    public function documentPeriods()
    {
        return $this->hasMany(DocumentPeriod::class, 'publisher_id', 'id_publisher');
    }
}
