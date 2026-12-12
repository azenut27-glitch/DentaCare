<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dentist extends Model
{
    /**
     * Tinutukoy kung aling mga column sa `dentists` table ang puwedeng i-save
     * kapag nag-add o nag-update ng dentist/doctor ang admin.
     */
    protected $fillable = [
        'name',           // Pangalan ng dentist o doctor
        'specialization', // Espesyalisasyon o recommended focus (hal. Orthodontist, General Dentist)
        'service_id',     // Opsyonal na primary/recommended service ID kung may column sa dentists table
        'is_active',      // Active status para sa sync at archive/restore
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Primary / recommended service ng dentist (kung may `service_id` column).
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Iba pang services na kaya ring gawin ng dentist (kung may `dentist_service` pivot table).
     */
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'dentist_service');
    }
}