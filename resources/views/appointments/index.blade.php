<x-app-layout>

    <!-- Google Fonts: Playfair Display and Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .appointments-page {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
        }

        .page-header {
            margin-bottom: 24px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .page-header p {
            font-family: 'Poppins', sans-serif;
            color: #68736c;
            font-size: 14px;
            line-height: 1.8;
        }

        /* Post-booking notification: appears only after an appointment has been booked */
        .post-booking-notif {
            background: #fffbeb;
            border: 1px solid #F7C447;
            border-left: 5px solid #d97706;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 20px;
            color: #244C3B;
            font-size: 13px;
            line-height: 1.7;
        }

        .post-booking-notif-title {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #92400e;
            margin-bottom: 4px;
        }

        /* Progress Bar inside the booking card */
        .booking-progress-box {
            background: #fbf8ef;
            border: 1px solid #eee7d5;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 22px;
        }

        .booking-progress-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #244C3B;
        }

        .booking-progress-track {
            width: 100%;
            height: 10px;
            background: #e9e2ce;
            border-radius: 999px;
            overflow: hidden;
        }

        .booking-progress-fill {
            height: 100%;
            width: 20%;
            background: linear-gradient(90deg, #244C3B 0%, #F7C447 100%);
            border-radius: 999px;
            transition: width 0.25s ease;
        }

        .card-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-top: 24px;
            margin-bottom: 30px;
        }

        .content-card {
            background: #ffffff;
            padding: 28px 26px;
            border-radius: 16px;
            border: 1px solid #eee7d5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.25s ease, border-color 0.25s ease;
            min-width: 0;
        }

        .content-card:hover {
            box-shadow: 0 8px 20px rgba(36, 76, 59, 0.10);
            border-color: #F7C447;
        }

        .content-card h2 {
            font-family: 'Playfair Display', serif;
            color: #F7C447;
            font-size: 23px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .form-group {
            min-width: 0;
            margin-bottom: 4px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .dc-input {
            display: block;
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid #e4dfd2;
            background-color: #fdfcf9;
            color: #374151;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .dc-input:focus {
            border-color: #F7C447;
            box-shadow: 0 0 0 3px rgba(247, 196, 71, 0.18);
        }

        .dc-input::placeholder {
            color: #9ca3af;
        }

        textarea.dc-input {
            resize: vertical;
            min-height: 100px;
        }

        .service-preview-banner {
            display: none;
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #fffdf7;
            border: 1px solid #eee4c9;
            font-size: 12px;
            color: #244C3B;
        }

        .service-preview-banner.is-visible {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .service-price-pill {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
            white-space: nowrap;
        }

        .dentist-schedule-banner {
            display: none;
            margin-top: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #fbf8ef;
            border: 1px solid #e4dfd2;
            font-size: 12px;
            color: #244C3B;
            line-height: 1.6;
        }

        .dentist-schedule-banner.is-visible {
            display: block;
        }

        .dc-slot-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }

        .dc-slot-chip {
            display: inline-block;
            background: #FFF9E9;
            color: #17382B;
            border: 1px solid #F7C447;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .dc-slot-chip:hover {
            background: #fef3c7;
            transform: translateY(-1px);
        }

        /* Visual dentist cards: highlight matching service, disable non-matching choices */
        .dentist-guide-box {
            margin-top: 10px;
        }

        .dentist-guide-hint {
            font-size: 11px;
            color: #68736c;
            margin-bottom: 8px;
        }

        .dentist-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 10px;
        }

        .dentist-option-card {
            border: 1px solid #e4dfd2;
            border-radius: 10px;
            padding: 10px 12px;
            background: #fdfcf9;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .dentist-option-card.is-matched {
            background: #f0fdf4;
            border-color: #244C3B;
            box-shadow: 0 3px 10px rgba(36, 76, 59, 0.08);
        }

        .dentist-option-card.is-disabled-choice {
            opacity: 0.35;
            background: #f3f4f6;
            border-style: dashed;
            cursor: not-allowed;
            pointer-events: none;
            user-select: none;
        }

        .dentist-option-card.is-selected {
            border-color: #F7C447;
            box-shadow: 0 0 0 2px rgba(247, 196, 71, 0.45);
        }

        .dentist-rec-pill {
            display: none;
            font-size: 10px;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
            padding: 2px 7px;
            border-radius: 999px;
            margin-bottom: 4px;
        }

        .dentist-option-card.is-matched .dentist-rec-pill {
            display: inline-block;
        }

        .dentist-card-name {
            font-size: 12px;
            font-weight: 600;
            color: #244C3B;
        }

        .dentist-card-field {
            font-size: 11px;
            color: #68736c;
            margin-top: 2px;
        }

        .dentist-card-schedule {
            font-size: 11px;
            color: #244C3B;
            font-weight: 500;
            margin-top: 6px;
            padding-top: 6px;
            border-top: 1px dashed #e4dfd2;
        }

        .dc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background-color: #244C3B;
            color: #ffffff;
            padding: 13px 24px;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            border: 2px solid #244C3B;
            cursor: pointer;
            margin-top: 20px;
            transition: background-color 0.2s ease,
                        border-color 0.2s ease,
                        transform 0.2s ease;
        }

        .dc-btn:hover {
            background-color: #193a2c;
            border-color: #193a2c;
            transform: translateY(-2px);
        }

        .dc-btn:focus-visible {
            outline: 3px solid rgba(247, 196, 71, 0.6);
            outline-offset: 3px;
        }

        .dc-btn svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .dc-cancel-btn {
            background: #fff4f2;
            color: #b83e3e;
            border: 1px solid #f4d8d3;
            padding: 7px 12px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.2s ease;
        }

        .dc-cancel-btn:hover {
            background: #fee2e2;
        }

        .dc-alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .dc-alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .dc-alert ul {
            padding-left: 20px;
            margin: 6px 0 0;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #eee7d5;
            border-radius: 12px;
        }

        .appointments-table {
            width: 100%;
            min-width: 860px;
            border-collapse: collapse;
            text-align: left;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
        }

        .appointments-table thead {
            background: #fbf8ef;
        }

        .appointments-table th {
            padding: 15px 14px;
            color: #244C3B;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #eee7d5;
            white-space: nowrap;
        }

        .appointments-table td {
            padding: 16px 14px;
            color: #5b625d;
            border-bottom: 1px solid #f1eee6;
            vertical-align: top;
            line-height: 1.8;
        }

        .appointments-table tbody tr:last-child td {
            border-bottom: none;
        }

        .appointments-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .appointments-table tbody tr:hover {
            background-color: #fffdf7;
        }

        .service-name {
            color: #244C3B !important;
            font-weight: 600;
        }

        .appointment-date {
            color: #374151;
            font-weight: 500;
            white-space: nowrap;
        }

        .appointment-time {
            display: block;
            color: #858b85;
            font-size: 12px;
            margin-top: 3px;
            white-space: nowrap;
        }

        .dc-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .dc-badge-pending {
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        .dc-badge-confirmed {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .dc-badge-other {
            color: #4b5563;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
        }

        .empty-state {
            text-align: center;
            padding: 38px 20px;
            background: #fdfcf9;
            border: 1px dashed #e4dfd2;
            border-radius: 12px;
        }

        .empty-state svg {
            width: 42px;
            height: 42px;
            color: #F7C447;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: #68736c;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .required-note {
            color: #858b85;
            font-size: 12px;
            margin-top: 14px;
        }

        .required-star {
            color: #b45309;
        }

        @media (max-width: 600px) {
            .page-header h1 {
                font-size: 27px;
            }

            .content-card {
                padding: 24px 20px;
            }

            .content-card h2 {
                font-size: 21px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .dc-btn {
                width: 100%;
            }
        }
    </style>

    @php
        $servicesCollection = $services ?? collect();
        $dentistsCollection = $dentists ?? collect();

        $serviceMetaMap = $servicesCollection->mapWithKeys(function ($srv) {
            return [
                $srv->name => [
                    'id' => (int) $srv->id,
                    'price' => isset($srv->price) ? '₱' . number_format((float) $srv->price, 2) : null,
                    'description' => $srv->description ?? '',
                ],
            ];
        })->all();

        $serviceIdToName = $servicesCollection->pluck('name', 'id')->all();

        $dentistCoveredServiceNamesMap = [];
        foreach ($dentistsCollection as $doc) {
            $ids = method_exists($doc, 'coveredServiceIds')
                ? $doc->coveredServiceIds()
                : (
                    method_exists($doc, 'services') && $doc->relationLoaded('services') && $doc->services->isNotEmpty()
                        ? $doc->services->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all()
                        : collect($doc->allowed_service_ids ?? [])
                            ->when(!empty($doc->service_id), fn ($c) => $c->push((int) $doc->service_id))
                            ->map(fn ($id) => (int) $id)
                            ->filter(fn ($id) => $id > 0)
                            ->unique()
                            ->values()
                            ->all()
                );

            $names = collect($ids)
                ->map(fn ($id) => $serviceIdToName[$id] ?? null)
                ->filter()
                ->unique()
                ->values()
                ->all();

            if (empty($names) && method_exists($doc, 'services') && $doc->relationLoaded('services')) {
                $names = $doc->services->pluck('name')->filter()->unique()->values()->all();
            }

            $dentistCoveredServiceNamesMap[$doc->name] = $names;
        }

        $dentistLookupMap = !empty($serviceDentistMap ?? []) ? $serviceDentistMap : [];
    @endphp

    <div class="appointments-page">

        <!-- Page Header -->
        <div class="page-header">
            <h1>My Appointments</h1>
            <p>
                Book a dental visit and view your appointment details
                in one convenient place.
            </p>
        </div>

        <!-- Post-Booking Pending Notification: shown only after booking an appointment -->
        @if (session('success'))
            <div class="post-booking-notif" role="status" aria-live="polite">
                <span class="post-booking-notif-title">Booking Status Update</span>
                <div>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="dc-alert dc-alert-error" role="alert">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-grid">

            <!-- Booking Form -->
            <section class="content-card">
                <h2>Book an Appointment</h2>

                <!-- Progress Bar ng Booking Form -->
                <div class="booking-progress-box" aria-label="Booking progress">
                    <div class="booking-progress-header">
                        <span id="bookingStepLabel">Step 1 of 5: Select a Dental Service</span>
                        <span id="bookingProgressPercent">20%</span>
                    </div>
                    <div class="booking-progress-track">
                        <div class="booking-progress-fill" id="bookingProgressFill"></div>
                    </div>
                </div>

                <form action="{{ route('appointments.store') }}"
                      method="POST"
                      id="clientAppointmentForm"
                      onsubmit="return confirm('Are you sure you want to submit this appointment?');">
                    @csrf

                    <div class="form-grid">

                        <!-- Dental Service (dynamic options mula sa `$services` na naka-set sa Admin) -->
                        <div class="form-group">
                            <label for="service" class="form-label">
                                Dental Service <span class="required-star">*</span>
                            </label>

                            <select
                                id="service"
                                name="service"
                                class="dc-input"
                                required
                            >
                                <option value="" disabled {{ old('service') ? '' : 'selected' }}>
                                    Select a service
                                </option>

                                @foreach ($servicesCollection as $service)
                                    <option value="{{ $service->name }}"
                                        {{ old('service') == $service->name ? 'selected' : '' }}>
                                        {{ $service->name }}
                                        @if (isset($service->price))
                                            (₱{{ number_format((float) $service->price, 2) }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            <div id="servicePreviewBanner" class="service-preview-banner">
                                <span id="servicePreviewDesc" style="color: #68736c;"></span>
                                <span id="servicePreviewPrice" class="service-price-pill"></span>
                            </div>
                        </div>

                        <!-- Dentist (dynamic options mula sa `$dentists` na naka-set sa Admin) -->
                        <div class="form-group">
                            <label for="dentist" class="form-label">
                                Dentist <span class="required-star">*</span>
                            </label>

                            <select
                                id="dentist"
                                name="dentist"
                                class="dc-input"
                                required
                            >
                                <option value="" disabled {{ old('dentist') ? '' : 'selected' }}>
                                    Select a dentist
                                </option>

                                @foreach ($dentistsCollection as $dentist)
                                    @php
                                        $daysLabel = $dentist->available_days ?? 'By appointment';
                                        $timeLabel = $dentist->available_time ?? 'By appointment';
                                        $allowedSvcNames = $dentistCoveredServiceNamesMap[$dentist->name] ?? [];
                                    @endphp
                                    <option value="{{ $dentist->name }}"
                                        data-specialization="{{ strtolower($dentist->specialization ?? '') }}"
                                        data-allowed-services="{{ strtolower(implode('||', $allowedSvcNames)) }}"
                                        data-days="{{ $daysLabel }}"
                                        data-time="{{ $timeLabel }}"
                                        {{ old('dentist') == $dentist->name ? 'selected' : '' }}>
                                        {{ $dentist->name }}
                                        @if (!empty($dentist->specialization))
                                            — {{ $dentist->specialization }}
                                        @endif
                                        ({{ $daysLabel }} | {{ $timeLabel }})
                                    </option>
                                @endforeach
                            </select>

                            <div id="dentistScheduleBanner" class="dentist-schedule-banner">
                                <div><strong>Available Days:</strong> <span id="dentistScheduleDays">—</span></div>
                                <div>
                                    <strong>Available Time Slots:</strong>
                                    <span id="dentistScheduleTime">—</span>
                                    <div id="dentistSlotChips" class="dc-slot-pills"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Visual Dentist Cards (dynamic options mula sa `$dentists` na naka-set sa Admin) -->
                        <div class="form-group full-width">
                            <div class="dentist-guide-box">
                                <div class="dentist-guide-hint">
                                    Select a service first. Only dentists assigned to that service field can be chosen, with their available days and time slots shown below.
                                </div>
                                <div class="dentist-cards-grid" id="dentistCardsGrid">
                                    @forelse ($dentistsCollection as $dentist)
                                        @php
                                            $daysLabel = $dentist->available_days ?? 'By appointment';
                                            $timeLabel = $dentist->available_time ?? 'By appointment';
                                            $allowedSvcNames = $dentistCoveredServiceNamesMap[$dentist->name] ?? [];
                                            $dutySlots = collect(preg_split('/\s*\|\s*|\r\n|\r|\n/', (string) ($dentist->available_time ?? '')))
                                                ->map(fn ($slot) => trim((string) $slot))
                                                ->filter(fn ($slot) => $slot !== '')
                                                ->values()
                                                ->all();
                                        @endphp
                                        <div class="dentist-option-card"
                                             data-dentist="{{ $dentist->name }}"
                                             data-specialization="{{ strtolower($dentist->specialization ?? '') }}"
                                             data-allowed-services="{{ strtolower(implode('||', $allowedSvcNames)) }}"
                                             data-days="{{ $daysLabel }}"
                                             data-time="{{ $timeLabel }}">
                                            <span class="dentist-rec-pill">Available for Service</span>
                                            <div class="dentist-card-name">{{ $dentist->name }}</div>
                                            <div class="dentist-card-field">{{ $dentist->specialization ?? 'General Dentist' }}</div>
                                            @if (!empty($allowedSvcNames))
                                                <div class="dentist-card-field">Services: {{ implode(', ', $allowedSvcNames) }}</div>
                                            @endif
                                            <div class="dentist-card-schedule">
                                                <div>Days: {{ $daysLabel }}</div>
                                                @if (!empty($dutySlots))
                                                    <div class="dc-slot-pills">
                                                        @foreach ($dutySlots as $slot)
                                                            <span class="dc-slot-chip">{{ $slot }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div>Time: {{ $timeLabel }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="dentist-card-field">No dentists available yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Appointment Date -->
                        <div class="form-group">
                            <label for="appointment_date" class="form-label">
                                Appointment Date <span class="required-star">*</span>
                            </label>

                            <input
                                type="date"
                                id="appointment_date"
                                name="appointment_date"
                                class="dc-input"
                                min="{{ now()->toDateString() }}"
                                value="{{ old('appointment_date') }}"
                                required
                            >
                        </div>

                        <!-- Appointment Time -->
                        <div class="form-group">
                            <label for="appointment_time" class="form-label">
                                Appointment Time <span class="required-star">*</span>
                            </label>

                            <input
                                type="time"
                                id="appointment_time"
                                name="appointment_time"
                                class="dc-input"
                                value="{{ old('appointment_time') }}"
                                required
                            >
                        </div>

                        <!-- Mode of Payment -->
                        <div class="form-group full-width">
                            <label for="payment_method" class="form-label">
                                Mode of Payment <span class="required-star">*</span>
                            </label>

                            <select
                                id="payment_method"
                                name="payment_method"
                                class="dc-input"
                                required
                            >
                                <option value="" disabled
                                    {{ old('payment_method') ? '' : 'selected' }}>
                                    Select mode of payment
                                </option>
                                <option value="Cash at Clinic"
                                    {{ old('payment_method') == 'Cash at Clinic' ? 'selected' : '' }}>
                                    Cash at Clinic
                                </option>
                                <option value="GCash"
                                    {{ old('payment_method') == 'GCash' ? 'selected' : '' }}>
                                    GCash
                                </option>
                                <option value="Maya"
                                    {{ old('payment_method') == 'Maya' ? 'selected' : '' }}>
                                    Maya
                                </option>
                                <option value="Bank Transfer / Card"
                                    {{ old('payment_method') == 'Bank Transfer / Card' ? 'selected' : '' }}>
                                    Bank Transfer / Card
                                </option>
                            </select>
                        </div>

                        <!-- Notes -->
                        <div class="form-group full-width">
                            <label for="notes" class="form-label">
                                Notes <span style="font-weight: 400; color: #858b85;">(Optional)</span>
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                class="dc-input"
                                rows="4"
                                maxlength="1000"
                                placeholder="Add any details you would like us to know..."
                            >{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <button type="submit" class="dc-btn">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                            <path d="M16 3v4M8 3v4M3 11h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                        Book Appointment
                    </button>

                    <p class="required-note">
                        Fields marked with <span class="required-star">*</span> are required.
                    </p>
                </form>
            </section>

            <!-- Booked Appointments -->
            <section class="content-card">
                <h2>My Booked Appointments</h2>

                @if (isset($appointments) && $appointments->isNotEmpty())

                    <div class="table-wrapper">
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th>Service</th>
                                    <th>Dentist</th>
                                    <th>Date &amp; Time</th>
                                    <th>Mode of Payment</th>
                                    <th>Status</th>
                                    <th>Notes</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($appointments as $appointment)
                                    @php
                                        $status = $appointment->status ?? 'Pending';
                                        $statusLower = strtolower(trim((string) $status));
                                        $canRequestCancel = !in_array($statusLower, [
                                            'cancelled',
                                            'canceled',
                                            'cancel requested',
                                            'cancellation requested',
                                            'done',
                                            'archived',
                                        ], true);
                                    @endphp
                                    <tr>
                                        <td class="service-name">
                                            {{ $appointment->service }}
                                        </td>

                                        <td>
                                            {{ $appointment->dentist }}
                                        </td>

                                        <td>
                                            <span class="appointment-date">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                                            </span>

                                            @if (!empty($appointment->appointment_time))
                                                <span class="appointment-time">
                                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $appointment->payment_method ?? '—' }}
                                        </td>

                                        <td>
                                            @if (strtolower($status) === 'confirmed' || strtolower($status) === 'approved')
                                                <span class="dc-badge dc-badge-confirmed">
                                                    {{ $status }}
                                                </span>
                                            @elseif (strtolower($status) === 'pending')
                                                <span class="dc-badge dc-badge-pending">
                                                    PENDING
                                                </span>
                                            @else
                                                <span class="dc-badge dc-badge-other">
                                                    {{ $status }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $appointment->notes ?: '—' }}
                                        </td>

                                        <td>
                                            @if ($canRequestCancel)
                                                <form method="POST"
                                                      action="{{ route('appointments.request-cancel', $appointment->id) }}"
                                                      onsubmit="return confirm('Are you sure you want to request cancellation for this appointment?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dc-cancel-btn">
                                                        Request Cancellation
                                                    </button>
                                                </form>
                                            @else
                                                <span style="color: #858b85; font-size: 12px;">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else

                    <div class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.5"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"></rect>
                            <path d="M16 3v4M8 3v4M3 11h18"></path>
                            <path d="M8 15h3M8 18h6"></path>
                        </svg>

                        <h3>No Appointments Yet</h3>

                        <p>
                            You haven't booked an appointment yet.
                            Use the form above to schedule your dental visit.
                        </p>
                    </div>

                @endif
            </section>

        </div>
    </div>

    <script>
        (function () {
            const serviceMetaMap = @json($serviceMetaMap);
            const serviceDentistMap = @json($dentistLookupMap);

            const serviceSelect = document.getElementById('service');
            const dentistSelect = document.getElementById('dentist');
            const appointmentDate = document.getElementById('appointment_date');
            const appointmentTime = document.getElementById('appointment_time');
            const paymentMethod = document.getElementById('payment_method');
            const dentistCards = document.querySelectorAll('#dentistCardsGrid .dentist-option-card');

            const previewBanner = document.getElementById('servicePreviewBanner');
            const previewDesc = document.getElementById('servicePreviewDesc');
            const previewPrice = document.getElementById('servicePreviewPrice');

            const scheduleBanner = document.getElementById('dentistScheduleBanner');
            const scheduleDays = document.getElementById('dentistScheduleDays');
            const scheduleTime = document.getElementById('dentistScheduleTime');
            const scheduleSlotChips = document.getElementById('dentistSlotChips');

            const progressFill = document.getElementById('bookingProgressFill');
            const stepLabel = document.getElementById('bookingStepLabel');
            const percentLabel = document.getElementById('bookingProgressPercent');

            function parseTimeTo24h(slotText) {
                const match = String(slotText || '').trim().match(/^(\d{1,2}):(\d{2})\s*(AM|PM)?$/i);
                if (!match) return null;
                let hours = parseInt(match[1], 10);
                const mins = match[2];
                const meridiem = (match[3] || '').toUpperCase();

                if (meridiem === 'PM' && hours < 12) hours += 12;
                if (meridiem === 'AM' && hours === 12) hours = 0;
                if (hours < 0 || hours > 23) return null;

                return `${String(hours).padStart(2, '0')}:${mins}`;
            }

            function renderSlotChips(rawTime) {
                if (!scheduleSlotChips) return;
                scheduleSlotChips.innerHTML = '';

                const parts = String(rawTime || '')
                    .split(/\s*\|\s*|\r\n|\r|\n/)
                    .map(s => s.trim())
                    .filter(Boolean);

                parts.forEach(slot => {
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'dc-slot-chip';
                    chip.textContent = slot;
                    chip.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const parsed = parseTimeTo24h(slot);
                        if (parsed && appointmentTime) {
                            appointmentTime.value = parsed;
                            appointmentTime.dispatchEvent(new Event('change'));
                        }
                    });
                    scheduleSlotChips.appendChild(chip);
                });
            }

            function updateServicePreview(selectedService) {
                if (!selectedService || !serviceMetaMap[selectedService]) {
                    previewBanner.classList.remove('is-visible');
                    previewDesc.textContent = '';
                    previewPrice.textContent = '';
                    return;
                }

                const meta = serviceMetaMap[selectedService];
                previewDesc.textContent = meta.description || 'Selected dental treatment';
                previewPrice.textContent = meta.price ? `Rate: ${meta.price}` : '';
                previewBanner.classList.add('is-visible');
            }

            function updateDentistSchedulePreview() {
                const selectedOption = dentistSelect.options[dentistSelect.selectedIndex];
                if (!selectedOption || !selectedOption.value || selectedOption.disabled) {
                    scheduleBanner.classList.remove('is-visible');
                    scheduleDays.textContent = '—';
                    scheduleTime.textContent = '—';
                    if (scheduleSlotChips) scheduleSlotChips.innerHTML = '';
                    return;
                }

                const rawTime = selectedOption.getAttribute('data-time') || 'By appointment';
                scheduleDays.textContent = selectedOption.getAttribute('data-days') || 'By appointment';
                scheduleTime.textContent = rawTime;
                renderSlotChips(rawTime);
                scheduleBanner.classList.add('is-visible');
            }

            function isDentistAllowedForService(selectedService, specAttr, docName, allowedServicesAttr) {
                if (!selectedService) return false;

                if (serviceDentistMap && Array.isArray(serviceDentistMap[selectedService])) {
                    return serviceDentistMap[selectedService].some(item => item.name === docName);
                }

                const s = selectedService.trim().toLowerCase();
                const allowedList = (allowedServicesAttr || '')
                    .split('||')
                    .map(x => x.trim().toLowerCase())
                    .filter(Boolean);

                if (allowedList.length > 0) {
                    return allowedList.includes(s);
                }

                const sp = (specAttr || '').trim().toLowerCase();
                if (!sp) return true;
                if (sp.includes(s) || s.includes(sp)) return true;

                const words = s.split(/[\s\-/]+/).filter(w => w.length > 3);
                if (words.some(w => sp.includes(w))) return true;

                if ((s.includes('clean') || s.includes('check') || s.includes('fill')) && (sp.includes('general') || sp.includes('preventive') || sp.includes('restorative'))) {
                    return true;
                }
                if ((s.includes('extract') || s.includes('surg')) && (sp.includes('oral') || sp.includes('surg') || sp.includes('general'))) {
                    return true;
                }
                if ((s.includes('brace') || s.includes('align')) && sp.includes('ortho')) {
                    return true;
                }
                if ((s.includes('whiten') || s.includes('bleach') || s.includes('veneer')) && (sp.includes('cosmetic') || sp.includes('aesthetic') || sp.includes('general'))) {
                    return true;
                }

                return false;
            }

            function syncDentistChoices() {
                const selectedService = serviceSelect.value;
                updateServicePreview(selectedService);

                Array.from(dentistSelect.options).forEach(opt => {
                    if (!opt.value) return;
                    const allowed = isDentistAllowedForService(
                        selectedService,
                        opt.getAttribute('data-specialization'),
                        opt.value,
                        opt.getAttribute('data-allowed-services')
                    );
                    opt.disabled = !allowed;
                });

                const currentOption = dentistSelect.options[dentistSelect.selectedIndex];
                if (currentOption && currentOption.value && currentOption.disabled) {
                    dentistSelect.value = '';
                }

                const currentDentist = dentistSelect.value;

                dentistCards.forEach(card => {
                    const docName = card.getAttribute('data-dentist');
                    const allowed = isDentistAllowedForService(
                        selectedService,
                        card.getAttribute('data-specialization'),
                        docName,
                        card.getAttribute('data-allowed-services')
                    );

                    card.classList.remove('is-matched', 'is-disabled-choice', 'is-selected');
                    card.setAttribute('aria-disabled', allowed ? 'false' : 'true');

                    if (!selectedService) {
                        card.classList.add('is-disabled-choice');
                        return;
                    }

                    if (allowed) {
                        card.classList.add('is-matched');
                        if (currentDentist && docName === currentDentist) {
                            card.classList.add('is-selected');
                        }
                    } else {
                        card.classList.add('is-disabled-choice');
                    }
                });

                updateDentistSchedulePreview();
            }

            function syncProgressBar() {
                const checks = [
                    { done: Boolean(serviceSelect.value), label: 'Step 1 of 5: Select a Dental Service' },
                    { done: Boolean(dentistSelect.value), label: 'Step 2 of 5: Choose Dentist for Service' },
                    { done: Boolean(appointmentDate.value), label: 'Step 3 of 5: Pick Appointment Date' },
                    { done: Boolean(appointmentTime.value), label: 'Step 4 of 5: Pick Appointment Time' },
                    { done: Boolean(paymentMethod.value), label: 'Step 5 of 5: Select Mode of Payment' },
                ];

                const completedCount = checks.filter(c => c.done).length;
                const percent = completedCount === 0 ? 20 : completedCount * 20;
                const nextStep = checks.find(c => !c.done);

                progressFill.style.width = percent + '%';
                percentLabel.textContent = percent + '%';
                stepLabel.textContent = nextStep
                    ? nextStep.label
                    : 'Ready to Submit (PENDING)';
            }

            dentistCards.forEach(card => {
                card.addEventListener('click', function () {
                    const docName = card.getAttribute('data-dentist');
                    const allowed = isDentistAllowedForService(
                        serviceSelect.value,
                        card.getAttribute('data-specialization'),
                        docName,
                        card.getAttribute('data-allowed-services')
                    );
                    if (!allowed) return;

                    dentistSelect.value = docName;
                    syncDentistChoices();
                    syncProgressBar();
                });
            });

            serviceSelect.addEventListener('change', function () {
                syncDentistChoices();
                syncProgressBar();
            });
            dentistSelect.addEventListener('change', function () {
                syncDentistChoices();
                syncProgressBar();
            });
            appointmentDate.addEventListener('change', syncProgressBar);
            appointmentTime.addEventListener('change', syncProgressBar);
            paymentMethod.addEventListener('change', syncProgressBar);

            syncDentistChoices();
            syncProgressBar();
        })();
    </script>

</x-app-layout>