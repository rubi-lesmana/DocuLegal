<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    public const REMINDER = 'REMINDER';
    public const RENEWAL_PENDING = 'RENEWAL_PENDING';

    public $timestamps = false;

    protected $fillable = ['document_period_id', 'type', 'recipients', 'sent_at'];

    protected $casts = ['sent_at' => 'datetime'];
}