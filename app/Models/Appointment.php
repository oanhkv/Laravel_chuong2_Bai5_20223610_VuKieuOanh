<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'appointment_date',
        'appointment_time',
        'notes',
        'is_canceled'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'is_canceled' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Scope kiểm tra trùng lịch
    public function scopeOverlapping($query, $date, $time)
    {
        return $query->where('appointment_date', $date)
                     ->where('appointment_time', $time)
                     ->where('is_canceled', false);
    }
}