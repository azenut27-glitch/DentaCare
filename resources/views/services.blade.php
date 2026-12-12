<x-app-layout>
    <div class="page-header">
        <h1>Our Dental Services</h1>
        <p>We provide different dental services to help maintain your oral health.</p>
    </div>

    <!-- Google Fonts: Playfair Display and Poppins -->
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
            line-height: 1.4;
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
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(36, 76, 59, 0.12);
            border-color: #F7C447;
        }

        /* Gold service names using Playfair Display */
        .content-card h2 {
            font-family: 'Playfair Display', serif;
            color: #F7C447;
            font-size: 21px;
            font-weight: 700;
            line-height: 1.5;
            margin: 0 0 14px;
            overflow-wrap: anywhere;
        }

        .service-price {
            font-family: 'Poppins', sans-serif;
            color: #244C3B;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .content-card p {
            font-family: 'Poppins', sans-serif;
            color: #5b625d;
            font-size: 14px;
            line-height: 1.9;
            margin: 0;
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

    <div class="card-grid">
        @forelse ($services ?? collect() as $service)
            <div class="content-card">
                <h2>{{ $service->name }}</h2>

                @if (isset($service->price))
                    <div class="service-price">₱{{ number_format((float) $service->price, 2) }}</div>
                @endif

                <p>
                    {{ !empty($service->description) ? $service->description : 'Quality dental care service available at DentaCare.' }}
                </p>
            </div>
        @empty
            <div class="content-card">
                <h2>No Services Available</h2>
                <p>No dental services have been added in the Admin panel yet.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>