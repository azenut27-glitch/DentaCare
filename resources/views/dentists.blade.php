<x-app-layout>
    <div class="page-header">
        <h1>Our Dentists</h1>
        <p>Meet the dental professionals of DentaCare.</p>
    </div>

    <!-- Playfair Display Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-family: 'Playfair Display', serif;
            color: #244C3B;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-header p {
            font-family: 'Poppins', sans-serif;
            color: #68736c;
            font-size: 14px;
            line-height: 1.8;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            align-items: stretch;
            margin-top: 24px;
            margin-bottom: 30px;
        }

        .content-card {
            background: #ffffff;
            padding: 28px 26px;
            border-radius: 16px;
            border: 1px solid #eee7d5;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(36, 76, 59, 0.12);
        }

        /* Gold dentist names (includes credentials) using Playfair Display */
        .content-card h2 {
            font-family: 'Playfair Display', serif;
            color: #F7C447;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 12px;
            overflow-wrap: anywhere;
        }

        /* Dentist specialized title badge */
        .dc-specialty-badge {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #15803d;
            display: inline-block;
            align-self: flex-start;
            margin-bottom: 16px;
            padding: 7px 12px;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            border-radius: 6px;
        }

        .dc-dentist-meta {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            line-height: 1.7;
            color: #17382B;
            margin-bottom: 14px;
            overflow-wrap: anywhere;
        }

        .dc-slot-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 6px;
        }

        .dc-slot-pill {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #17382B;
            background: #FFF9E9;
            border: 1px solid #F7C447;
            padding: 3px 10px;
            border-radius: 999px;
        }

        /* Dentist descriptions */
        .content-card p {
            font-family: 'Poppins', sans-serif;
            color: #5b625d;
            font-size: 14px;
            line-height: 1.9;
            margin: 0;
            overflow-wrap: anywhere;
        }

        @media (max-width: 600px) {
            .page-header h1 {
                font-size: 27px;
            }

            .card-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .content-card {
                padding: 24px 22px;
            }

            .content-card h2 {
                font-size: 20px;
            }
        }
    </style>

    @php
        $clientServicesList = $services ?? ($activeServices ?? collect());
    @endphp

    <div class="card-grid">
        @forelse ($dentists ?? collect() as $dentist)
            @php
                $coveredIds = method_exists($dentist, 'coveredServiceIds')
                    ? $dentist->coveredServiceIds()
                    : (
                        method_exists($dentist, 'services') && $dentist->relationLoaded('services') && $dentist->services->isNotEmpty()
                            ? $dentist->services->pluck('id')->map(fn ($id) => (int) $id)->unique()->values()->all()
                            : collect($dentist->allowed_service_ids ?? [])
                                ->when(!empty($dentist->service_id), fn ($c) => $c->push((int) $dentist->service_id))
                                ->map(fn ($id) => (int) $id)
                                ->filter(fn ($id) => $id > 0)
                                ->unique()
                                ->values()
                                ->all()
                    );

                $coveredServiceNames = $clientServicesList
                    ->whereIn('id', $coveredIds)
                    ->pluck('name')
                    ->filter()
                    ->unique()
                    ->values()
                    ->all();

                if (empty($coveredServiceNames) && method_exists($dentist, 'services') && $dentist->relationLoaded('services')) {
                    $coveredServiceNames = $dentist->services->pluck('name')->filter()->unique()->values()->all();
                }

                $dutySlots = collect(preg_split('/\s*\|\s*|\r\n|\r|\n/', (string) ($dentist->available_time ?? '')))
                    ->map(fn ($slot) => trim((string) $slot))
                    ->filter(fn ($slot) => $slot !== '')
                    ->values()
                    ->all();
            @endphp

            <div class="content-card">
                <h2>{{ $dentist->name }}</h2>
                <span class="dc-specialty-badge">{{ !empty($dentist->specialization) ? $dentist->specialization : 'General Dentist' }}</span>

                <div class="dc-dentist-meta">
                    <strong>Services:</strong>
                    @if(!empty($coveredServiceNames))
                        <span>{{ implode(', ', $coveredServiceNames) }}</span>
                    @else
                        <span style="color: #68736c;">General Dental Services</span>
                    @endif
                </div>

                <div class="dc-dentist-meta">
                    <strong>Duty Schedule:</strong>
                    <span>{{ !empty($dentist->available_days) ? $dentist->available_days : 'By appointment' }}</span>

                    @if(!empty($dutySlots))
                        <div class="dc-slot-pills">
                            @foreach($dutySlots as $slot)
                                <span class="dc-slot-pill">{{ $slot }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <p>
                    {{ !empty($dentist->description) ? $dentist->description : (!empty($dentist->bio) ? $dentist->bio : 'Provides dental care to support patients\' oral health and healthy smiles.') }}
                </p>
            </div>
        @empty
            <div class="content-card">
                <h2>No Dentists Yet</h2>
                <span class="dc-specialty-badge">Admin Sync</span>
                <p>No dentists have been added in the Admin panel yet.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>