<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Notification;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

/*
|--------------------------------------------------------------------------
| AdminController
|--------------------------------------------------------------------------
| Humahawak sa lahat ng administrative actions sa DentaCare system:
| - Pag-load ng Admin Dashboard at mga lists (appointments, services, dentists, clients)
| - Pamamahala ng Dental Services (add, update, archive, restore, delete)
| - Pamamahala ng Dentists / Doctors (add, update, archive, restore, delete, at availability)
| - Pag-approve, pag-cancel, pag-mark as Done, at pag-archive ng appointments
| - Pagpapadala ng email sa napiling client at pamamahala ng natanggap na client emails
| - Pag-update ng admin profile
*/
class AdminController extends Controller
{
    /**
- Naglo-load ng Admin Dashboard at hinahati ang appointments ayon sa estado
- (active/pending, ongoing/approved, done, at archived), pati services, dentists, at clients.
     */
    public function index()
    {
        $allAppointments = Appointment::with('user')->latest()->get();

        // Active / Pending appointments na hindi naka-archive at hindi pa Approved o Done
        $activeAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && !in_array($status, ['approved', 'done'], true);
        });

        // On Going appointments na naka-Approved na at hindi pa naka-archive
        $ongoingAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && $status === 'approved';
        });

        // Completed / Done appointments na hindi pa naka-archive
        $doneAppointments = $allAppointments->filter(function ($item) {
            $status = strtolower(trim((string) $item->status));
            return is_null($item->archived_at) && $status === 'done';
        });

        // Archived appointments na may timestamp sa `archived_at`
        $archivedAppointments = $allAppointments->filter(function ($item) {
            return !is_null($item->archived_at);
        });

        // Active at Archived dental services para sa Admin management
        $activeServices = Service::where('is_active', true)->latest()->get();
        $archivedServices = Service::where('is_active', false)->latest()->get();

        // Active at Archived dentists para sa Admin management at patient booking form
        $dentistQuery = Dentist::where('is_active', true);
        if (method_exists(Dentist::class, 'services')) {
            $dentistQuery->with('services');
        }
        $activeDentists = $dentistQuery->latest()->get();

        $archivedDentists = Dentist::where('is_active', false)->latest()->get();

        // Alias variables para madaling ma-access sa Admin Blade views
        $services = $activeServices;
        $dentists = $activeDentists;

        // Lahat ng non-admin user accounts / clients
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

    /**
- Nagbubukas ng Admin Profile edit page.
     */
    public function editProfile(Request $request)
    {
        return view('admin.profile', [
            'user' => $request->user(),
        ]);
    }

    /**
- Nag-a-update ng pangalan at email ng naka-login na Admin user.
     */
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

        // Kung binago ang email, kailangang i-verify ulit ang bagong email address
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
- Nagdadagdag ng isa o maraming bagong dental service sa database.
     */
    public function storeService(Request $request)
    {
        // Kung maramihang rows (`services[]`) ang ipinasa mula sa bulk add form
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

                // Nilalaktawan ang ganap na blangkong row
                if ($name === '' && ($price === null || $price === '')) {
                    continue;
                }

                // Tinitiyak na may pangalan at valid na presyo ang bawat pinapasukang service
                if ($name === '' || $price === null || $price === '' || !is_numeric($price) || (float) $price < 0) {
                    return redirect()
                        ->route('admin.dashboard', ['tab' => 'services'])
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
                return redirect()
                    ->route('admin.dashboard', ['tab' => 'services'])
                    ->withErrors(['services' => 'Please enter at least one service with a name and price.'])
                    ->withInput();
            }

            $label = $createdCount === 1 ? '1 dental service added.' : "{$createdCount} dental services added.";
            return redirect()
                ->route('admin.dashboard', ['tab' => 'services'])
                ->with('success', $label);
        }

        // Single service form submission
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

        return redirect()
            ->route('admin.dashboard', ['tab' => 'services'])
            ->with('success', 'New dental service added.');
    }

    /**
- Nag-a-update ng detalye (pangalan, presyo, at description) ng isang dental service.
     */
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

        return redirect()
            ->route('admin.dashboard', ['tab' => 'services'])
            ->with('success', 'Dental service updated.');
    }

    /**
- Nag-a-archive / nagde-deactivate ng dental service (`is_active = false`).
     */
    public function archiveService(Service $service)
    {
        $service->update(['is_active' => false]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'services'])
            ->with('success', 'Service moved to archive.');
    }

    /**
- Nagre-restore ng naka-archive na dental service (`is_active = true`).
     */
    public function restoreService(Service $service)
    {
        $service->update(['is_active' => true]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'services'])
            ->with('success', 'Service restored and active.');
    }

    /**
- Nagbubura nang tuluyan ng dental service sa database.
     */
    public function destroyService(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'services'])
            ->with('success', 'Service permanently removed.');
    }

    /**
- Pinagsasama ang `service_id` at `service_ids` bilang malinis na array ng service IDs.
     */
    protected function resolveDentistServiceIds(array $validated): array
    {
        return collect($validated['service_ids'] ?? [])
            ->when(!empty($validated['service_id']), fn ($c) => $c->push((int) $validated['service_id']))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
- Nililinis at pinagsasama ang multiple duty time slots (naka-` | ` o newlines).
     */
    protected function normalizeDutyTime(?string $rawTime): ?string
    {
        $text = trim((string) ($rawTime ?? ''));
        if ($text === '') {
            return null;
        }

        $parts = collect(preg_split('/\s*\|\s*|\r\n|\r|\n/', $text))
            ->map(fn ($slot) => trim((string) $slot))
            ->filter(fn ($slot) => $slot !== '')
            ->unique()
            ->values()
            ->all();

        return !empty($parts) ? implode(' | ', $parts) : null;
    }

    /**
- Nagdadagdag ng bagong dentist kasama ang specialization, covered services,
- at ang available days at multiple available time slots na sine-set ng Admin.
     */
    public function storeDentist(Request $request)
    {
        // Vine-validate ang inputs mula sa Add Dentist form kasama ang availability fields
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',
            'available_days' => 'nullable|string|max:255',
            'available_time' => 'nullable|string|max:500',
        ]);

        $serviceIds = $this->resolveDentistServiceIds($validated);

        // Kinukuha ang primary service kung may napili upang magsilbing fallback specialization
        $primaryService = !empty($validated['service_id'])
            ? Service::find($validated['service_id'])
            : null;

        $specializationText = trim((string) ($validated['specialization'] ?? ''));
        if ($specializationText === '') {
            $specializationText = $primaryService?->name ?? 'General Dentist';
        }

        $primaryServiceId = $validated['service_id'] ?? ($serviceIds[0] ?? null);

        // Base attributes na ise-save sa `dentists` table
        $data = [
            'name' => trim((string) $validated['name']),
            'specialization' => $specializationText,
            'is_active' => true,
        ];

        // Sine-save ang primary service ID kung may `service_id` column
        if (Schema::hasColumn('dentists', 'service_id')) {
            $data['service_id'] = $primaryServiceId;
        }

        // Pinagsasama ang `service_ids` at primary `service_id` bilang unique array ng covered services
        if (Schema::hasColumn('dentists', 'allowed_service_ids')) {
            $data['allowed_service_ids'] = $serviceIds;
        }

        // Sine-save ang available days ng dentist (hal. "Mon, Wed, Fri" o "Mon - Sat")
        if (Schema::hasColumn('dentists', 'available_days')) {
            $daysText = trim((string) ($validated['available_days'] ?? ''));
            $data['available_days'] = $daysText !== '' ? $daysText : null;
        }

        // Sine-save ang multiple available time slots ng dentist (hal. "9:00 AM - 12:00 PM | 2:00 PM - 5:00 PM")
        if (Schema::hasColumn('dentists', 'available_time')) {
            $data['available_time'] = $this->normalizeDutyTime($validated['available_time'] ?? null);
        }

        $dentist = Dentist::create($data);

        // Sine-sync din sa pivot relation kung may `services()` relationship sa Dentist model
        if (method_exists($dentist, 'services')) {
            $dentist->services()->sync($serviceIds);
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'active-both'])
            ->with('success', 'New dentist/doctor added with specialized title, services, and duty schedules.');
    }

    /**
- Nag-a-update ng existing dentist record kasama ang covered services
- at ang available days at multiple available time slots na sine-set ng Admin.
     */
    public function updateDentist(Request $request, Dentist $dentist)
    {
        // Vine-validate ang inputs mula sa Edit Dentist form kasama ang availability fields
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'service_ids' => 'nullable|array',
            'service_ids.*' => 'exists:services,id',
            'available_days' => 'nullable|string|max:255',
            'available_time' => 'nullable|string|max:500',
        ]);

        $serviceIds = $this->resolveDentistServiceIds($validated);

        // Kinukuha ang primary service kung may napili upang magsilbing fallback specialization
        $primaryService = !empty($validated['service_id'])
            ? Service::find($validated['service_id'])
            : null;

        $specializationText = trim((string) ($validated['specialization'] ?? ''));
        if ($specializationText === '') {
            $specializationText = $primaryService?->name ?? ($dentist->specialization ?: 'General Dentist');
        }

        $primaryServiceId = $validated['service_id'] ?? ($serviceIds[0] ?? $dentist->service_id);

        // Base updated attributes para sa dentist
        $data = [
            'name' => trim((string) $validated['name']),
            'specialization' => $specializationText,
        ];

        // Ina-update ang primary service ID kung may `service_id` column
        if (Schema::hasColumn('dentists', 'service_id')) {
            $data['service_id'] = $primaryServiceId;
        }

        // Ina-update ang listahan ng covered services ng dentist
        if (Schema::hasColumn('dentists', 'allowed_service_ids')) {
            $data['allowed_service_ids'] = $serviceIds;
        }

        // Ina-update ang available days ng dentist
        if (Schema::hasColumn('dentists', 'available_days')) {
            $daysText = trim((string) ($validated['available_days'] ?? ''));
            $data['available_days'] = $daysText !== '' ? $daysText : null;
        }

        // Ina-update ang multiple available time slots ng dentist
        if (Schema::hasColumn('dentists', 'available_time')) {
            $data['available_time'] = $this->normalizeDutyTime($validated['available_time'] ?? null);
        }

        $dentist->update($data);

        // Sine-sync din sa pivot relation kung may `services()` relationship sa Dentist model
        if (method_exists($dentist, 'services')) {
            $dentist->services()->sync($serviceIds);
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'active-both'])
            ->with('success', 'Dentist / doctor updated.');
    }

    /**
- Nag-a-archive / nagde-deactivate ng dentist (`is_active = false`).
     */
    public function archiveDentist(Dentist $dentist)
    {
        $dentist->update(['is_active' => false]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'active-both'])
            ->with('success', 'Dentist moved to archive.');
    }

    /**
- Nagre-restore ng naka-archive na dentist (`is_active = true`).
     */
    public function restoreDentist(Dentist $dentist)
    {
        $dentist->update(['is_active' => true]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'active-both'])
            ->with('success', 'Dentist restored and active.');
    }

    /**
- Nagbubura nang tuluyan ng dentist record sa database.
     */
    public function destroyDentist(Dentist $dentist)
    {
        $dentist->delete();

        return redirect()
            ->route('admin.dashboard', ['tab' => 'active-both'])
            ->with('success', 'Dentist / doctor permanently removed.');
    }

    /**
- Nag-a-approve ng appointment (maliban kung cancelled/cancel requested),
- inilalabas sa archive kung naka-archive, at nagpapadala ng approval email sa client.
     */
    public function approveAppointment(Appointment $appointment)
    {
        $statusLower = strtolower(trim((string) $appointment->status));

        if (in_array($statusLower, ['cancelled', 'canceled', 'cancel requested', 'cancellation requested'], true)) {
            return redirect()
                ->route('admin.dashboard', ['tab' => 'appointments'])
                ->withErrors([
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
            $bodyText = "Hello {$appointment->user->name},\n\nYour appointment at DentaCare has been APPROVED and is now On Going.{$scheduleLine}\n\nThank you!";

            Mail::raw(
                $bodyText,
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Approved');
                }
            );
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', 'Appointment approved and moved to Approved / On Going.');
    }

    /**
- Nag-a-approve ng cancellation request ng appointment at nagpapadala ng confirmation email sa client.
     */
    public function approveCancellation(Appointment $appointment)
    {
        $appointment->update([
            'status' => 'Cancelled',
            'archived_at' => null,
        ]);

        if ($appointment->user && $appointment->user->email) {
            $bodyText = "Hello {$appointment->user->name},\n\nYour appointment cancellation at DentaCare has been APPROVED.\n\nPlease book again anytime.";

            Mail::raw(
                $bodyText,
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Cancellation Approved');
                }
            );
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', 'Appointment cancellation approved and email sent to client.');
    }

    /**
- Minamarkahan ang appointment bilang `Done` at nagpapadala ng completion email sa client.
     */
    public function markAsDone(Appointment $appointment)
    {
        $appointment->update(['status' => 'Done']);

        if ($appointment->user && $appointment->user->email) {
            $bodyText = "Hello {$appointment->user->name},\n\nYour appointment at DentaCare is now marked as DONE.\n\nThank you for visiting us!";

            Mail::raw(
                $bodyText,
                function ($message) use ($appointment) {
                    $message->to($appointment->user->email)
                            ->subject('DentaCare - Appointment Completed');
                }
            );
        }

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', 'Appointment marked as Done.');
    }

    /**
- Inililipat sa Archive ang appointment sa pamamagitan ng paglalagay ng `archived_at` timestamp.
     */
    public function archiveAppointment(Appointment $appointment)
    {
        $appointment->update(['archived_at' => now()]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', 'Appointment moved to Archive.');
    }

    /**
- Ibabalik mula sa Archive ang appointment sa pamamagitan ng pag-clear ng `archived_at`.
     */
    public function unarchiveAppointment(Appointment $appointment)
    {
        $appointment->update(['archived_at' => null]);

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', 'Appointment restored from Archive.');
    }

    /**
- Nagpapadala ng custom email message mula sa Admin papunta sa ISANG napiling client email
- at diretsong sine-save ang notification LAMANG sa client na may eksaktong email na iyon.
     */
    public function sendEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:3000',
            'appointment_id' => 'nullable|integer|exists:appointments,id',
        ]);

        $targetEmail = strtolower(trim($validated['email']));

        Mail::raw($validated['body'], function ($message) use ($targetEmail, $validated) {
            $message->to($targetEmail)
                    ->subject($validated['subject']);
        });

        $pushedToBell = $this->pushNotificationToClient(
            $targetEmail,
            $validated['subject'],
            $validated['body'],
            $validated['appointment_id'] ?? null
        );

        $statusMessage = $pushedToBell
            ? 'Email sent to ' . $targetEmail . ' and added to client notification bell.'
            : 'Email sent to ' . $targetEmail . '.';

        return redirect()
            ->route('admin.dashboard', ['tab' => 'appointments'])
            ->with('success', $statusMessage);
    }

    /**
- Naghahanap ng ISANG registered client gamit ang eksaktong email at nag-i-insert ng unread notification
- para lamang sa client na iyon.
     */
    protected function pushNotificationToClient(string $email, string $title, string $message, ?int $appointmentId = null): bool
    {
        $client = User::whereRaw('LOWER(TRIM(email)) = ?', [strtolower(trim($email))])->first();

        if (!$client) {
            return false;
        }

        Notification::create([
            'user_id' => $client->id,
            'appointment_id' => $appointmentId,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
        ]);

        return true;
    }

    /**
- Naglo-load ng mga email/mensaheng natanggap mula sa clients na naka-save sa `storage/app/client_emails.json`.
     */
    public function receivedEmails()
    {
        $storagePath = storage_path('app/client_emails.json');
        $clientEmails = file_exists($storagePath)
            ? (json_decode(file_get_contents($storagePath), true) ?: [])
            : [];

        return view('admin.emails', compact('clientEmails'));
    }

    /**
- Minamarkahan bilang read ang isang natanggap na client email sa `storage/app/client_emails.json`.
     */
    public function markReceivedEmailRead(string $id)
    {
        $storagePath = storage_path('app/client_emails.json');
        $messages = file_exists($storagePath)
            ? (json_decode(file_get_contents($storagePath), true) ?: [])
            : [];

        foreach ($messages as &$item) {
            if (($item['id'] ?? null) === $id) {
                $item['is_read'] = true;
            }
        }

        file_put_contents($storagePath, json_encode($messages, JSON_PRETTY_PRINT));

        return back()->with('success', 'Client email marked as read.');
    }

    /**
- Nagbubura ng isang natanggap na client email mula sa `storage/app/client_emails.json`.
     */
    public function deleteReceivedEmail(string $id)
    {
        $storagePath = storage_path('app/client_emails.json');
        $messages = file_exists($storagePath)
            ? (json_decode(file_get_contents($storagePath), true) ?: [])
            : [];

        $messages = array_values(array_filter($messages, fn ($item) => ($item['id'] ?? null) !== $id));

        file_put_contents($storagePath, json_encode($messages, JSON_PRETTY_PRINT));

        return back()->with('success', 'Client email removed.');
    }
}