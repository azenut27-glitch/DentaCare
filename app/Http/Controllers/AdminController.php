<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $allAppointments = Appointment::with('user')->latest()->get();

        $activeAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && !in_array($status, ['approved', 'done'], true);
        });

        $ongoingAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && $status === 'approved';
        });

        $doneAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && $status === 'done';
        });

        $archivedAppointments = $allAppointments->filter(function ($item) {
            return !is_null($item->archived_at);
        });

        $activeServices = Service::where('is_active', true)->latest()->get();
        $archivedServices = Service::where('is_active', false)->latest()->get();

        $activeDentists = Dentist::where('is_active', true)->latest()->get();
        $archivedDentists = Dentist::where('is_active', false)->latest()->get();

        $services = $activeServices;
        $dentists = $activeDentists;

        $clients = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('admin.dashboard', compact(
            'activeAppointments',
            'ongoingAppointments',
            'doneAppointments',
            'archivedAppointments',
            'activeServices',
            'archivedServices',
            'activeDentists',
            'archivedDentists',
            'services',
            'dentists',
            'clients'
        ));
    }

    public function editProfile(Request $request)
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id),
            ],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    public function storeService(Request $request)
    {
        if ($request->has('services') && is_array($request->input('services'))) {
            $validated = $request->validate([
                'services' => 'required|array|min:1',
                'services.*.name' => 'nullable|string|max:255',
                'services.*.price' => 'nullable|numeric|min:0',
                'services.*.description' => 'nullable|string|max:1000',
            ]);

            $createdCount = 0;

            foreach ($validated['services'] as $row) {
                $name = trim((string) ($row['name'] ?? ''));
                $price = $row['price'] ?? null;

                if ($name === '' && ($price === null || $price === '')) {
                    continue;
                }

                if ($name === '' || $price === null || $price === '' || !is_numeric($price) || (float) $price < 0) {
                    return back()
                        ->withErrors(['services' => 'Each service row must include both a Service Name and a valid Price (0 or higher).'])
                        ->withInput();
                }

                Service::create([
                    'name' => $name,
                    'price' => (float) $price,
                    'description' => !empty($row['description']) ? trim((string) $row['description']) : null,
                    'is_active' => true,
                ]);

                $createdCount++;
            }

            if ($createdCount === 0) {
                return back()
                    ->withErrors(['services' => 'Please enter at least one service with a name and price.'])
                    ->withInput();
            }

            $label = $createdCount === 1 ? '1 dental service added.' : "{$createdCount} dental services added.";
            return back()->with('success', $label);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        Service::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'New dental service added.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);

        $service->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Dental service updated.');
    }

    public function archiveService(Service $service)
    {
        $service->update(['is_active' => false]);

        return back()->with('success', 'Service moved to archive.');
    }

    public function restoreService(Service $service)
    {
        $service->update(['is_active' => true]);

        return back()->with('success', 'Service restored and active.');
    }

    public function storeDentist(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',
        ]);

        $primaryService = !empty($validated['service_id'])
            ? Service::find($validated['service_id'])
            : null;

        $specializationText = trim((string) ($validated['specialization'] ?? ''));
        if ($specializationText === '') {
            $specializationText = $primaryService?->name ?? 'General Dentist';
        }

        $data = [
            'name' => $validated['name'],
            'specialization' => $specializationText,
            'is_active' => true,
        ];

        if (Schema::hasColumn('dentists', 'service_id')) {
            $data['service_id'] = $validated['service_id'] ?? null;
        }

        if (Schema::hasColumn('dentists', 'allowed_service_ids')) {
            $data['allowed_service_ids'] = collect($validated['service_ids'] ?? [])
                ->when(!empty($validated['service_id']), fn ($c) => $c->push((int) $validated['service_id']))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();
        }

        Dentist::create($data);

        return back()->with('success', 'New dentist/doctor added.');
    }

    public function updateDentist(Request $request, Dentist $dentist)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',
        ]);

        $primaryService = !empty($validated['service_id'])
            ? Service::find($validated['service_id'])
            : null;

        $specializationText = trim((string) ($validated['specialization'] ?? ''));
        if ($specializationText === '') {
            $specializationText = $primaryService?->name ?? ($dentist->specialization ?: 'General Dentist');
        }

        $data = [
            'name' => $validated['name'],
            'specialization' => $specializationText,
        ];

        if (Schema::hasColumn('dentists', 'service_id')) {
            $data['service_id'] = $validated['service_id'] ?? null;
        }

        if (Schema::hasColumn('dentists', 'allowed_service_ids')) {
            $data['allowed_service_ids'] = collect($validated['service_ids'] ?? [])
                ->when(!empty($validated['service_id']), fn ($c) => $c->push((int) $validated['service_id']))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values()
                ->all();
        }

        $dentist->update($data);

        return back()->with('success', 'Dentist / doctor updated.');
    }

    public function archiveDentist(Dentist $dentist)
    {
        $dentist->update(['is_active' => false]);

        return back()->with('success', 'Dentist moved to archive.');
    }

    public function restoreDentist(Dentist $dentist)
    {
        $dentist->update(['is_active' => true]);

        return back()->with('success', 'Dentist restored and active.');
    }

    public function approveAppointment(Appointment $appointment)
    {
        $statusLower = strtolower(trim((string) $appointment->status));

        if (in_array($statusLower, ['cancelled', 'canceled', 'cancel requested', 'cancellation requested'], true)) {
            return back()->withErrors([
                'appointment' => 'Cannot approve a cancelled or cancel-requested appointment.',
            ]);
        }

        $appointment->update([
            'status' => 'Approved',
            'archived_at' => null,
        ]);

        if ($appointment->user && $appointment->user->email) {
            $scheduleText = trim(($appointment->appointment_date ?? '') . ' ' . ($appointment->appointment_time ?? ''));
            $scheduleLine = $scheduleText !== '' ? "\nAppointment Schedule: {$scheduleText}" : '';

            Mail::raw(
                "Hello {$appointment->user->name},\n\nYour appointment at DentaCare has been APPROVED and is now On Going.{$scheduleLine}\n\nThank you!",
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Approved');
                }
            );
        }

        return back()->with('success', 'Appointment approved and moved to Approved / On Going.');
    }

    public function approveCancellation(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'Cancelled',
            'archived_at' => null,
        ]);

        if ($appointment->user && $appointment->user->email) {
            Mail::raw(
                "Hello {$appointment->user->name},\n\nYour appointment cancellation at DentaCare has been APPROVED.\n\nPlease book again anytime.",
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Cancellation Approved');
                }
            );
        }

        return back()->with('success', 'Appointment cancellation approved and email sent to client.');
    }

    public function markAsDone(Appointment $appointment)
    {
        $appointment->update(['status' => 'Done']);

        if ($appointment->user && $appointment->user->email) {
            Mail::raw(
                "Hello {$appointment->user->name},\n\nYour appointment at DentaCare is now marked as DONE.\n\nThank you for visiting us!",
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Completed');
                }
            );
        }

        return back()->with('success', 'Appointment marked as Done.');
    }

    public function archiveAppointment(Appointment $appointment)
    {
        $appointment->update(['archived_at' => now()]);

        return back()->with('success', 'Appointment moved to Archive.');
    }

    public function unarchiveAppointment(Appointment $appointment)
    {
        $appointment->update(['archived_at' => null]);

        return back()->with('success', 'Appointment restored from Archive.');
    }

    public function sendEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:3000',
        ]);

        Mail::raw($validated['body'], function ($message) use ($validated) {
            $message->to($validated['email'])
                    ->subject($validated['subject']);
        });

        return back()->with('success', 'Email sent to ' . $validated['email'] . '.');
    }
}