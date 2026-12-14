<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dentist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'service_id',
        'allowed_service_ids',
        'available_days',
        'available_time',
        'is_active',
    ];

    protected $casts = [
        'allowed_service_ids' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Primary specialized service ng dentist (kung may naka-set na service_id).
     */
    public function primaryService()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Ibinabalik ang lahat ng unique service IDs na covered ng dentist
     * (pinagsama ang primary service_id at ang allowed_service_ids JSON array).
     *
     * @return array<int, int>
     */
    public function coveredServiceIds(): array
    {
        $ids = is_array($this->allowed_service_ids) ? $this->allowed_service_ids : [];

        if (!empty($this->service_id)) {
            $ids[] = (int) $this->service_id;
        }

        return collect($ids)
            ->filter(fn ($id) => $id !== null && $id !== '')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Chine-check kung covered ng dentist ang isang partikular na Service ID.
     */
    public function coversService(int $serviceId): bool
    {
        return in_array($serviceId, $this->coveredServiceIds(), true);
    }

    /**
     * Scope para kunin lang ang active dentists na naka-assign sa isang service ID.
     */
    public function scopeForService($query, int $serviceId)
    {
        return $query->where('is_active', true)->where(function ($q) use ($serviceId) {
            $q->where('service_id', $serviceId)
              ->orWhereJsonContains('allowed_service_ids', $serviceId)
              ->orWhereJsonContains('allowed_service_ids', (string) $serviceId);
        });
    }
}