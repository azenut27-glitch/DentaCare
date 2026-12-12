<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap');

        .dc-home {
            --dc-gold: #F7C447;
            --dc-green: #244C3B;
            --dc-green-dark: #18382b;
            --dc-cream: #fffaf0;
            --dc-text: #69736b;
            font-family: 'Poppins', sans-serif;
            color: var(--dc-green);
            padding: 34px 0 50px;
        }

        .dc-home * {
            box-sizing: border-box;
        }

        .dc-home-container {
            width: min(1180px, 92%);
            margin: 0 auto;
        }

        /* HERO SECTION */
        .dc-hero {
            position: relative;
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            align-items: center;
            gap: 35px;
            min-height: 360px;
            padding: 48px;
            overflow: hidden;
            border: 1px solid #eee4c9;
            border-radius: 28px;
            background:
                radial-gradient(circle at 88% 15%, rgba(247,196,71,.22), transparent 30%),
                linear-gradient(125deg, #fffdf7 0%, #fff8e5 100%);
            box-shadow: 0 12px 35px rgba(36, 76, 59, 0.07);
        }

        .dc-hero::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            right: -95px;
            bottom: -130px;
            border: 35px solid rgba(247, 196, 71, 0.13);
            border-radius: 50%;
            pointer-events: none;
        }

        .dc-hero-content {
            position: relative;
            z-index: 1;
        }

        .dc-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            padding: 8px 13px;
            border: 1px solid #f0dfa9;
            border-radius: 50px;
            background: #ffffff;
            color: var(--dc-green);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .dc-eyebrow span {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--dc-gold);
        }

        .dc-hero h1 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 4vw, 53px);
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .dc-brand-denta {
            color: var(--dc-gold);
        }

        .dc-brand-care {
            color: var(--dc-green);
        }

        .dc-hero-description {
            max-width: 490px;
            margin-top: 18px;
            color: var(--dc-text);
            font-size: 13px;
            line-height: 2;
        }

        .dc-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 27px;
        }

        .dc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 47px;
            padding: 13px 20px;
            border: 1px solid transparent;
            border-radius: 11px;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: transform .2s, background .2s, box-shadow .2s;
        }

        .dc-btn:hover {
            transform: translateY(-2px);
        }

        .dc-btn-primary {
            background: var(--dc-green);
            color: #ffffff;
            box-shadow: 0 5px 14px rgba(36, 76, 59, 0.13);
        }

        .dc-btn-primary:hover {
            background: var(--dc-green-dark);
        }

        .dc-btn-secondary {
            border-color: #e8dfca;
            background: #ffffff;
            color: var(--dc-green);
        }

        .dc-btn-secondary:hover {
            border-color: var(--dc-gold);
            background: #fffdf7;
        }

        .dc-btn svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* TOOTH ILLUSTRATION */
        .dc-hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 245px;
        }

        .dc-tooth-circle {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 215px;
            height: 215px;
            border: 1px solid rgba(247, 196, 71, .55);
            border-radius: 50%;
            background: rgba(255, 255, 255, .75);
            box-shadow: 0 15px 40px rgba(36, 76, 59, .07);
        }

        .dc-tooth-circle::before,
        .dc-tooth-circle::after {
            content: "";
            position: absolute;
            border: 1px dashed rgba(36, 76, 59, .20);
            border-radius: 50%;
        }

        .dc-tooth-circle::before {
            inset: 14px;
        }

        .dc-tooth-circle::after {
            inset: -14px;
            border-color: rgba(247, 196, 71, .45);
        }

        .dc-tooth-icon {
            width: 112px;
            height: 112px;
            color: var(--dc-gold);
            filter: drop-shadow(0 7px 7px rgba(36, 76, 59, .08));
        }

        .dc-floating-badge {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border: 1px solid #f0eadc;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 8px 22px rgba(36, 76, 59, .09);
        }

        .dc-floating-badge svg {
            width: 23px;
            height: 23px;
            color: var(--dc-green);
        }

        .dc-floating-badge strong {
            display: block;
            font-size: 11px;
        }

        .dc-floating-badge small {
            display: block;
            margin-top: 3px;
            color: var(--dc-text);
            font-size: 9px;
        }

        .dc-badge-top {
            top: 14px;
            right: -5px;
        }

        .dc-badge-bottom {
            bottom: 10px;
            left: -10px;
        }

        /* SECTION HEADING */
        .dc-section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin: 45px 0 22px;
        }

        .dc-section-heading h2 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            line-height: 1.35;
        }

        .dc-section-heading p {
            margin-top: 7px;
            color: var(--dc-text);
            font-size: 12px;
            line-height: 1.8;
        }

        .dc-view-all {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding-bottom: 4px;
            color: var(--dc-green);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .dc-view-all:hover {
            color: #b58a17;
        }

        .dc-view-all svg {
            width: 16px;
            height: 16px;
        }

        /* QUICK ACCESS CARDS */
        .dc-card-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        .dc-home-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            min-height: 270px;
            padding: 25px 22px;
            overflow: hidden;
            border: 1px solid #eee8db;
            border-radius: 19px;
            background: #ffffff;
            box-shadow: 0 5px 20px rgba(36, 76, 59, .035);
            transition: transform .25s, border-color .25s, box-shadow .25s;
        }

        .dc-home-card:hover {
            transform: translateY(-5px);
            border-color: #f0d67e;
            box-shadow: 0 14px 30px rgba(36, 76, 59, .09);
        }

        .dc-card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 53px;
            height: 53px;
            margin-bottom: 21px;
            border-radius: 15px;
            background: #fff6d9;
            color: var(--dc-green);
        }

        .dc-card-icon svg {
            width: 27px;
            height: 27px;
            stroke: currentColor;
        }

        .dc-home-card h3 {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.4;
        }

        .dc-home-card p {
            flex-grow: 1;
            margin-top: 10px;
            color: var(--dc-text);
            font-size: 11px;
            line-height: 1.9;
        }

        .dc-card-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 19px;
            color: var(--dc-green);
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
        }

        .dc-card-link:hover {
            color: #b58a17;
        }

        .dc-card-link svg {
            width: 16px;
            height: 16px;
            transition: transform .2s;
        }

        .dc-card-link:hover svg {
            transform: translateX(4px);
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 1050px) {
            .dc-card-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dc-hero {
                padding: 35px;
                gap: 20px;
            }

            .dc-badge-top {
                right: 0;
            }
        }

        @media (max-width: 700px) {
            .dc-home {
                padding-top: 22px;
            }

            .dc-hero {
                grid-template-columns: 1fr;
                padding: 30px 23px;
                gap: 15px;
                border-radius: 22px;
            }

            .dc-hero h1 {
                font-size: 38px;
            }

            .dc-hero-visual {
                min-height: 235px;
                margin-top: 10px;
            }

            .dc-tooth-circle {
                width: 175px;
                height: 175px;
            }

            .dc-tooth-icon {
                width: 90px;
                height: 90px;
            }

            .dc-badge-top {
                right: 0;
            }

            .dc-badge-bottom {
                left: 0;
            }

            .dc-section-heading {
                align-items: flex-start;
                flex-direction: column;
                margin-top: 35px;
            }

            .dc-section-heading h2 {
                font-size: 26px;
            }

            .dc-card-grid {
                grid-template-columns: 1fr;
            }

            .dc-home-card {
                min-height: 230px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dc-home *,
            .dc-home *::before,
            .dc-home *::after {
                transition: none !important;
            }
        }
    </style>

    <main class="dc-home">
        <div class="dc-home-container">

            {{-- HERO / WELCOME --}}
            <section class="dc-hero">
                <div class="dc-hero-content">
                    <div class="dc-eyebrow">
                        <span></span>
                        Your Smile, Our Priority
                    </div>

                    <h1>
                        Welcome to<br>
                        <span class="dc-brand-denta">Denta</span><span class="dc-brand-care">Care</span>
                    </h1>

                    <p class="dc-hero-description">
                        Your dental care made simple, convenient, and easy to manage.
                        Explore our services, meet our dental professionals, and book
                        your next appointment all in one place.
                    </p>

                    <div class="dc-hero-actions">
                        <a href="{{ route('appointments.index') }}"
                           class="dc-btn dc-btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 11h18"/>
                                <path d="M12 14v4M10 16h4"/>
                            </svg>
                            Book an Appointment
                        </a>

                        <a href="{{ route('services') }}"
                           class="dc-btn dc-btn-secondary">
                            Explore Services
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- TOOTH ILLUSTRATION --}}
                <div class="dc-hero-visual" aria-label="Decorative tooth illustration">
                    <div class="dc-tooth-circle">
                        <svg class="dc-tooth-icon"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 100 100"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="3"
                             stroke-linecap="round"
                             stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M30 15
                                     C20 15 13 23 13 35
                                     C13 47 19 57 23 70
                                     C26 80 29 91 36 91
                                     C43 91 42 72 50 72
                                     C58 72 57 91 64 91
                                     C71 91 74 80 77 70
                                     C81 57 87 47 87 35
                                     C87 23 80 15 70 15
                                     C62 15 57 20 50 20
                                     C43 20 38 15 30 15Z"/>
                            <path d="M31 34c2-5 7-8 12-8"/>
                            <path d="M25 44c1 5 3 9 6 13"/>
                            <path d="M69 34c-2-5-7-8-12-8"/>
                            <path d="M75 44c-1 5-3 9-6 13"/>
                        </svg>
                    </div>

                    <div class="dc-floating-badge dc-badge-top">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 3 4 6v5c0 5 3.4 8.4 8 10 4.6-1.6 8-5 8-10V6l-8-3Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                        <div>
                            <strong>Care You Can Trust</strong>
                            <small>Your smile matters</small>
                        </div>
                    </div>

                    <div class="dc-floating-badge dc-badge-bottom">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M12 21s-8-4.4-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.6-8 11-8 11Z"/>
                        </svg>
                        <div>
                            <strong>Healthy Smile</strong>
                            <small>Starts with good care</small>
                        </div>
                    </div>
                </div>
            </section>

            {{-- QUICK ACCESS SECTION --}}
            <section>
                <div class="dc-section-heading">
                    <div>
                        <h2>Your Dental Care, Made Easy</h2>
                        <p>Everything you need to manage your dental care in one place.</p>
                    </div>

                    <a href="{{ route('about') }}" class="dc-view-all">
                        About DentaCare
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="dc-card-grid">

                    {{-- DENTAL SERVICES --}}
                    <article class="dc-home-card">
                        <div class="dc-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke-width="1.7" stroke-linecap="round"
                                 stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3c-2-1-3.5 0-5 0-3 0-5 2-5 6 0 4 2 7 3 10 1 2 2 3 3 2 1-1 1-6 4-6s3 5 4 6c1 1 2 0 3-2 1-3 3-6 3-10 0-4-2-6-5-6-1.5 0-3 1-5 0Z"/>
                                <path d="M8 9h8M12 5v8"/>
                            </svg>
                        </div>

                        <h3>Dental Services</h3>
                        <p>
                            Discover our available dental treatments and find
                            the service that suits your needs.
                        </p>

                        <a href="{{ route('services') }}" class="dc-card-link">
                            Explore Services
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </article>

                    {{-- DENTISTS --}}
                    <article class="dc-home-card">
                        <div class="dc-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke-width="1.7" stroke-linecap="round"
                                 stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="7" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                <path d="M9 14h6"/>
                            </svg>
                        </div>

                        <h3>Our Dentists</h3>
                        <p>
                            Get to know our dental professionals who help
                            patients care for their smiles.
                        </p>

                        <a href="{{ route('dentists') }}" class="dc-card-link">
                            Meet Our Dentists
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </article>

                    {{-- APPOINTMENTS --}}
                    <article class="dc-home-card">
                        <div class="dc-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke-width="1.7" stroke-linecap="round"
                                 stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path d="M16 3v4M8 3v4M3 11h18"/>
                                <path d="m9 16 2 2 4-4"/>
                            </svg>
                        </div>

                        <h3>Appointments</h3>
                        <p>
                            Book your dental visit and check your appointment
                            details through the system.
                        </p>

                        <a href="{{ route('appointments.index') }}" class="dc-card-link">
                            Manage Appointments
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </article>

                    {{-- ABOUT US --}}
                    <article class="dc-home-card">
                        <div class="dc-card-icon">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke-width="1.7" stroke-linecap="round"
                                 stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 11v5M12 8h.01"/>
                            </svg>
                        </div>

                        <h3>About Us</h3>
                        <p>
                            Learn about DentaCare, our purpose, and how
                            we aim to make dental care more convenient.
                        </p>

                        <a href="{{ route('about') }}" class="dc-card-link">
                            Learn More
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </article>

                </div>
            </section>

        </div>
    </main>
</x-app-layout>