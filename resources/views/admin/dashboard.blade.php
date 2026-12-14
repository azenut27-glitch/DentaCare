@extends('layouts.admin')

@section('content')
    @php
        $adminUser = auth()->user();
        $adminName = $adminUser->name ?? 'robert';
        $adminEmail = $adminUser->email ?? '';
        $adminInitial = strtoupper(mb_substr(trim($adminName), 0, 1));

        $activeServicesList = $activeServices ?? ($services ?? collect());
        $archivedServicesList = $archivedServices ?? collect();
        $activeDentistsList = $activeDentists ?? ($dentists ?? collect());
        $archivedDentistsList = $archivedDentists ?? collect();
        $clientsList = $clients ?? collect();

        $pendingAppointmentsList = ($activeAppointments ?? collect())->filter(function ($item) {
            $status = strtolower(trim((string) ($item->status ?? 'Pending')));
            return !in_array($status, ['cancelled', 'canceled', 'cancel requested', 'cancellation requested', 'cancel appointment'], true);
        });

        $cancellationRequestsList = ($activeAppointments ?? collect())->filter(function ($item) {
            $status = strtolower(trim((string) ($item->status ?? '')));
            return in_array($status, ['cancelled', 'canceled', 'cancel requested', 'cancellation requested', 'cancel appointment'], true);
        });

        $ongoingAppointmentsList = $ongoingAppointments ?? collect();
        $doneAppointmentsList = $doneAppointments ?? collect();
        $archivedAppointmentsList = $archivedAppointments ?? collect();

        // Safe collections for the 5 new separate modules
        $newModAllAppts = collect($activeAppointments ?? [])
            ->concat(collect($ongoingAppointmentsList))
            ->concat(collect($doneAppointmentsList))
            ->concat(collect($archivedAppointmentsList))
            ->unique(fn ($row) => $row->id ?? spl_object_id($row))
            ->values();

        // 1. Summary of the Day: patients who booked today or have an appointment today
        $newModTodayStr = \Carbon\Carbon::today()->toDateString();
        $newModTodayAppts = $newModAllAppts->filter(function ($row) use ($newModTodayStr) {
            $createdDay = !empty($row->created_at) ? \Carbon\Carbon::parse($row->created_at)->toDateString() : null;
            $apptDay = !empty($row->appointment_date) ? \Carbon\Carbon::parse($row->appointment_date)->toDateString() : null;
            return $createdDay === $newModTodayStr || $apptDay === $newModTodayStr;
        })->values();

        $newModTodayPatientCount = $newModTodayAppts->map(function ($row) {
            return $row->user_id
                ?? ($row->user->id ?? null)
                ?? ($row->user->email ?? null)
                ?? ($row->client_email ?? null)
                ?? ('appt-' . ($row->id ?? uniqid()));
        })->unique()->count();

        // 2. Patient Information: consolidated patient records
        $newModPatientMap = collect();
        foreach ($clientsList as $c) {
            $k = 'u-' . ($c->id ?? md5(($c->email ?? '') . ($c->name ?? '')));
            $newModPatientMap->put($k, [
                'id' => $c->id ?? null,
                'name' => $c->name ?? 'Client',
                'email' => $c->email ?? 'No email',
                'phone' => $c->phone ?? ($c->contact_number ?? ($c->mobile ?? 'N/A')),
                'total_appointments' => 0,
                'latest_service' => 'No appointment yet',
                'latest_date' => null,
                'latest_status' => 'Registered',
            ]);
        }

        foreach ($newModAllAppts as $a) {
            $u = $a->user ?? null;
            $uId = $a->user_id ?? ($u->id ?? null);
            $uEmail = $u->email ?? ($a->client_email ?? ($a->email ?? 'No email'));
            $uName = $u->name ?? ($a->client_name ?? ($a->name ?? 'Client'));
            $k = $uId ? 'u-' . $uId : 'e-' . strtolower(trim((string) $uEmail));

            $entry = $newModPatientMap->get($k, [
                'id' => $uId,
                'name' => $uName,
                'email' => $uEmail,
                'phone' => $u->phone ?? ($a->phone ?? ($a->contact_number ?? 'N/A')),
                'total_appointments' => 0,
                'latest_service' => 'Dental Service',
                'latest_date' => null,
                'latest_status' => $a->status ?? 'Pending',
            ]);

            $entry['total_appointments'] = ($entry['total_appointments'] ?? 0) + 1;
            $aDate = !empty($a->appointment_date) ? \Carbon\Carbon::parse($a->appointment_date) : null;

            if (empty($entry['latest_date']) || ($aDate && $aDate->gte(\Carbon\Carbon::parse($entry['latest_date'])))) {
                $entry['latest_service'] = $a->service ?? ($entry['latest_service'] ?? 'Dental Service');
                $entry['latest_date'] = $aDate ? $aDate->toDateString() : null;
                $entry['latest_status'] = $a->status ?? 'Pending';
            }

            $newModPatientMap->put($k, $entry);
        }
        $newModPatients = $newModPatientMap->values();

        // 3. Follow-Up Sessions (from DB)
        $newModFollowUps = \Illuminate\Support\Facades\Schema::hasTable('follow_up_sessions')
            ? \App\Models\FollowUpSession::orderBy('next_session_date')->get()
            : collect();

        // 4. Patient Discounts (from DB)
        $newModDiscounts = \Illuminate\Support\Facades\Schema::hasTable('patient_discounts')
            ? \App\Models\PatientDiscount::latest()->get()
            : collect();

        // 5. Separate 1-2 Day Reminders (appointments 1 or 2 days from today)
        $newModReminderLogs = \Illuminate\Support\Facades\Schema::hasTable('appointment_reminder_logs')
            ? \Illuminate\Support\Facades\DB::table('appointment_reminder_logs')->get()->keyBy(fn ($r) => $r->appointment_id . '-' . $r->days_before)
            : collect();

        $newModUpcomingReminders = $newModAllAppts->filter(function ($row) use ($newModTodayStr) {
            $st = strtolower(trim((string) ($row->status ?? '')));
            if (in_array($st, ['cancelled', 'canceled', 'archived', 'done', 'completed'], true) || empty($row->appointment_date)) {
                return false;
            }
            $diff = \Carbon\Carbon::parse($newModTodayStr)->startOfDay()->diffInDays(
                \Carbon\Carbon::parse($row->appointment_date)->startOfDay(),
                false
            );
            return in_array($diff, [1, 2], true);
        })->values();

        $dentistSpecialtyChoices = [
            'General Dentist',
            'Orthodontist',
            'Endodontist',
            'Periodontist',
            'Pediatric Dentist',
            'Prosthodontist',
            'Cosmetic Dentist',
        ];

        $clientEmailsPath = storage_path('app/client_emails.json');
        $receivedClientEmails = file_exists($clientEmailsPath)
            ? (json_decode(file_get_contents($clientEmailsPath), true) ?: [])
            : [];
        $unreadClientEmailsCount = collect($receivedClientEmails)->where('is_read', false)->count();
    @endphp

    <style>
        .dc-admin-shell {
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            line-height: 1.7;
            color: #17382B;
            background: #F6F5EE;
            min-height: 100vh;
            padding: 24px 20px 56px;
            overflow-x: clip;
        }

        .dc-admin-container {
            max-width: 1240px;
            width: 100%;
            min-width: 0;
            margin: 0 auto;
        }

        .dc-admin-section {
            display: none;
        }

        .dc-admin-section.is-active {
            display: block !important;
        }

        .dc-admin-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .dc-admin-card {
            background: #FFFFFF;
            border: 1px solid #E4E7DE;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
            min-width: 0;
        }

        .dc-section-heading {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: #17382B;
            margin: 0 0 6px;
            overflow-wrap: anywhere;
        }

        .dc-section-sub {
            font-size: 14px;
            color: #68736C;
            margin: 0 0 18px;
        }

        .dc-field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #17382B;
            margin-bottom: 6px;
        }

        .dc-admin-input,
        .dc-admin-select,
        .dc-admin-textarea {
            width: 100%;
            max-width: 100%;
            padding: 11px 14px;
            border: 1px solid #DFDDD3;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: #17382B;
            background: #FFFFFF;
            box-sizing: border-box;
        }

        .dc-admin-textarea {
            resize: vertical;
            min-height: 92px;
        }

        .dc-newmod-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .dc-newmod-pill {
            background: #FFFFFF;
            color: #17382B;
            border: 1px solid #DFDDD3;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .dc-newmod-pill:hover,
        .dc-newmod-pill.is-active {
            background: #FFF8E5;
            border-color: #F7C447;
            color: #17382B;
        }

        .dc-spacious-item {
            padding: 16px;
            border: 1px solid #E7E9E1;
            background: #FCFAF4;
            border-radius: 12px;
            margin-bottom: 14px;
            min-width: 0;
        }

        .dc-spacious-item:last-child {
            margin-bottom: 0;
        }

        .dc-table-wrap,
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #E4E7DE;
            border-radius: 12px;
        }

        .dc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            text-align: left;
            min-width: 680px;
        }

        .dc-table th {
            padding: 14px 16px;
            font-size: 13px;
            font-weight: 700;
            color: #17382B;
            border-bottom: 1px solid #E4E7DE;
        }

        .dc-table td {
            padding: 16px;
            border-bottom: 1px solid #F1F3EE;
            vertical-align: top;
        }

        .dc-table tr:last-child td {
            border-bottom: none;
        }

        .admin-btn-disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }

        @media (max-width: 768px) {
            .dc-admin-shell {
                padding: 16px 12px 44px;
            }

            .dc-admin-card {
                padding: 18px 16px;
                border-radius: 14px;
                margin-bottom: 16px;
            }

            .dc-admin-grid-2 {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-bottom: 16px;
            }

            .dc-admin-shell [style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }

            .dc-admin-shell [style*="display: flex"] {
                flex-wrap: wrap !important;
            }
        }

        @media (max-width: 600px) {
            .dc-section-heading {
                font-size: 19px;
            }

            .dc-spacious-item {
                padding: 14px;
            }

            .dc-admin-shell button[type="submit"],
            .dc-admin-shell button[type="button"] {
                max-width: 100%;
            }
        }
    </style>

    <div class="dc-admin-shell">
        <div class="dc-admin-container">

            <!-- Admin Header -->
            <div class="dc-admin-card" style="display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 16px; min-width: 0; flex: 1 1 260px;">
                    @if(!empty($adminUser->avatar))
                        <img src="{{ asset('storage/' . $adminUser->avatar) }}"
                             alt="{{ $adminName }}"
                             style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #F7C447; flex-shrink: 0;">
                    @elseif(!empty($adminUser->profile_photo_path))
                        <img src="{{ asset('storage/' . $adminUser->profile_photo_path) }}"
                             alt="{{ $adminName }}"
                             style="width: 64px; height: 64px; border-radius: 50%; object-fit: cover; border: 2px solid #F7C447; flex-shrink: 0;">
                    @else
                        <div aria-hidden="true"
                             style="width: 64px; height: 64px; border-radius: 50%; background: #FFF3CC; color: #17382B; border: 2px solid #F7C447; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; flex-shrink: 0;">
                            {{ $adminInitial }}
                        </div>
                    @endif

                    <div style="min-width: 0;">
                        <h1 style="font-family: 'Playfair Display', serif; font-size: clamp(20px, 2.4vw, 26px); font-weight: 700; color: #17382B; margin: 0 0 4px; overflow-wrap: anywhere;">
                            Welcome, Admin: {{ $adminName }}
                        </h1>
                        <div style="font-size: 14px; color: #68736C; overflow-wrap: anywhere;">
                            <strong>{{ $adminName }}</strong>
                            @if($adminEmail)
                                &bull; <span>{{ $adminEmail }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('admin.emails.index') }}"
                       style="display: inline-flex; align-items: center; gap: 8px; background: #FFF8E5; color: #17382B; border: 1.5px solid #F7C447; padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 700; text-decoration: none;">
                        <span>Client Emails</span>
                        <span style="background: {{ $unreadClientEmailsCount > 0 ? '#DC4545' : '#244C3B' }}; color: #FFFFFF; font-size: 11px; font-weight: 800; padding: 2px 7px; border-radius: 999px;">
                            {{ $unreadClientEmailsCount }}
                        </span>
                    </a>

                    <div style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 7px 14px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                        Role: {{ strtoupper($adminUser->role ?? 'admin') }}
                    </div>
                </div>
            </div>

            <!-- Separate Quick Buttons for the 5 New Modules -->
            <div class="dc-newmod-bar" id="dcNewModBar" aria-label="Clinic Operations Modules">
                <button type="button" class="dc-newmod-pill" data-target="dc-sec-summary-day" onclick="activateAdminSection('dc-sec-summary-day', this)">Summary of the Day</button>
                <button type="button" class="dc-newmod-pill" data-target="dc-sec-patient-info" onclick="activateAdminSection('dc-sec-patient-info', this)">Patient Information ({{ $newModPatients->count() }})</button>
                <button type="button" class="dc-newmod-pill" data-target="dc-sec-followup-sessions" onclick="activateAdminSection('dc-sec-followup-sessions', this)">Follow-Up Sessions ({{ $newModFollowUps->count() }})</button>
                <button type="button" class="dc-newmod-pill" data-target="dc-sec-patient-discounts" onclick="activateAdminSection('dc-sec-patient-discounts', this)">Patient Discounts ({{ $newModDiscounts->count() }})</button>
                <button type="button" class="dc-newmod-pill" data-target="dc-sec-reminders-only" onclick="activateAdminSection('dc-sec-reminders-only', this)">1–2 Day Reminders ({{ $newModUpcomingReminders->count() }})</button>
            </div>

            @if(session('success'))
                <div style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 14px 18px; border-radius: 12px; margin-bottom: 24px; font-size: 14px;">
                    <ul style="margin: 0 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- OVERVIEW -->
            <section id="dc-sec-overview" class="dc-admin-section is-active">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Dashboard Overview</h2>
                    <p class="dc-section-sub">Use the top navigation bar, Appointments dropdown, or the clinic module pills above.</p>

                    <div class="dc-admin-grid-2" style="margin-bottom: 0;">
                        <div class="dc-spacious-item">
                            <strong>Add Dentist &amp; Service</strong>
                            <div style="font-size: 14px; color: #68736C; margin-top: 4px;">
                                Add services with prices and add dentists with credentials, specialized title, services, and multiple duty schedules.
                            </div>
                        </div>
                        <div class="dc-spacious-item">
                            <strong>Active Roster</strong>
                            <div style="font-size: 14px; color: #68736C; margin-top: 4px;">
                                View, edit, archive, or remove active services and dentists in one view.
                            </div>
                        </div>
                        <div class="dc-spacious-item">
                            <strong>Archives</strong>
                            <div style="font-size: 14px; color: #68736C; margin-top: 4px;">
                                Restore or permanently remove archived services and dentists.
                            </div>
                        </div>
                        <div class="dc-spacious-item">
                            <strong>Appointments Dropdown</strong>
                            <div style="font-size: 14px; color: #68736C; margin-top: 4px;">
                                Separate views for Pending, Cancellation Requests, Approved / On Going, Done, and Archived.
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ADD DENTIST & SERVICE -->
            <section id="dc-sec-add-both" class="dc-admin-section">
                <div class="dc-admin-grid-2">
                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 8px;">
                            <h2 class="dc-section-heading" style="margin: 0;">Add Services</h2>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button type="button"
                                        onclick="addServiceRow()"
                                        style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                    + Add Row
                                </button>
                                <button type="button"
                                        onclick="fillSampleClinicServices()"
                                        style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                    Fill Pricelist Rows
                                </button>
                            </div>
                        </div>
                        <p class="dc-section-sub">Add one or multiple dental services with their corresponding prices.</p>

                        <form method="POST" action="{{ route('admin.services.store') }}">
                            @csrf

                            <div id="multi-service-rows" style="display: flex; flex-direction: column; gap: 14px; max-height: 400px; overflow-y: auto; padding-right: 4px; margin-bottom: 18px;">
                                <div class="service-row" style="background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 12px; padding: 14px;">
                                    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 12px; margin-bottom: 10px;">
                                        <div>
                                            <label class="dc-field-label">Service Name</label>
                                            <input type="text" name="services[0][name]" required placeholder="e.g., Teeth Cleaning" class="dc-admin-input">
                                        </div>
                                        <div>
                                            <label class="dc-field-label">Price (₱)</label>
                                            <input type="number" step="0.01" min="0" name="services[0][price]" required placeholder="1500" class="dc-admin-input">
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                        <input type="text" name="services[0][description]" placeholder="Optional notes / specialization" class="dc-admin-input" style="flex: 1 1 200px;">
                                        <button type="button"
                                                onclick="removeServiceRow(this)"
                                                style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; flex-shrink: 0;">
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                    style="background: #F7C447; color: #17291F; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer;">
                                Save All Services
                            </button>
                        </form>
                    </div>

                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <h2 class="dc-section-heading">Add New Dentist / Doctor</h2>
                        <p class="dc-section-sub">Set credentials, specialized title, covered services, and multiple duty schedules.</p>

                        <form method="POST"
                              action="{{ route('admin.dentists.store') }}"
                              onsubmit="mergeCredentialsIntoName(this, 'new-dentist-name', 'new-dentist-credentials'); syncDutyTimeSlots(this, 'new-dentist-available-time', 'new-duty-slots-list');">
                            @csrf
                            <div style="margin-bottom: 14px;">
                                <label for="new-dentist-name" class="dc-field-label">Doctor / Dentist Name</label>
                                <input id="new-dentist-name"
                                       type="text"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       placeholder="e.g., Dr. Hazel O. Manalo"
                                       class="dc-admin-input">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label for="new-dentist-credentials" class="dc-field-label">Credentials / Degrees / Fellowships</label>
                                <input id="new-dentist-credentials"
                                       type="text"
                                       value="{{ old('credentials') }}"
                                       placeholder="e.g., DMD, MSc, FPPD, FIAPD"
                                       class="dc-admin-input">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label class="dc-field-label">Specialized Title</label>
                                <select id="new-dentist-specialty-picker"
                                        onchange="pickSpecialtyToInput(this, 'new-dentist-specialization')"
                                        class="dc-admin-select"
                                        style="margin-bottom: 10px;">
                                    <option value="">-- Pick Specialized Title (Endodontist, Periodontist, etc.) --</option>
                                    @foreach($dentistSpecialtyChoices as $specChoice)
                                        <option value="{{ $specChoice }}">{{ $specChoice }}</option>
                                    @endforeach
                                </select>

                                <input id="new-dentist-specialization"
                                       type="text"
                                       name="specialization"
                                       value="{{ old('specialization') }}"
                                       placeholder="Or type / edit specialized title (e.g., Orthodontist)"
                                       class="dc-admin-input">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label class="dc-field-label">Primary / Specialized Service (Optional)</label>
                                <select name="service_id" class="dc-admin-select">
                                    <option value="">-- Select Primary Service --</option>
                                    @foreach($activeServicesList as $srv)
                                        <option value="{{ $srv->id }}" @if((string) old('service_id') === (string) $srv->id) selected @endif>
                                            {{ $srv->name }} (₱{{ number_format((float) $srv->price, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label class="dc-field-label">Covered / Specialized Services (Shown on Client Dentist View)</label>
                                <div style="max-height: 140px; overflow-y: auto; border: 1px solid #E7E9E1; background: #FCFAF4; border-radius: 10px; padding: 10px 12px;">
                                    @forelse($activeServicesList as $srv)
                                        <label style="display: flex; align-items: center; gap: 10px; font-size: 14px; color: #17382B; padding: 4px 0; cursor: pointer;">
                                            <input type="checkbox"
                                                   name="service_ids[]"
                                                   value="{{ $srv->id }}"
                                                   @if(in_array($srv->id, old('service_ids', []))) checked @endif>
                                            <span>{{ $srv->name }}</span>
                                        </label>
                                    @empty
                                        <span style="font-size: 14px; color: #68736C;">No active services available yet.</span>
                                    @endforelse
                                </div>
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label for="new-dentist-available-days" class="dc-field-label">Available Days</label>
                                <input id="new-dentist-available-days"
                                       type="text"
                                       name="available_days"
                                       value="{{ old('available_days') }}"
                                       placeholder="e.g., Mon, Wed, Fri or Mon - Sat"
                                       class="dc-admin-input">
                            </div>

                            <div style="margin-bottom: 18px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px;">
                                    <label for="new-dentist-available-time" class="dc-field-label" style="margin: 0;">Duty Time Schedules (Multiple Allowed)</label>
                                    <button type="button"
                                            onclick="addDutyTimeSlot('new-dentist-available-time', 'new-duty-slots-list')"
                                            style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 5px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        + Add Time Slot
                                    </button>
                                </div>
                                <input id="new-dentist-available-time"
                                       type="text"
                                       name="available_time"
                                       value="{{ old('available_time') }}"
                                       placeholder="e.g., 9:00 AM - 12:00 PM | 2:00 PM - 5:00 PM"
                                       class="dc-admin-input"
                                       style="margin-bottom: 8px;">
                                <div id="new-duty-slots-list" style="display: flex; flex-direction: column; gap: 8px;"></div>
                                <small style="font-size: 12px; color: #68736C;">Separate multiple time slots with <code>|</code> or click <strong>+ Add Time Slot</strong>.</small>
                            </div>

                            <button type="submit"
                                    style="background: #244C3B; color: #FFFFFF; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer;">
                                Add Dentist / Doctor
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- ACTIVE ROSTER -->
            <section id="dc-sec-active-both" class="dc-admin-section">
                <div class="dc-admin-grid-2">
                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <h2 class="dc-section-heading">Active Dental Services ({{ $activeServicesList->count() }})</h2>
                        <p class="dc-section-sub">Edit service details, move to archive, or remove permanently.</p>

                        <div style="display: flex; flex-direction: column; gap: 14px;">
                            @forelse($activeServicesList as $service)
                                <div class="dc-spacious-item">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap;">
                                        <div style="min-width: 0; flex: 1 1 200px;">
                                            <strong style="color: #17382B; font-size: 15px; overflow-wrap: anywhere;">{{ $service->name }}</strong>
                                            @if(isset($service->price))
                                                <div style="font-size: 14px; color: #244C3B; font-weight: 600; margin-top: 2px;">
                                                    ₱{{ number_format((float) $service->price, 2) }}
                                                </div>
                                            @endif
                                            @if(!empty($service->description))
                                                <div style="font-size: 13px; color: #68736C; margin-top: 4px; overflow-wrap: anywhere;">
                                                    {{ $service->description }}
                                                </div>
                                            @endif
                                        </div>

                                        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                            <button type="button"
                                                    onclick="toggleEditBox('edit-service-{{ $service->id }}')"
                                                    style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Edit
                                            </button>

                                            <form method="POST"
                                                  action="{{ route('admin.services.archive', $service->id) }}"
                                                  onsubmit="return confirm('Archive / deactivate this service?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Archive
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.services.destroy', $service->id) }}"
                                                  onsubmit="return confirm('Permanently remove this service? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div id="edit-service-{{ $service->id }}"
                                         style="display: none; margin-top: 14px; padding: 14px; background: #FFFFFF; border: 1px solid #E4E7DE; border-radius: 10px;">
                                        <form method="POST" action="{{ route('admin.services.update', $service->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 12px; margin-bottom: 12px;">
                                                <div>
                                                    <label class="dc-field-label">Service Name</label>
                                                    <input type="text" name="name" value="{{ $service->name }}" required class="dc-admin-input">
                                                </div>
                                                <div>
                                                    <label class="dc-field-label">Price (₱)</label>
                                                    <input type="number" step="0.01" min="0" name="price" value="{{ $service->price }}" required class="dc-admin-input">
                                                </div>
                                            </div>
                                            <div style="margin-bottom: 12px;">
                                                <label class="dc-field-label">Description</label>
                                                <input type="text" name="description" value="{{ $service->description ?? '' }}" class="dc-admin-input">
                                            </div>
                                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                <button type="submit"
                                                        style="background: #244C3B; color: #FFFFFF; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Save Service
                                                </button>
                                                <button type="button"
                                                        onclick="toggleEditBox('edit-service-{{ $service->id }}')"
                                                        style="background: #FFFFFF; color: #17382B; border: 1px solid #D7DCD4; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size: 14px; color: #68736C; margin: 0;">No active services.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <h2 class="dc-section-heading">Active Dentists / Doctors ({{ $activeDentistsList->count() }})</h2>
                        <p class="dc-section-sub">Manage dentist profiles, credentials, specialized title, services, and duty schedules.</p>

                        <div style="display: flex; flex-direction: column; gap: 14px;">
                            @forelse($activeDentistsList as $dentist)
                                @php
                                    $assignedIds = method_exists($dentist, 'coveredServiceIds')
                                        ? $dentist->coveredServiceIds()
                                        : collect($dentist->allowed_service_ids ?? [])
                                            ->when(!empty($dentist->service_id), fn ($c) => $c->push((int) $dentist->service_id))
                                            ->map(fn ($id) => (int) $id)
                                            ->unique()
                                            ->values()
                                            ->all();

                                    $allowedNames = $activeServicesList
                                        ->whereIn('id', $assignedIds)
                                        ->pluck('name')
                                        ->all();
                                @endphp
                                <div class="dc-spacious-item">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap;">
                                        <div style="min-width: 0; flex: 1 1 200px;">
                                            <strong style="color: #17382B; font-size: 15px; overflow-wrap: anywhere;">{{ $dentist->name }}</strong>
                                            <div style="font-size: 13px; color: #244C3B; font-weight: 600; margin-top: 2px; overflow-wrap: anywhere;">
                                                Specialized Title: {{ $dentist->specialization ?? 'General Dentist' }}
                                            </div>
                                            <div style="font-size: 13px; color: #68736C; margin-top: 4px; overflow-wrap: anywhere;">
                                                Schedule: {{ $dentist->available_days ?: 'Not set' }} &bull; {{ $dentist->available_time ?: 'Not set' }}
                                            </div>
                                            @if(!empty($allowedNames))
                                                <div style="font-size: 13px; color: #244C3B; margin-top: 4px; overflow-wrap: anywhere;">
                                                    Services: {{ implode(', ', $allowedNames) }}
                                                </div>
                                            @endif
                                        </div>

                                        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                            <button type="button"
                                                    onclick="toggleEditBox('edit-dentist-{{ $dentist->id }}')"
                                                    style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Edit
                                            </button>

                                            <form method="POST"
                                                  action="{{ route('admin.dentists.archive', $dentist->id) }}"
                                                  onsubmit="return confirm('Archive / deactivate this dentist?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Archive
                                                </button>
                                            </form>

                                            <form method="POST"
                                                  action="{{ route('admin.dentists.destroy', $dentist->id) }}"
                                                  onsubmit="return confirm('Permanently remove this dentist / doctor? This cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div id="edit-dentist-{{ $dentist->id }}"
                                         style="display: none; margin-top: 14px; padding: 14px; background: #FFFFFF; border: 1px solid #E4E7DE; border-radius: 10px;">
                                        <form method="POST"
                                              action="{{ route('admin.dentists.update', $dentist->id) }}"
                                              onsubmit="mergeCredentialsIntoName(this, 'edit-dentist-name-{{ $dentist->id }}', 'edit-dentist-credentials-{{ $dentist->id }}'); syncDutyTimeSlots(this, 'edit-dentist-time-{{ $dentist->id }}', 'edit-duty-slots-{{ $dentist->id }}');">
                                            @csrf
                                            @method('PATCH')
                                            <div style="margin-bottom: 10px;">
                                                <label class="dc-field-label">Doctor / Dentist Name</label>
                                                <input id="edit-dentist-name-{{ $dentist->id }}"
                                                       type="text"
                                                       name="name"
                                                       value="{{ $dentist->name }}"
                                                       required
                                                       class="dc-admin-input">
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label class="dc-field-label">Add / Append Credentials / Degrees / Fellowships</label>
                                                <input id="edit-dentist-credentials-{{ $dentist->id }}"
                                                       type="text"
                                                       placeholder="e.g., DMD, MSc, FPPD, FIAPD"
                                                       class="dc-admin-input">
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label class="dc-field-label">Specialized Title</label>
                                                <select onchange="pickSpecialtyToInput(this, 'edit-spec-input-{{ $dentist->id }}')"
                                                        class="dc-admin-select"
                                                        style="margin-bottom: 8px;">
                                                    <option value="">-- Pick Specialized Title --</option>
                                                    @foreach($dentistSpecialtyChoices as $specChoice)
                                                        <option value="{{ $specChoice }}" @if(($dentist->specialization ?? '') === $specChoice) selected @endif>
                                                            {{ $specChoice }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <input id="edit-spec-input-{{ $dentist->id }}"
                                                       type="text"
                                                       name="specialization"
                                                       value="{{ $dentist->specialization }}"
                                                       class="dc-admin-input">
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label class="dc-field-label">Primary Service</label>
                                                <select name="service_id" class="dc-admin-select">
                                                    <option value="">-- Select Primary Service --</option>
                                                    @foreach($activeServicesList as $srv)
                                                        <option value="{{ $srv->id }}" @if((int) ($dentist->service_id ?? 0) === (int) $srv->id) selected @endif>
                                                            {{ $srv->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div style="margin-bottom: 10px;">
                                                <label class="dc-field-label">Covered / Specialized Services</label>
                                                <div style="max-height: 110px; overflow-y: auto; background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 8px; padding: 8px 10px;">
                                                    @foreach($activeServicesList as $srv)
                                                        <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; padding: 3px 0; cursor: pointer;">
                                                            <input type="checkbox"
                                                                   name="service_ids[]"
                                                                   value="{{ $srv->id }}"
                                                                   @if(in_array((int) $srv->id, $assignedIds, true)) checked @endif>
                                                            <span>{{ $srv->name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 10px;">
                                                <div>
                                                    <label class="dc-field-label">Available Days</label>
                                                    <input type="text"
                                                           name="available_days"
                                                           value="{{ $dentist->available_days ?? '' }}"
                                                           placeholder="e.g., Mon, Wed, Fri"
                                                           class="dc-admin-input">
                                                </div>
                                                <div>
                                                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                        <label class="dc-field-label" style="margin: 0;">Duty Time Schedules</label>
                                                        <button type="button"
                                                                onclick="addDutyTimeSlot('edit-dentist-time-{{ $dentist->id }}', 'edit-duty-slots-{{ $dentist->id }}')"
                                                                style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                                            + Time Slot
                                                        </button>
                                                    </div>
                                                    <input id="edit-dentist-time-{{ $dentist->id }}"
                                                           type="text"
                                                           name="available_time"
                                                           value="{{ $dentist->available_time ?? '' }}"
                                                           placeholder="e.g., 9:00 AM - 12:00 PM | 2:00 PM - 5:00 PM"
                                                           class="dc-admin-input">
                                                </div>
                                            </div>
                                            <div id="edit-duty-slots-{{ $dentist->id }}" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px;"></div>
                                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                                <button type="submit"
                                                        style="background: #244C3B; color: #FFFFFF; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Save Changes
                                                </button>
                                                <button type="button"
                                                        onclick="toggleEditBox('edit-dentist-{{ $dentist->id }}')"
                                                        style="background: #FFFFFF; color: #17382B; border: 1px solid #D7DCD4; padding: 8px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size: 14px; color: #68736C; margin: 0;">No active dentists.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <!-- ARCHIVES -->
            <section id="dc-sec-archives-both" class="dc-admin-section">
                <div class="dc-admin-grid-2">
                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <h2 class="dc-section-heading">Archived Services ({{ $archivedServicesList->count() }})</h2>
                        <p class="dc-section-sub">Restore archived services back to active or remove permanently.</p>

                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @forelse($archivedServicesList as $service)
                                <div class="dc-spacious-item" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                                    <div>
                                        <strong style="color: #17382B; font-size: 14px;">{{ $service->name }}</strong>
                                        @if(isset($service->price))
                                            <div style="font-size: 13px; color: #68736C;">₱{{ number_format((float) $service->price, 2) }}</div>
                                        @endif
                                    </div>

                                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                        <form method="POST"
                                              action="{{ route('admin.services.restore', $service->id) }}"
                                              onsubmit="return confirm('Restore this service to active?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Restore
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.services.destroy', $service->id) }}"
                                              onsubmit="return confirm('Permanently remove this service? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size: 14px; color: #68736C; margin: 0;">No archived services.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="dc-admin-card" style="margin-bottom: 0;">
                        <h2 class="dc-section-heading">Archived Dentists ({{ $archivedDentistsList->count() }})</h2>
                        <p class="dc-section-sub">Restore archived dentists back to active or remove permanently.</p>

                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @forelse($archivedDentistsList as $dentist)
                                <div class="dc-spacious-item" style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                                    <div>
                                        <strong style="color: #17382B; font-size: 14px;">{{ $dentist->name }}</strong>
                                        <div style="font-size: 13px; color: #68736C;">{{ $dentist->specialization ?? 'Dentist' }}</div>
                                    </div>

                                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                        <form method="POST"
                                              action="{{ route('admin.dentists.restore', $dentist->id) }}"
                                              onsubmit="return confirm('Restore this dentist to active?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Restore
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.dentists.destroy', $dentist->id) }}"
                                              onsubmit="return confirm('Permanently remove this dentist / doctor? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="background: #FEE2E2; color: #991B1B; border: 1px solid #FCA5A5; padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <p style="font-size: 14px; color: #68736C; margin: 0;">No archived dentists.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <!-- APPOINTMENTS: PENDING -->
            <section id="dc-sec-appt-pending" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Pending Appointments ({{ $pendingAppointmentsList->count() }})</h2>
                    <p class="dc-section-sub">Separate list for pending appointments awaiting approval.</p>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Client</th>
                                    <th>Service &amp; Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingAppointmentsList as $appointment)
                                    @php
                                        $rawStatus = trim((string) ($appointment->status ?? 'Pending'));
                                        $apptDate = $appointment->appointment_date
                                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                            : 'No date set';
                                        $apptTime = $appointment->appointment_time ?? '';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">{{ $appointment->user->email ?? '' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                            <span style="font-size: 13px; color: #17382B; font-weight: 600;">Date: {{ $apptDate }}</span>
                                            @if($apptTime !== '')
                                                <span style="font-size: 13px; color: #68736C;">&bull; {{ $apptTime }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="background: #FFF9E9; color: #92400E; border: 1px solid #F7C447; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                                                {{ $rawStatus !== '' ? $rawStatus : 'Pending' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                                                <form method="POST"
                                                      action="{{ route('admin.appointments.approve', $appointment->id) }}"
                                                      onsubmit="return confirm('Confirm: APPROVE this appointment on {{ $apptDate }}?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="background: #244C3B; color: #FFFFFF; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                        Approve Appointment
                                                    </button>
                                                </form>

                                                <form method="POST"
                                                      action="{{ route('admin.appointments.approve-cancel', $appointment->id) }}"
                                                      onsubmit="return confirm('Confirm: APPROVE THE CANCELLATION of this appointment?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                        Cancel Appointment
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 20px; text-align: center; color: #68736C;">No pending appointments.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- APPOINTMENTS: CANCELLATION REQUESTS -->
            <section id="dc-sec-appt-cancel-req" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Cancellation Requests ({{ $cancellationRequestsList->count() }})</h2>
                    <p class="dc-section-sub">Separate list for cancellation requests and cancelled appointments.</p>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FFF4F2;">
                                <tr>
                                    <th>Client</th>
                                    <th>Service &amp; Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cancellationRequestsList as $appointment)
                                    @php
                                        $rawStatus = trim((string) ($appointment->status ?? 'Cancel Requested'));
                                        $statusLower = strtolower($rawStatus);
                                        $isCancelled = in_array($statusLower, ['cancelled', 'canceled'], true);
                                        $apptDate = $appointment->appointment_date
                                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                            : 'No date set';
                                        $apptTime = $appointment->appointment_time ?? '';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">{{ $appointment->user->email ?? '' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                            <span style="font-size: 13px; color: #17382B; font-weight: 600;">Date: {{ $apptDate }}</span>
                                            @if($apptTime !== '')
                                                <span style="font-size: 13px; color: #68736C;">&bull; {{ $apptTime }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                                                {{ $rawStatus !== '' ? $rawStatus : 'Cancel Requested' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                                                <form method="POST"
                                                      action="{{ route('admin.appointments.approve-cancel', $appointment->id) }}"
                                                      @if(!$isCancelled)
                                                          onsubmit="return confirm('Confirm: APPROVE THE CANCELLATION of this appointment?');"
                                                      @endif>
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            @if($isCancelled) disabled @endif
                                                            class="{{ $isCancelled ? 'admin-btn-disabled' : '' }}"
                                                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                        Approve Cancellation
                                                    </button>
                                                </form>

                                                @if($isCancelled)
                                                    <form method="POST"
                                                          action="{{ route('admin.appointments.archive', $appointment->id) }}"
                                                          onsubmit="return confirm('Confirm: Move this Cancelled appointment to Archive?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                                style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                            Archive
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 20px; text-align: center; color: #68736C;">No cancellation requests.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- APPOINTMENTS: ON GOING -->
            <section id="dc-sec-appt-ongoing" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Approved &bull; On Going Appointments ({{ $ongoingAppointmentsList->count() }})</h2>
                    <p class="dc-section-sub">Separate list for approved appointments currently on going.</p>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #EAF1EC;">
                                <tr>
                                    <th>Client</th>
                                    <th>Service &amp; Appointment Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ongoingAppointmentsList as $appointment)
                                    @php
                                        $apptDate = $appointment->appointment_date
                                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                            : 'No date set';
                                        $apptTime = $appointment->appointment_time ?? '';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">{{ $appointment->user->email ?? '' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                            <span style="font-size: 13px; color: #17382B; font-weight: 700;">Appointment Date: {{ $apptDate }}</span>
                                            @if($apptTime !== '')
                                                <span style="font-size: 13px; color: #68736C;">&bull; {{ $apptTime }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                                                On Going
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                                                <form method="POST"
                                                      action="{{ route('admin.appointments.done', $appointment->id) }}"
                                                      onsubmit="return confirm('Confirm: Mark this appointment ({{ $apptDate }}) as DONE?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="background: #244C3B; color: #FFFFFF; border: none; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                        Mark as Done
                                                    </button>
                                                </form>

                                                <form method="POST"
                                                      action="{{ route('admin.appointments.approve-cancel', $appointment->id) }}"
                                                      onsubmit="return confirm('Confirm: CANCEL this approved appointment on {{ $apptDate }}?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                        Cancel Appointment
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 20px; text-align: center; color: #68736C;">No approved / on going appointments right now.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- APPOINTMENTS: DONE -->
            <section id="dc-sec-appt-done" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Done Appointments ({{ $doneAppointmentsList->count() }})</h2>
                    <p class="dc-section-sub">Separate list for completed appointments ready for archiving.</p>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Client</th>
                                    <th>Service &amp; Date</th>
                                    <th>Status</th>
                                    <th>Archive Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($doneAppointmentsList as $appointment)
                                    @php
                                        $apptDate = $appointment->appointment_date
                                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                            : 'No date set';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">{{ $appointment->user->email ?? '' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">Date: {{ $apptDate }}</span>
                                        </td>
                                        <td>
                                            <span style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                                                Done
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST"
                                                  action="{{ route('admin.appointments.archive', $appointment->id) }}"
                                                  onsubmit="return confirm('Confirm: Move this Done appointment to Archive?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Archive
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 20px; text-align: center; color: #68736C;">No done appointments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- APPOINTMENTS: ARCHIVED -->
            <section id="dc-sec-appt-archived" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Archived Appointments ({{ $archivedAppointmentsList->count() }})</h2>
                    <p class="dc-section-sub">Separate list for archived appointments that can be restored.</p>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Client</th>
                                    <th>Service &amp; Date</th>
                                    <th>Status</th>
                                    <th>Restore Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($archivedAppointmentsList as $appointment)
                                    @php
                                        $apptDate = $appointment->appointment_date
                                            ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                            : 'No date set';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">{{ $appointment->user->email ?? '' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                            <span style="font-size: 13px; color: #68736C;">Date: {{ $apptDate }}</span>
                                        </td>
                                        <td>
                                            <span style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 5px 12px; border-radius: 999px; font-size: 13px; font-weight: 700;">
                                                {{ $appointment->status ?? 'Archived' }}
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST"
                                                  action="{{ route('admin.appointments.unarchive', $appointment->id) }}"
                                                  onsubmit="return confirm('Confirm: Restore this appointment from Archive?');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                                                    Restore
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 20px; text-align: center; color: #68736C;">No archived appointments.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ADMIN PROFILE SETTINGS -->
            <section id="dc-sec-profile" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Admin Profile Settings</h2>
                    <p class="dc-section-sub">Update your admin display name, email address, or password.</p>

                    <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('admin.profile.update') ? route('admin.profile.update') : '#' }}">
                        @csrf
                        @method('PATCH')

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 14px;">
                            <div>
                                <label class="dc-field-label">Admin Name</label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name', $adminName) }}"
                                       required
                                       class="dc-admin-input">
                            </div>

                            <div>
                                <label class="dc-field-label">Email Address</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email', $adminEmail) }}"
                                       required
                                       class="dc-admin-input">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 18px;">
                            <div>
                                <label class="dc-field-label">New Password (Optional)</label>
                                <input type="password"
                                       name="password"
                                       placeholder="Leave blank to keep current password"
                                       class="dc-admin-input">
                            </div>

                            <div>
                                <label class="dc-field-label">Confirm New Password</label>
                                <input type="password"
                                       name="password_confirmation"
                                       placeholder="Repeat new password"
                                       class="dc-admin-input">
                            </div>
                        </div>

                        <button type="submit"
                                style="background: #244C3B; color: #FFFFFF; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer;">
                            Save Profile Settings
                        </button>
                    </form>
                </div>
            </section>

            <!-- NEW MODULE 1: SUMMARY OF THE DAY -->
            <section id="dc-sec-summary-day" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Summary of the Day ({{ \Carbon\Carbon::today()->format('M d, Y') }})</h2>
                    <p class="dc-section-sub">How many patients booked or have appointments scheduled today.</p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 18px;">
                        <div class="dc-spacious-item" style="margin-bottom: 0;">
                            <div style="font-size: 12px; color: #68736C; font-weight: 700;">PATIENTS BOOKED / SCHEDULED TODAY</div>
                            <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #17382B;">{{ $newModTodayPatientCount }}</div>
                            <div style="font-size: 12px; color: #244C3B;">{{ $newModTodayAppts->count() }} appointment(s) today</div>
                        </div>
                        <div class="dc-spacious-item" style="margin-bottom: 0;">
                            <div style="font-size: 12px; color: #68736C; font-weight: 700;">TOTAL PATIENTS ON RECORD</div>
                            <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: #17382B;">{{ $newModPatients->count() }}</div>
                            <div style="font-size: 12px; color: #68736C;">Clients &amp; booking patients</div>
                        </div>
                    </div>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Patient</th>
                                    <th>Service</th>
                                    <th>Date &amp; Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newModTodayAppts as $tAppt)
                                    <tr>
                                        <td>
                                            <strong>{{ $tAppt->user->name ?? ($tAppt->client_name ?? 'Client') }}</strong><br>
                                            <span style="font-size: 12px; color: #68736C;">{{ $tAppt->user->email ?? ($tAppt->client_email ?? '') }}</span>
                                        </td>
                                        <td>{{ $tAppt->service ?? 'Dental Service' }}</td>
                                        <td>{{ !empty($tAppt->appointment_date) ? \Carbon\Carbon::parse($tAppt->appointment_date)->format('M d, Y') : 'Today' }} {{ $tAppt->appointment_time ?? '' }}</td>
                                        <td>{{ $tAppt->status ?? 'Pending' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 18px; text-align: center; color: #68736C;">No patient bookings or schedules for today yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- NEW MODULE 2: PATIENT INFORMATION -->
            <section id="dc-sec-patient-info" class="dc-admin-section">
                <div class="dc-admin-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px;">
                        <div>
                            <h2 class="dc-section-heading" style="margin: 0;">Patient Information ({{ $newModPatients->count() }})</h2>
                            <p class="dc-section-sub" style="margin: 4px 0 0;">Information of each patient, total appointments, and latest service.</p>
                        </div>
                        <input type="text" id="newModPatientSearch" onkeyup="filterNewModPatients()" placeholder="Search patient..." style="max-width: 260px;" class="dc-admin-input">
                    </div>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Patient</th>
                                    <th>Email &amp; Contact</th>
                                    <th>Appointments</th>
                                    <th>Latest Service</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newModPatients as $ptItem)
                                    <tr class="newmod-pt-row" data-search="{{ strtolower($ptItem['name'] . ' ' . $ptItem['email'] . ' ' . $ptItem['phone']) }}">
                                        <td><strong>{{ $ptItem['name'] }}</strong></td>
                                        <td>
                                            <div>{{ $ptItem['email'] }}</div>
                                            <div style="font-size: 12px; color: #68736C;">{{ $ptItem['phone'] }}</div>
                                        </td>
                                        <td>{{ $ptItem['total_appointments'] }}</td>
                                        <td>
                                            <strong>{{ $ptItem['latest_service'] }}</strong><br>
                                            <span style="font-size: 12px; color: #68736C;">{{ $ptItem['latest_date'] ? \Carbon\Carbon::parse($ptItem['latest_date'])->format('M d, Y') : 'N/A' }} &bull; {{ $ptItem['latest_status'] }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 18px; text-align: center; color: #68736C;">No patient records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- NEW MODULE 3: FOLLOW-UP SESSIONS -->
            <section id="dc-sec-followup-sessions" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Follow-Up Sessions ({{ $newModFollowUps->count() }})</h2>
                    <p class="dc-section-sub">Schedule and track next sessions (e.g., next braces adjustment, follow-up visit).</p>

                    <form method="POST" action="{{ route('admin.followups.store') }}" style="margin-bottom: 20px;">
                        @csrf
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin-bottom: 12px;">
                            <div>
                                <label class="dc-field-label">Patient Name</label>
                                <input type="text" name="patient_name" list="newModPatientDatalist" required placeholder="Patient name" class="dc-admin-input">
                                <datalist id="newModPatientDatalist">
                                    @foreach($newModPatients as $ptItem)
                                        <option value="{{ $ptItem['name'] }}">{{ $ptItem['email'] }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label class="dc-field-label">Patient Email</label>
                                <input type="email" name="patient_email" placeholder="patient@example.com" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Service</label>
                                <input type="text" name="service_name" required placeholder="e.g., Braces" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Next Session Type</label>
                                <input type="text" name="follow_up_type" required value="Next Braces Adjustment" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Next Session Date</label>
                                <input type="date" name="next_session_date" required value="{{ \Carbon\Carbon::today()->addWeeks(4)->toDateString() }}" class="dc-admin-input">
                            </div>
                        </div>
                        <div style="margin-bottom: 12px;">
                            <label class="dc-field-label">Notes</label>
                            <input type="text" name="notes" placeholder="e.g., Adjustment / check-up notes" class="dc-admin-input">
                        </div>
                        <button type="submit" style="background: #244C3B; color: #FFFFFF; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                            Save Follow-Up
                        </button>
                    </form>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Patient</th>
                                    <th>Service &amp; Session Type</th>
                                    <th>Next Session Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newModFollowUps as $fuItem)
                                    <tr>
                                        <td>
                                            <strong>{{ $fuItem->patient_name }}</strong><br>
                                            <span style="font-size: 12px; color: #68736C;">{{ $fuItem->patient_email }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $fuItem->service_name }}</strong> &mdash; {{ $fuItem->follow_up_type }}
                                            @if($fuItem->notes)
                                                <div style="font-size: 12px; color: #68736C;">{{ $fuItem->notes }}</div>
                                            @endif
                                        </td>
                                        <td><strong>{{ \Carbon\Carbon::parse($fuItem->next_session_date)->format('M d, Y') }}</strong></td>
                                        <td>{{ $fuItem->status }}</td>
                                        <td>
                                            @if($fuItem->status !== 'Completed')
                                                <form method="POST" action="{{ route('admin.followups.done', $fuItem->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                        Mark Done
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size: 12px; color: #68736C;">Completed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 18px; text-align: center; color: #68736C;">No follow-up sessions yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- NEW MODULE 4: PATIENT DISCOUNTS -->
            <section id="dc-sec-patient-discounts" class="dc-admin-section">
                <div class="dc-admin-card">
                    <h2 class="dc-section-heading">Patient Discounts ({{ $newModDiscounts->count() }})</h2>
                    <p class="dc-section-sub">Compute and save percentage (%) or fixed (₱) discounts for a patient.</p>

                    <form method="POST" action="{{ route('admin.discounts.store') }}" style="margin-bottom: 20px;">
                        @csrf
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; margin-bottom: 12px;">
                            <div>
                                <label class="dc-field-label">Patient Name</label>
                                <input type="text" name="patient_name" list="newModPatientDatalist" required placeholder="Patient name" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Base Amount (₱)</label>
                                <input type="number" id="newModDiscBase" name="base_amount" step="0.01" min="0" value="1500" required oninput="calcNewModDiscount()" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Discount Type</label>
                                <select id="newModDiscType" name="discount_type" onchange="calcNewModDiscount()" class="dc-admin-select">
                                    <option value="percent">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount (₱)</option>
                                </select>
                            </div>
                            <div>
                                <label class="dc-field-label">Discount Value</label>
                                <input type="number" id="newModDiscVal" name="discount_value" step="0.01" min="0" value="20" required oninput="calcNewModDiscount()" class="dc-admin-input">
                            </div>
                            <div>
                                <label class="dc-field-label">Reason</label>
                                <input type="text" name="reason" placeholder="Senior / PWD / Promo" class="dc-admin-input">
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 10px; padding: 12px 14px;">
                            <span id="newModDiscPreview" style="font-weight: 700; color: #17382B;">Discount: ₱300.00 • Final Amount: ₱1,200.00</span>
                            <button type="submit" style="background: #F7C447; color: #17291F; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                                Save Discount
                            </button>
                        </div>
                    </form>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Patient</th>
                                    <th>Base Amount</th>
                                    <th>Discount</th>
                                    <th>Final Amount</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newModDiscounts as $discItem)
                                    <tr>
                                        <td><strong>{{ $discItem->patient_name }}</strong></td>
                                        <td>₱{{ number_format((float) $discItem->base_amount, 2) }}</td>
                                        <td>{{ $discItem->discount_type === 'percent' ? rtrim(rtrim((string) $discItem->discount_value, '0'), '.') . '% ' : '' }}(-₱{{ number_format((float) $discItem->discount_amount, 2) }})</td>
                                        <td><strong>₱{{ number_format((float) $discItem->final_amount, 2) }}</strong></td>
                                        <td>{{ $discItem->reason ?? 'Clinic Discount' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 18px; text-align: center; color: #68736C;">No saved discounts yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- NEW MODULE 5: SEPARATE 1-2 DAY REMINDERS SECTION -->
            <section id="dc-sec-reminders-only" class="dc-admin-section">
                <div class="dc-admin-card">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 14px;">
                        <div>
                            <h2 class="dc-section-heading" style="margin: 0;">1–2 Day Reminders ({{ $newModUpcomingReminders->count() }})</h2>
                            <p class="dc-section-sub" style="margin: 4px 0 0;">Separate view for booked appointments 2 days or 1 day before their date.</p>
                        </div>
                        <form method="POST" action="{{ route('admin.reminders.run') }}">
                            @csrf
                            <button type="submit" style="background: #F7C447; color: #17291F; border: none; padding: 10px 16px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                                Run 1–2 Day Reminders Now
                            </button>
                        </form>
                    </div>

                    <div class="dc-table-wrap">
                        <table class="dc-table">
                            <thead style="background: #FCFAF4;">
                                <tr>
                                    <th>Patient</th>
                                    <th>Service</th>
                                    <th>Appointment Date</th>
                                    <th>Window</th>
                                    <th>Reminder Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($newModUpcomingReminders as $remItem)
                                    @php
                                        $remDt = \Carbon\Carbon::parse($remItem->appointment_date);
                                        $remDays = \Carbon\Carbon::today()->startOfDay()->diffInDays($remDt->startOfDay(), false);
                                        $remKey = ($remItem->id ?? 0) . '-' . $remDays;
                                        $remSent = isset($newModReminderLogs[$remKey]);
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $remItem->user->name ?? ($remItem->client_name ?? 'Client') }}</strong><br>
                                            <span style="font-size: 12px; color: #68736C;">{{ $remItem->user->email ?? ($remItem->client_email ?? '') }}</span>
                                        </td>
                                        <td>{{ $remItem->service ?? 'Dental Service' }}</td>
                                        <td>{{ $remDt->format('M d, Y') }} {{ $remItem->appointment_time ?? '' }}</td>
                                        <td><strong>{{ $remDays }} {{ $remDays === 1 ? 'Day' : 'Days' }} Before</strong></td>
                                        <td>
                                            @if($remSent)
                                                <span style="color: #244C3B; font-weight: 700;">Sent / Logged</span>
                                            @else
                                                <span style="color: #92400E; font-weight: 700;">Due (Not yet sent)</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="padding: 18px; text-align: center; color: #68736C;">No appointments 1 or 2 days before today.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- RECEIVED CLIENT EMAILS -->
            <div class="dc-admin-card">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px;">
                    <div>
                        <h2 class="dc-section-heading" style="margin: 0;">Received Client Emails ({{ $unreadClientEmailsCount }} unread)</h2>
                        <p class="dc-section-sub" style="margin: 4px 0 0;">Replies and messages sent by clients from their notification bell.</p>
                    </div>
                    <a href="{{ route('admin.emails.index') }}"
                       style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none;">
                        Open Full Inbox
                    </a>
                </div>

                @forelse(array_slice($receivedClientEmails, 0, 5) as $msg)
                    <div class="dc-spacious-item" style="background: {{ empty($msg['is_read']) ? '#FFFDF7' : '#FCFAF4' }}; border-color: {{ empty($msg['is_read']) ? '#F7C447' : '#E7E9E1' }};">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <strong style="font-size: 15px; color: #17382B; overflow-wrap: anywhere;">{{ $msg['subject'] ?? 'No Subject' }}</strong>
                            <span style="font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 999px; background: {{ empty($msg['is_read']) ? '#FFF3CC' : '#EAF1EC' }}; color: #17382B;">
                                {{ empty($msg['is_read']) ? 'Unread' : 'Read' }}
                            </span>
                        </div>
                        <div style="font-size: 13px; color: #68736C; margin-top: 4px; overflow-wrap: anywhere;">
                            From: <strong>{{ $msg['client_name'] ?? 'Client' }}</strong> ({{ $msg['client_email'] ?? '' }}) &bull; {{ $msg['sent_at'] ?? '' }}
                        </div>
                        <div style="font-size: 14px; color: #17382B; margin-top: 8px; white-space: pre-line; overflow-wrap: anywhere;">{{ $msg['message'] ?? '' }}</div>
                        @if(!empty($msg['id']))
                            <div style="display: flex; gap: 8px; margin-top: 12px; flex-wrap: wrap;">
                                @if(empty($msg['is_read']))
                                    <form method="POST" action="{{ route('admin.emails.read', $msg['id']) }}" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="background: #244C3B; color: #FFFFFF; border: none; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                            Mark as Read
                                        </button>
                                    </form>
                                @endif
                                <form method="POST"
                                      action="{{ route('admin.emails.destroy', $msg['id']) }}"
                                      onsubmit="return confirm('Delete this client email?');"
                                      style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <p style="margin: 0; color: #68736C; font-size: 14px;">No client emails received yet.</p>
                @endforelse
            </div>

            <!-- SEND EMAIL TO CLIENT -->
            <div class="dc-admin-card">
                <h2 class="dc-section-heading">Send Email Notification to Client</h2>
                <p class="dc-section-sub">Send direct updates or reminders to a client's email address.</p>

                <form method="POST" action="{{ route('admin.emails.send') }}">
                    @csrf
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="dc-field-label">Client Email</label>
                            <input type="email" name="email" list="client-email-options" required placeholder="client@example.com" class="dc-admin-input">
                            <datalist id="client-email-options">
                                @foreach($clientsList as $client)
                                    @if(!empty($client->email))
                                        <option value="{{ $client->email }}">{{ $client->name }}</option>
                                    @endif
                                @endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="dc-field-label">Subject</label>
                            <input type="text" name="subject" required placeholder="Appointment Update" class="dc-admin-input">
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="dc-field-label">Message</label>
                        <textarea name="body" rows="3" required placeholder="Write your message here..." class="dc-admin-textarea"></textarea>
                    </div>
                    <button type="submit"
                            style="background: #F7C447; color: #17291F; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer;">
                        Send Email
                    </button>
                </form>
            </div>

        </div>
    </div>

    <script>
        const adminTabSectionMap = {
            'overview': 'dc-sec-overview',
            'add': 'dc-sec-add-both',
            'add-both': 'dc-sec-add-both',
            'services': 'dc-sec-active-both',
            'dentists': 'dc-sec-active-both',
            'active': 'dc-sec-active-both',
            'active-both': 'dc-sec-active-both',
            'archives': 'dc-sec-archives-both',
            'archives-both': 'dc-sec-archives-both',
            'appointments': 'dc-sec-appt-pending',
            'pending': 'dc-sec-appt-pending',
            'appt-pending': 'dc-sec-appt-pending',
            'cancel-requests': 'dc-sec-appt-cancel-req',
            'appt-cancel-req': 'dc-sec-appt-cancel-req',
            'ongoing': 'dc-sec-appt-ongoing',
            'appt-ongoing': 'dc-sec-appt-ongoing',
            'done': 'dc-sec-appt-done',
            'appt-done': 'dc-sec-appt-done',
            'archived': 'dc-sec-appt-archived',
            'appt-archived': 'dc-sec-appt-archived',
            'profile': 'dc-sec-profile',
            'summary': 'dc-sec-summary-day',
            'summary-day': 'dc-sec-summary-day',
            'patients': 'dc-sec-patient-info',
            'patient-info': 'dc-sec-patient-info',
            'followup': 'dc-sec-followup-sessions',
            'followup-sessions': 'dc-sec-followup-sessions',
            'discounts': 'dc-sec-patient-discounts',
            'patient-discounts': 'dc-sec-patient-discounts',
            'reminders': 'dc-sec-reminders-only',
            'reminders-only': 'dc-sec-reminders-only'
        };

        function activateAdminSection(sectionId, clickedPill = null, shouldScroll = false) {
            const sections = document.querySelectorAll('.dc-admin-section');
            if (!sections.length) return;

            const targetSection = document.getElementById(sectionId) || document.getElementById('dc-sec-overview');
            sections.forEach((sec) => {
                const isMatch = sec === targetSection;
                sec.classList.toggle('is-active', isMatch);
                sec.style.display = isMatch ? 'block' : 'none';
            });

            document.querySelectorAll('.dc-newmod-pill').forEach((pill) => {
                const isMatch = clickedPill ? pill === clickedPill : (targetSection && pill.getAttribute('data-target') === targetSection.id);
                pill.classList.toggle('is-active', isMatch);
            });

            if (shouldScroll && targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function filterNewModPatients() {
            const q = (document.getElementById('newModPatientSearch')?.value || '').toLowerCase().trim();
            document.querySelectorAll('.newmod-pt-row').forEach((tr) => {
                const hay = tr.getAttribute('data-search') || '';
                tr.style.display = (!q || hay.includes(q)) ? '' : 'none';
            });
        }

        function calcNewModDiscount() {
            const base = Math.max(0, parseFloat(document.getElementById('newModDiscBase')?.value || '0') || 0);
            const type = document.getElementById('newModDiscType')?.value || 'percent';
            const val = Math.max(0, parseFloat(document.getElementById('newModDiscVal')?.value || '0') || 0);
            const disc = type === 'percent' ? base * (Math.min(100, val) / 100) : Math.min(base, val);
            const finalAmt = Math.max(0, base - disc);
            const preview = document.getElementById('newModDiscPreview');
            if (preview) {
                preview.textContent = `Discount: ₱${disc.toFixed(2)} • Final Amount: ₱${finalAmt.toFixed(2)}`;
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.dc-newmod-pill').forEach((pill) => {
                pill.addEventListener('click', function () {
                    const targetId = this.getAttribute('data-target');
                    activateAdminSection(targetId, this, true);
                });
            });

            const params = new URLSearchParams(window.location.search);
            const tabKey = (params.get('tab') || '').toLowerCase().trim();
            if (tabKey && adminTabSectionMap[tabKey]) {
                activateAdminSection(adminTabSectionMap[tabKey], null, false);
            } else {
                const activeSec = document.querySelector('.dc-admin-section.is-active') || document.getElementById('dc-sec-overview');
                if (activeSec && activeSec.id) {
                    activateAdminSection(activeSec.id, null, false);
                }
            }
            calcNewModDiscount();
        });

        let serviceRowIndex = 1;

        function createServiceRowElement(index, data = {}) {
            const nameVal = data.name ? String(data.name).replace(/"/g, '&quot;') : '';
            const priceVal = data.price !== undefined && data.price !== null ? String(data.price) : '';
            const descVal = data.description ? String(data.description).replace(/"/g, '&quot;') : '';

            const wrapper = document.createElement('div');
            wrapper.className = 'service-row';
            wrapper.style.cssText = 'background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 12px; padding: 14px;';

            wrapper.innerHTML = `
                <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 12px; margin-bottom: 10px;">
                    <div>
                        <label class="dc-field-label">Service Name</label>
                        <input type="text" name="services[${index}][name]" value="${nameVal}" required placeholder="e.g., Root Canal Therapy" class="dc-admin-input">
                    </div>
                    <div>
                        <label class="dc-field-label">Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="services[${index}][price]" value="${priceVal}" required placeholder="10000" class="dc-admin-input">
                    </div>
                </div>
                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <input type="text" name="services[${index}][description]" value="${descVal}" placeholder="Optional notes / specialization" class="dc-admin-input" style="flex: 1 1 200px;">
                    <button type="button"
                            onclick="removeServiceRow(this)"
                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; flex-shrink: 0;">
                        Remove
                    </button>
                </div>
            `;

            return wrapper;
        }

        function addServiceRow(data = {}) {
            const container = document.getElementById('multi-service-rows');
            if (!container) return;
            container.appendChild(createServiceRowElement(serviceRowIndex++, data));
        }

        function removeServiceRow(btn) {
            const container = document.getElementById('multi-service-rows');
            const row = btn ? btn.closest('.service-row') : null;
            if (!container || !row) return;

            if (container.querySelectorAll('.service-row').length <= 1) {
                row.querySelectorAll('input').forEach((inp) => { inp.value = ''; });
                return;
            }

            row.remove();
        }

        function fillSampleClinicServices() {
            const container = document.getElementById('multi-service-rows');
            if (!container) return;

            const presetServices = [
                { name: 'Dental Consultation', price: 800, description: 'Initial oral exam and consultation' },
                { name: 'Teeth Cleaning (Oral Prophylaxis)', price: 1500, description: 'Routine cleaning and plaque removal' },
                { name: 'Pediatric Dental Check-up', price: 800, description: 'Child-friendly exam and preventive guidance' },
                { name: 'Braces & Orthodontic Consultation', price: 1500, description: 'Alignment and bite assessment' },
                { name: 'Root Canal Therapy', price: 10000, description: 'Endodontic treatment for infected pulp' },
                { name: 'Deep Teeth Cleaning (Scaling & Root Planing)', price: 3000, description: 'Periodontal gum care and deep scaling' }
            ];

            container.innerHTML = '';
            serviceRowIndex = 0;
            presetServices.forEach((srv) => addServiceRow(srv));
        }

        function toggleEditBox(id) {
            const box = document.getElementById(id);
            if (!box) return;
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
        }

        function pickSpecialtyToInput(selectEl, targetInputId) {
            const inputEl = document.getElementById(targetInputId);
            if (!selectEl || !inputEl) return;

            if (selectEl.value !== '') {
                inputEl.value = selectEl.value;
            }
        }

        function mergeCredentialsIntoName(formEl, nameInputId, credInputId) {
            const nameEl = document.getElementById(nameInputId);
            const credEl = document.getElementById(credInputId);
            if (!nameEl || !credEl) return;

            const cleanName = nameEl.value.trim();
            const cleanCred = credEl.value.trim().replace(/^,+/, '').trim();
            if (!cleanCred) return;

            const lowerName = cleanName.toLowerCase();
            const lowerCred = cleanCred.toLowerCase();
            if (!lowerName.includes(lowerCred)) {
                nameEl.value = `${cleanName}, ${cleanCred}`;
            }
        }

        function addDutyTimeSlot(targetInputId, listContainerId) {
            const listEl = document.getElementById(listContainerId);
            if (!listEl) return;

            const row = document.createElement('div');
            row.style.cssText = 'display: flex; gap: 8px; align-items: center; flex-wrap: wrap;';
            row.innerHTML = `
                <input type="text" placeholder="e.g., 2:00 PM - 5:00 PM" class="dc-admin-input duty-slot-extra" style="flex: 1 1 180px;">
                <button type="button" onclick="this.parentElement.remove()" style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 8px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">Remove</button>
            `;
            listEl.appendChild(row);
        }

        function syncDutyTimeSlots(formEl, targetInputId, listContainerId) {
            const mainInput = document.getElementById(targetInputId);
            const listEl = document.getElementById(listContainerId);
            if (!mainInput || !listEl) return;

            const extras = Array.from(listEl.querySelectorAll('.duty-slot-extra'))
                .map((el) => el.value.trim())
                .filter(Boolean);

            const parts = mainInput.value
                .split('|')
                .map((s) => s.trim())
                .filter(Boolean)
                .concat(extras);

            mainInput.value = Array.from(new Set(parts)).join(' | ');
        }
    </script>
@endsection