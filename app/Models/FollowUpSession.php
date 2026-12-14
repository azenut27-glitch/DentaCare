<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUpSession extends Model
{
    protected $fillable = [
        'user_id',
        'appointment_id',
        'patient_name',
        'patient_email',
        'service_name',
        'follow_up_type',
        'next_session_date',
        'status',
        'notes',
    ];
}