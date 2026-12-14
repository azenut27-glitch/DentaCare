<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
- Kinukuha ang covered service IDs ng isang dentist mula sa helper, `services` relation, o columns.
     */
    protected function resolveCoveredServiceIds(Dentist $dentist): array
    {
        if (method_exists($dentist, 'coveredServiceIds')) {
            return collect($dentist->coveredServiceIds())
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->unique()
                ->values()
                ->all();
        }

        $ids = collect($dentist->allowed_service_ids ?? [])
            ->when(!empty($dentist->service_id), fn ($c) => $c->push((int) $dentist->service_id));

        if (method_exists($dentist, 'services') && $dentist->relationLoaded('services')) {
            $ids = $ids->merge($dentist->services->pluck('id')->all());
        }

        return $ids
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
- Naglo-load ng active services, active dentists, service-to-dentist map,
- at appointments ng naka-login na user.
     */
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();

        $dentistQuery = Dentist::where('is_active', true)->orderBy('name');
        if (method_exists(Dentist::class, 'services')) {
            $dentistQuery->with('services');
        }
        $dentists = $dentistQuery->get();

        $serviceDentistMap = [];
        foreach ($services as $service) {
            $serviceId = (int) $service->id;

            $matched = $dentists->filter(function ($dentist) use ($serviceId) {
                $coveredIds = $this->resolveCoveredServiceIds($dentist);
                return in_array($serviceId, $coveredIds, true);
            })->values();

            $serviceDentistMap[$service->name] = $matched->map(fn ($d) => [
                'id' => $d->id,
                'name' => $d->name,
                'specialization' => $d->specialization ?? 'General Dentist',
                'available_days' => $d->available_days ?? 'By appointment',
                'available_time' => $d->available_time ?? 'By appointment',
            ])->all();
        }

        $appointments = Appointment::where('user_id', $request->user()->id)
            ->whereNull('archived_at')
            ->latest()
            ->get();

        return view('appointments.index', compact(
            'services',
            'dentists',
            'appointments',
            'serviceDentistMap'
        ));
    }

    /**
- Nagse-save ng bagong appointment na naka-`Pending` approval muna kasama ang `payment_method`.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service' => 'required|string|max:255',
            'dentist' => 'required|string|max:255',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'nullable|string|max:100',
            'payment_method' => 'required|string|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $activeService = Service::where('is_active', true)
            ->where('name', $validated['service'])
            ->first();

        if (!$activeService) {
            return back()
                ->withErrors(['service' => 'Please select an active dental service from the list.'])
                ->withInput();
        }

        $dentistQuery = Dentist::where('is_active', true)
            ->where('name', $validated['dentist']);
        if (method_exists(Dentist::class, 'services')) {
            $dentistQuery->with('services');
        }
        $activeDentist = $dentistQuery->first();

        if (!$activeDentist) {
            return back()
                ->withErrors(['dentist' => 'Please select an active dentist from the list.'])
                ->withInput();
        }

        $coveredServiceIds = $this->resolveCoveredServiceIds($activeDentist);
        if (!empty($coveredServiceIds) && !in_array((int) $activeService->id, $coveredServiceIds, true)) {
            return back()
                ->withErrors(['dentist' => 'Selected dentist is not assigned to the chosen dental service.'])
                ->withInput();
        }

        if (!empty($validated['appointment_time'])) {
            $slotTaken = Appointment::where('dentist', $activeDentist->name)
                ->whereDate('appointment_date', $validated['appointment_date'])
                ->where('appointment_time', $validated['appointment_time'])
                ->whereNull('archived_at')
                ->whereNotIn('status', ['Cancelled', 'Canceled'])
                ->exists();

            if ($slotTaken) {
                return back()
                    ->withErrors([
                        'appointment_time' => 'This time slot is already booked for the selected dentist. Please choose another time or doctor.',
                    ])
                    ->withInput();
            }
        }

        Appointment::create([
            'user_id' => $request->user()->id,
            'service' => $activeService->name,
            'dentist' => $activeDentist->name,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'] ?? null,
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'Pending',
        ]);

        return back()->with(
            'success',
            'Appointment submitted! Your booking status is now PENDING. Please wait for further notice and approval, thank you.'
        );
    }

    /**
- Nag-a-update ng appointment status papuntang `Cancel Requested` para sa naka-login na user.
     */
    public function requestCancel(Request $request, Appointment $appointment)
    {
        abort_unless((int) $appointment->user_id === (int) $request->user()->id, 403);

        $statusLower = strtolower(trim((string) $appointment->status));
        if (in_array($statusLower, ['cancelled', 'canceled', 'cancel requested', 'cancellation requested', 'done'], true)) {
            return back()->withErrors([
                'appointment' => 'This appointment can no longer be requested for cancellation.',
            ]);
        }

        $appointment->update([
            'status' => 'Cancel Requested',
        ]);

        return back()->with('success', 'Your cancellation request has been sent to the clinic.');
    }
}