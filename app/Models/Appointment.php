<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    /**
     * Mga column na puwedeng i-fill o i-update nang maramihan.
     */
    protected $fillable = [
        'user_id',
        'service',
        'dentist',
        'appointment_date',
        'appointment_time',
        'payment_method',
        'notes',
        'status',
        'archived_at',
    ];

    /**
     * Kino-convert ang `archived_at` sa Carbon datetime instance.
     */
    protected $casts = [
        'archived_at' => 'datetime',
    ];

    /**
     * Nag-uugnay ng appointment sa `User` model para makuha ang pangalan at email ng client.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}