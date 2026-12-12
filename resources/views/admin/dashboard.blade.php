@extends('layouts.admin')

@section('content')
    @php
        $adminUser = auth()->user();
        $adminName = $adminUser->name ?? 'Admin';
        $adminEmail = $adminUser->email ?? '';
        $adminInitial = strtoupper(mb_substr(trim($adminName), 0, 1));

        $activeServicesList = $activeServices ?? ($services ?? collect());
        $archivedServicesList = $archivedServices ?? collect();
        $activeDentistsList = $activeDentists ?? ($dentists ?? collect());
        $archivedDentistsList = $archivedDentists ?? collect();
        $clientsList = $clients ?? collect();

        $dentistSpecialtyChoices = [
            'General Dentist',
            'Orthodontist',
            'Endodontist',
            'Periodontist',
            'Oral Surgeon',
            'Pediatric Dentist',
            'Prosthodontist',
            'Cosmetic Dentist',
        ];
    @endphp

    <style>
        .admin-btn-disabled {
            opacity: 0.45;
            cursor: not-allowed !important;
        }
    </style>

    <div style="max-width: 1160px; margin: 0 auto; padding: 24px 16px;">

        <!-- ADMIN PROFILE BANNER -->
        <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 16px;">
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

                <div>
                    <h1 style="font-size: 24px; font-weight: 700; color: #17382B; margin-bottom: 4px;">
                        Welcome, Admin: {{ $adminName }}
                    </h1>
                    <div style="font-size: 13px; color: #77847C;">
                        <strong>{{ $adminName }}</strong>
                        @if($adminEmail)
                            &bull; <span>{{ $adminEmail }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                Role: {{ strtoupper($adminUser->role ?? 'admin') }}
            </div>
        </div>

        @if(session('success'))
            <div style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 13px;">
                <ul style="margin-left: 18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- SECTION 1: ADD MULTIPLE SERVICES & ADD DENTIST / DOCTOR -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">

            <!-- Form para mag-add ng maraming services nang sabay-sabay na may iba't ibang presyo -->
            <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 12px;">
                    <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin: 0;">
                        Add Services (Multiple &amp; Different Prices)
                    </h2>
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                        <button type="button"
                                onclick="addServiceRow()"
                                style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                            + Add Row
                        </button>
                        <button type="button"
                                onclick="fillSampleClinicServices()"
                                style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                            Fill Pricelist Rows
                        </button>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.services.store') }}">
                    @csrf

                    <div id="multi-service-rows" style="display: flex; flex-direction: column; gap: 10px; max-height: 360px; overflow-y: auto; padding-right: 4px; margin-bottom: 14px;">
                        <div class="service-row" style="background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 12px; padding: 10px;">
                            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 8px; margin-bottom: 8px;">
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Service Name</label>
                                    <input type="text" name="services[0][name]" required placeholder="e.g., Teeth Cleaning"
                                           style="width: 100%; padding: 8px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                                </div>
                                <div>
                                    <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Price (₱)</label>
                                    <input type="number" step="0.01" min="0" name="services[0][price]" required placeholder="1500"
                                           style="width: 100%; padding: 8px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                                </div>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="text" name="services[0][description]" placeholder="Optional notes / specialization"
                                       style="flex: 1; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                                <button type="button"
                                        onclick="removeServiceRow(this)"
                                        style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 7px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            style="background: #F7C447; color: #17291F; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                        Save All Services
                    </button>
                </form>
            </div>

            <!-- Form para mag-add ng bagong dentist / doctor + pick specialty & services -->
            <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px;">
                <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 12px;">
                    Add New Dentist / Doctor
                </h2>
                <form method="POST" action="{{ route('admin.dentists.store') }}">
                    @csrf
                    <div style="margin-bottom: 12px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Doctor / Dentist Name</label>
                        <input type="text" name="name" required placeholder="e.g., Dr. Hazel O. Manalo, DMD, MSc, FPPD, FIAPD"
                               style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">
                            Pick Dentist Specialty
                        </label>
                        <select id="new-dentist-specialty-picker"
                                onchange="pickSpecialtyToInput(this, 'new-dentist-specialization')"
                                style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px; background: #FFFFFF; margin-bottom: 8px;">
                            <option value="">-- Pick Specialty (Endodontist, Periodontist, etc.) --</option>
                            @foreach($dentistSpecialtyChoices as $specChoice)
                                <option value="{{ $specChoice }}">{{ $specChoice }}</option>
                            @endforeach
                        </select>

                        <input id="new-dentist-specialization"
                               type="text"
                               name="specialization"
                               placeholder="Or type / edit specialty (e.g., Pediatric Dentist)"
                               style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">
                            Primary / Specialized Service (Optional)
                        </label>
                        <select name="service_id"
                                style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px; background: #FFFFFF;">
                            <option value="">-- Select Primary Service --</option>
                            @foreach($activeServicesList as $srv)
                                <option value="{{ $srv->id }}">{{ $srv->name }} (₱{{ number_format((float) $srv->price, 2) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                            Other Specialized Services (Also Recommended For)
                        </label>
                        <div style="max-height: 120px; overflow-y: auto; border: 1px solid #E7E9E1; background: #FCFAF4; border-radius: 10px; padding: 8px 10px;">
                            @forelse($activeServicesList as $srv)
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #17382B; padding: 3px 0; cursor: pointer;">
                                    <input type="checkbox" name="service_ids[]" value="{{ $srv->id }}">
                                    <span>{{ $srv->name }}</span>
                                </label>
                            @empty
                                <span style="font-size: 12px; color: #77847C;">No active services available yet.</span>
                            @endforelse
                        </div>
                    </div>

                    <button type="submit"
                            style="background: #244C3B; color: #FFFFFF; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                        Add Dentist / Doctor
                    </button>
                </form>
            </div>

        </div>

        <!-- ACTIVE & ARCHIVED SERVICES AND DENTISTS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">

            <!-- Active & Archived Services -->
            <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px;">
                <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 12px;">
                    Dental Services ({{ $activeServicesList->count() }} Active)
                </h2>

                <div style="max-height: 220px; overflow-y: auto; margin-bottom: 16px;">
                    @forelse($activeServicesList as $service)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 10px 12px; border-bottom: 1px solid #F1F3EE;">
                            <div>
                                <strong style="color: #17382B; font-size: 13px;">{{ $service->name }}</strong>
                                @if(isset($service->price))
                                    <div style="font-size: 12px; color: #77847C;">₱{{ number_format((float) $service->price, 2) }}</div>
                                @endif
                            </div>

                            <form method="POST"
                                  action="{{ route('admin.services.archive', $service->id) }}"
                                  onsubmit="return confirm('Archive / deactivate this service?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                    Archive
                                </button>
                            </form>
                        </div>
                    @empty
                        <p style="font-size: 13px; color: #77847C; margin: 0;">No active services.</p>
                    @endforelse
                </div>

                <h3 style="font-size: 14px; font-weight: 700; color: #17382B; margin-bottom: 8px;">
                    Archived Services ({{ $archivedServicesList->count() }})
                </h3>

                <div style="max-height: 170px; overflow-y: auto; background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 10px; padding: 8px;">
                    @forelse($archivedServicesList as $service)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 8px; border-bottom: 1px solid #EFECE3;">
                            <div>
                                <strong style="color: #17382B; font-size: 12px;">{{ $service->name }}</strong>
                                @if(isset($service->price))
                                    <span style="font-size: 11px; color: #77847C;">&bull; ₱{{ number_format((float) $service->price, 2) }}</span>
                                @endif
                            </div>

                            <form method="POST"
                                  action="{{ route('admin.services.restore', $service->id) }}"
                                  onsubmit="return confirm('Restore this service to active?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 5px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                    Restore
                                </button>
                            </form>
                        </div>
                    @empty
                        <p style="font-size: 12px; color: #77847C; margin: 0; padding: 6px;">No archived services.</p>
                    @endforelse
                </div>
            </div>

            <!-- Active & Archived Dentists -->
            <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px;">
                <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 12px;">
                    Dentists / Doctors ({{ $activeDentistsList->count() }} Active)
                </h2>

                <div style="max-height: 240px; overflow-y: auto; margin-bottom: 16px;">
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
                        <div style="padding: 10px 12px; border-bottom: 1px solid #F1F3EE;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                                <div>
                                    <strong style="color: #17382B; font-size: 13px;">{{ $dentist->name }}</strong>
                                    <div style="font-size: 12px; color: #77847C;">{{ $dentist->specialization ?? 'Dentist' }}</div>
                                    @if(!empty($allowedNames))
                                        <div style="font-size: 11px; color: #244C3B; margin-top: 2px;">
                                            Recommended for: {{ implode(', ', $allowedNames) }}
                                        </div>
                                    @endif
                                </div>

                                <div style="display: flex; gap: 6px; align-items: center; flex-shrink: 0;">
                                    <button type="button"
                                            onclick="toggleEditBox('edit-dentist-{{ $dentist->id }}')"
                                            style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                        Edit
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.dentists.archive', $dentist->id) }}"
                                          onsubmit="return confirm('Archive / deactivate this dentist?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                            Archive
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div id="edit-dentist-{{ $dentist->id }}"
                                 style="display: none; margin-top: 10px; padding: 10px; background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 10px;">
                                <form method="POST" action="{{ route('admin.dentists.update', $dentist->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div style="margin-bottom: 8px;">
                                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Doctor / Dentist Name</label>
                                        <input type="text" name="name" value="{{ $dentist->name }}" required
                                               style="width: 100%; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px;">
                                    </div>
                                    <div style="margin-bottom: 8px;">
                                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Pick Specialty</label>
                                        <select onchange="pickSpecialtyToInput(this, 'edit-spec-input-{{ $dentist->id }}')"
                                                style="width: 100%; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF; margin-bottom: 6px;">
                                            <option value="">-- Pick Specialty --</option>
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
                                               style="width: 100%; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px;">
                                    </div>
                                    <div style="margin-bottom: 8px;">
                                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Primary Service</label>
                                        <select name="service_id"
                                                style="width: 100%; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                                            <option value="">-- Select Primary Service --</option>
                                            @foreach($activeServicesList as $srv)
                                                <option value="{{ $srv->id }}" @if((int) ($dentist->service_id ?? 0) === (int) $srv->id) selected @endif>
                                                    {{ $srv->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div style="margin-bottom: 8px;">
                                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 4px;">Other Specialized Services (Also Recommended For)</label>
                                        <div style="max-height: 90px; overflow-y: auto; background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 8px; padding: 6px 8px;">
                                            @foreach($activeServicesList as $srv)
                                                <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; padding: 2px 0; cursor: pointer;">
                                                    <input type="checkbox"
                                                           name="service_ids[]"
                                                           value="{{ $srv->id }}"
                                                           @if(in_array((int) $srv->id, $assignedIds, true)) checked @endif>
                                                    <span>{{ $srv->name }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="submit"
                                                style="background: #244C3B; color: #FFFFFF; border: none; padding: 6px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                            Save Changes
                                        </button>
                                        <button type="button"
                                                onclick="toggleEditBox('edit-dentist-{{ $dentist->id }}')"
                                                style="background: #FFFFFF; color: #17382B; border: 1px solid #D7DCD4; padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                            Cancel
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p style="font-size: 13px; color: #77847C; margin: 0;">No active dentists.</p>
                    @endforelse
                </div>

                <h3 style="font-size: 14px; font-weight: 700; color: #17382B; margin-bottom: 8px;">
                    Archived Dentists ({{ $archivedDentistsList->count() }})
                </h3>

                <div style="max-height: 170px; overflow-y: auto; background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 10px; padding: 8px;">
                    @forelse($archivedDentistsList as $dentist)
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 8px; border-bottom: 1px solid #EFECE3;">
                            <div>
                                <strong style="color: #17382B; font-size: 12px;">{{ $dentist->name }}</strong>
                                <span style="font-size: 11px; color: #77847C;">&bull; {{ $dentist->specialization ?? 'Dentist' }}</span>
                            </div>

                            <form method="POST"
                                  action="{{ route('admin.dentists.restore', $dentist->id) }}"
                                  onsubmit="return confirm('Restore this dentist to active?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 5px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                    Restore
                                </button>
                            </form>
                        </div>
                    @empty
                        <p style="font-size: 12px; color: #77847C; margin: 0; padding: 6px;">No archived dentists.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- BOX 1: PENDING / CANCELLATION REQUESTS / CANCELLED APPOINTMENTS -->
        <div id="booked-appointments" style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 14px;">
                Booked Appointments (Pending & Cancellation Requests)
            </h2>

            <div style="max-height: 280px; overflow-y: auto; border: 1px solid #E7E9E1; border-radius: 12px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                    <thead style="background: #FCFAF4; position: sticky; top: 0; border-bottom: 1px solid #E7E9E1;">
                        <tr>
                            <th style="padding: 12px 14px;">Client</th>
                            <th style="padding: 12px 14px;">Service & Date</th>
                            <th style="padding: 12px 14px;">Status</th>
                            <th style="padding: 12px 14px;">Admin Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeAppointments as $appointment)
                            @php
                                $rawStatus = trim((string) ($appointment->status ?? 'Pending'));
                                $statusLower = strtolower($rawStatus);

                                $isCancelled = in_array($statusLower, ['cancelled', 'canceled'], true);
                                $isCancelRequested = in_array($statusLower, ['cancel requested', 'cancellation requested', 'cancel appointment'], true);

                                $apptDate = $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                    : 'No date set';
                                $apptTime = $appointment->appointment_time ?? '';
                            @endphp

                            <tr style="border-bottom: 1px solid #F1F3EE;">
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">{{ $appointment->user->email ?? '' }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                    <span style="font-size: 12px; color: #17382B; font-weight: 600;">Date: {{ $apptDate }}</span>
                                    @if($apptTime !== '')
                                        <span style="font-size: 12px; color: #77847C;">&bull; {{ $apptTime }}</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 14px;">
                                    @if($isCancelled)
                                        <span style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                            Cancelled
                                        </span>
                                    @else
                                        <span style="background: #FFF9E9; color: #17382B; border: 1px solid #F7C447; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                            {{ $rawStatus !== '' ? $rawStatus : 'Pending' }}
                                        </span>
                                    @endif
                                </td>
                                <td style="padding: 12px 14px;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                        <form method="POST"
                                              action="{{ route('admin.appointments.approve', $appointment->id) }}"
                                              @if(!$isCancelled && !$isCancelRequested)
                                                  onsubmit="return confirm('Confirm: APPROVE this appointment on {{ $apptDate }}?');"
                                              @endif>
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    @if($isCancelled || $isCancelRequested) disabled @endif
                                                    class="{{ ($isCancelled || $isCancelRequested) ? 'admin-btn-disabled' : '' }}"
                                                    style="background: #244C3B; color: #FFFFFF; border: none; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                Approve Appointment
                                            </button>
                                        </form>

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
                                                    style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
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
                                                        style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                    Archive
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 18px; text-align: center; color: #77847C;">No pending or cancellation request appointments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BOX 2: APPROVED / ON GOING APPOINTMENTS -->
        <div id="approved-ongoing-appointments" style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 14px;">
                Approved &bull; On Going Appointments ({{ $ongoingAppointments->count() }})
            </h2>

            <div style="max-height: 280px; overflow-y: auto; border: 1px solid #E7E9E1; border-radius: 12px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                    <thead style="background: #EAF1EC; position: sticky; top: 0; border-bottom: 1px solid #E7E9E1;">
                        <tr>
                            <th style="padding: 12px 14px;">Client</th>
                            <th style="padding: 12px 14px;">Service & Appointment Date</th>
                            <th style="padding: 12px 14px;">Status</th>
                            <th style="padding: 12px 14px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ongoingAppointments as $appointment)
                            @php
                                $apptDate = $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                    : 'No date set';
                                $apptTime = $appointment->appointment_time ?? '';
                            @endphp

                            <tr style="border-bottom: 1px solid #F1F3EE;">
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">{{ $appointment->user->email ?? '' }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                    <span style="font-size: 12px; color: #17382B; font-weight: 700;">
                                        Appointment Date: {{ $apptDate }}
                                    </span>
                                    @if($apptTime !== '')
                                        <span style="font-size: 12px; color: #77847C;">&bull; {{ $apptTime }}</span>
                                    @endif
                                </td>
                                <td style="padding: 12px 14px;">
                                    <span style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                        On Going
                                    </span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                                        <form method="POST"
                                              action="{{ route('admin.appointments.done', $appointment->id) }}"
                                              onsubmit="return confirm('Confirm: Mark this appointment ({{ $apptDate }}) as DONE?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background: #244C3B; color: #FFFFFF; border: none; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                Mark as Done
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.appointments.approve-cancel', $appointment->id) }}"
                                              onsubmit="return confirm('Confirm: CANCEL this approved appointment on {{ $apptDate }}?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                                Cancel Appointment
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 18px; text-align: center; color: #77847C;">No approved / on going appointments right now.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BOX 3: DONE APPOINTMENTS -->
        <div id="done-appointments" style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 14px;">
                Done Appointments ({{ $doneAppointments->count() }})
            </h2>

            <div style="max-height: 250px; overflow-y: auto; border: 1px solid #E7E9E1; border-radius: 12px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                    <thead style="background: #FCFAF4; position: sticky; top: 0; border-bottom: 1px solid #E7E9E1;">
                        <tr>
                            <th style="padding: 12px 14px;">Client</th>
                            <th style="padding: 12px 14px;">Service & Date</th>
                            <th style="padding: 12px 14px;">Status</th>
                            <th style="padding: 12px 14px;">Archive Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($doneAppointments as $appointment)
                            @php
                                $apptDate = $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                    : 'No date set';
                            @endphp

                            <tr style="border-bottom: 1px solid #F1F3EE;">
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">{{ $appointment->user->email ?? '' }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">Date: {{ $apptDate }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <span style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                        Done
                                    </span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <form method="POST"
                                          action="{{ route('admin.appointments.archive', $appointment->id) }}"
                                          onsubmit="return confirm('Confirm: Move this Done appointment to Archive?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                            Archive
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 18px; text-align: center; color: #77847C;">No done appointments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BOX 4: ARCHIVED APPOINTMENTS -->
        <div id="archived-appointments" style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 14px;">
                Archived Appointments ({{ $archivedAppointments->count() }})
            </h2>

            <div style="max-height: 250px; overflow-y: auto; border: 1px solid #E7E9E1; border-radius: 12px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 13px; text-align: left;">
                    <thead style="background: #FCFAF4; position: sticky; top: 0; border-bottom: 1px solid #E7E9E1;">
                        <tr>
                            <th style="padding: 12px 14px;">Client</th>
                            <th style="padding: 12px 14px;">Service & Date</th>
                            <th style="padding: 12px 14px;">Status</th>
                            <th style="padding: 12px 14px;">Restore Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($archivedAppointments as $appointment)
                            @php
                                $apptDate = $appointment->appointment_date
                                    ? \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y')
                                    : 'No date set';
                            @endphp

                            <tr style="border-bottom: 1px solid #F1F3EE;">
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->user->name ?? 'Client' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">{{ $appointment->user->email ?? '' }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <strong>{{ $appointment->service ?? 'Dental Service' }}</strong><br>
                                    <span style="font-size: 12px; color: #77847C;">Date: {{ $apptDate }}</span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <span style="background: #FCFAF4; color: #17382B; border: 1px solid #D7DCD4; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                                        {{ $appointment->status ?? 'Archived' }}
                                    </span>
                                </td>
                                <td style="padding: 12px 14px;">
                                    <form method="POST"
                                          action="{{ route('admin.appointments.unarchive', $appointment->id) }}"
                                          onsubmit="return confirm('Confirm: Restore this appointment from Archive?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                            Restore
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="padding: 18px; text-align: center; color: #77847C;">No archived appointments.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SEND CUSTOM EMAIL TO CLIENT -->
        <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 20px;">
            <h2 style="font-size: 17px; font-weight: 700; color: #17382B; margin-bottom: 12px;">
                Send Email Notification to Client
            </h2>
            <form method="POST" action="{{ route('admin.emails.send') }}">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 12px;">
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Client Email</label>
                        <input type="email" name="email" list="client-email-options" required placeholder="client@example.com"
                               style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                        <datalist id="client-email-options">
                            @foreach($clientsList as $client)
                                @if(!empty($client->email))
                                    <option value="{{ $client->email }}">{{ $client->name }}</option>
                                @endif
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Subject</label>
                        <input type="text" name="subject" required placeholder="Appointment Update"
                               style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                    </div>
                </div>
                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 4px;">Message</label>
                    <textarea name="body" rows="3" required placeholder="Write your message here..."
                              style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;"></textarea>
                </div>
                <button type="submit"
                        style="background: #F7C447; color: #17291F; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                    Send Email
                </button>
            </form>
        </div>

    </div>

    <script>
        let serviceRowIndex = 1;

        function createServiceRowElement(index, data = {}) {
            const nameVal = data.name ? String(data.name).replace(/"/g, '&quot;') : '';
            const priceVal = data.price !== undefined && data.price !== null ? String(data.price) : '';
            const descVal = data.description ? String(data.description).replace(/"/g, '&quot;') : '';

            const wrapper = document.createElement('div');
            wrapper.className = 'service-row';
            wrapper.style.cssText = 'background: #FCFAF4; border: 1px solid #E7E9E1; border-radius: 12px; padding: 10px;';

            wrapper.innerHTML = `
                <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 8px; margin-bottom: 8px;">
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Service Name</label>
                        <input type="text" name="services[${index}][name]" value="${nameVal}" required placeholder="e.g., Root Canal Therapy"
                               style="width: 100%; padding: 8px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; margin-bottom: 3px;">Price (₱)</label>
                        <input type="number" step="0.01" min="0" name="services[${index}][price]" value="${priceVal}" required placeholder="10000"
                               style="width: 100%; padding: 8px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                    </div>
                </div>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <input type="text" name="services[${index}][description]" value="${descVal}" placeholder="Optional notes / specialization"
                           style="flex: 1; padding: 7px 10px; border: 1px solid #E7E9E1; border-radius: 8px; font-size: 12px; background: #FFFFFF;">
                    <button type="button"
                            onclick="removeServiceRow(this)"
                            style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 7px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer;">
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
    </script>
@endsection