<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;

class EmailCc extends Model
{
    protected $table = 'email_ccs';
    protected $fillable = [
        'employee_id','is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id_employee');
    }

    // Daftar email CC yang aktif (employee juga harus aktif)
    public static function emails(): array
    {
        return static::query()
            ->where('is_active', true)
            ->whereHas('employee', fn ($q) => $q->where('is_active', true))
            ->with('employee:id_employee,email')
            ->get()
            ->pluck('employee.email')
            ->unique()
            ->values()
            ->all();
    }

    public function employees()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id_employee');
    }

    // Employee nonaktif tidak ikut dikirimi CC, walaupun baris ini aktif.
    public function getEmployeeInactiveAttribute(): bool
    {
        return ! $this->employee?->is_active;
    }

    // Daftar email CC yang benar-benar dipakai saat mengirim notifikasi
    public static function email(): array
    {
        return static::query()
            ->where('is_active', true)
            ->whereHas('employee', fn ($q) => $q->where('is_active', true))
            ->with('employee:id_employee,email')
            ->get()
            ->pluck('employee.email')
            ->unique()
            ->values()
            ->all();
    }
}
