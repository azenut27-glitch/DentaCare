<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientDiscount extends Model
{
    protected $fillable = [
        'user_id',
        'appointment_id',
        'patient_name',
        'patient_email',
        'base_amount',
        'discount_type',
        'discount_value',
        'discount_amount',
        'final_amount',
        'reason',
    ];
}