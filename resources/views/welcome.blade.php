<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DentaCare | Your Smile, Our Care</title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #F7C447;
            --gold-dark: #D9A51D;
            --gold-light: #FFF3CC;
            --green: #244C3B;
            --green-dark: #17382B;
            --green-light: #EAF1EC;
            --cream: #FCFAF4;
            --white: #FFFFFF;
            --text: #24352D;
            --muted: #77847C;
            --border: #E7E9E1;
            --cream-badge: #FFF9E9;
        }

        /* Sinisigurong kasama ang padding at border sa total width/height ng bawat element */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        a {
            text-decoration: none;
        }

        button,
        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* Underlined Admin link sa lower right para malinis at hindi sagabal sa main CTA */
        .admin-underlined-link {
            position: fixed;
            right: 28px;
            bottom: 22px;
            z-index: 30;
            color: var(--green-dark);
            background: rgba(255, 255, 255, 0.92);
            padding: 8px 15px;
            border-radius: 999px;
            border: 1px solid var(--border);
            box-shadow: 0 6px 18px rgba(36, 76, 59, 0.08);
            font-size: 13px;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 4px;
            text-decoration-thickness: 1.5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .admin-underlined-link:hover {
            color: var(--gold-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(36, 76, 59, 0.12);
        }

        /* =========================
           HEADER
        ========================= */

        .site-header {
            width: 100%;
            position: relative;
            z-index: 10;
            background: rgba(252, 250, 244, 0.94);
            border-bottom: 1px solid rgba(36, 76, 59, 0.08);
        }

        .header-inner {
            max-width: 1200px;
            min-height: 76px;
            padding: 18px 30px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        /* =========================
           DENTACARE BRAND LOGO
        ========================= */

        .logo,
        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
            text-decoration: none;
        }

        .logo-symbol,
        .brand-icon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 15px;
            background: var(--cream-badge);
            border: 1.5px solid var(--gold);
            color: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 5px 14px rgba(36, 76, 59, 0.10);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .brand-logo:hover .brand-icon {
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(247, 196, 71, 0.25);
        }

        .logo-symbol svg,
        .brand-icon svg {
            width: 29px;
            height: 29px;
            display: block;
            fill: none;
            stroke: var(--gold);
            stroke-width: 2.3;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1.1;
            white-space: nowrap;
        }

        .logo-text .denta {
            color: var(--gold-dark);
        }

        .logo-text .care {
            color: var(--green);
        }

        .logo-tagline {
            margin-top: 4px;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn {
            min-height: 44px;
            padding: 12px 21px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-outline {
            color: var(--green);
            background: var(--white);
            border-color: var(--border);
        }

        .btn-outline:hover {
            border-color: var(--green);
            box-shadow: 0 5px 14px rgba(36, 76, 59, 0.06);
        }

        .btn-gold {
            background: var(--gold);
            color: #17291F;
            box-shadow: 0 5px 14px rgba(217, 165, 29, 0.15);
        }

        .btn-gold:hover {
            background: #F2B92D;
            box-shadow: 0 8px 18px rgba(217, 165, 29, 0.22);
        }

        /* =========================
           MAIN HERO
        ========================= */

        main {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: auto;
            padding: 35px 30px 45px;
        }

        .hero {
            min-height: 470px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            align-items: center;
            gap: 35px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 20px 0;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 15px;
            margin-bottom: 24px;
            border: 1px solid #E6E9D9;
            border-radius: 30px;
            background: var(--white);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            color: var(--gold-dark);
            font-size: 16px;
            line-height: 1;
        }

        h1 {
            max-width: 620px;
            color: var(--green-dark);
            font-family: 'Playfair Display', serif;
            font-size: clamp(39px, 4.4vw, 61px);
            font-weight: 600;
            letter-spacing: -1.7px;
            line-height: 1.15;
            margin-bottom: 23px;
        }

        h1 .highlight {
            color: var(--gold-dark);
            font-style: italic;
        }

        .hero-description {
            max-width: 480px;
            margin-bottom: 30px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 13px;
        }

        .btn-hero {
            min-height: 52px;
            padding: 15px 24px;
            border-radius: 13px;
            font-size: 14px;
        }

        .btn-arrow {
            width: 19px;
            height: 19px;
        }

        /* =========================
           HERO ILLUSTRATION
        ========================= */

        .hero-visual {
            position: relative;
            min-height: 430px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-backdrop {
            position: absolute;
            width: min(100%, 440px);
            aspect-ratio: 1;
            border-radius: 48% 52% 54% 46% / 43% 43% 57% 57%;
            background: linear-gradient(145deg, #F7EBCB 0%, #F7F2E2 55%, #E5EEE5 100%);
            transform: rotate(-5deg);
        }

        .visual-ring {
            position: absolute;
            width: 82%;
            height: 82%;
            border: 1px solid rgba(36, 76, 59, 0.13);
            border-radius: 50%;
        }

        .tooth-illustration {
            position: relative;
            z-index: 2;
            width: 76%;
            max-width: 330px;
            filter: drop-shadow(0 20px 22px rgba(36, 76, 59, 0.12));
        }

        .floating-card {
            position: absolute;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 17px;
            border: 1px solid rgba(36, 76, 59, 0.06);
            border-radius: 17px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 12px 35px rgba(36, 76, 59, 0.10);
        }

        .floating-card.top {
            top: 54px;
            right: -3px;
        }

        .floating-card.bottom {
            bottom: 45px;
            left: 0;
        }

        .floating-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 13px;
            background: var(--gold-light);
            color: var(--green);
        }

        .floating-icon svg {
            width: 23px;
            height: 23px;
        }

        .floating-card strong {
            display: block;
            margin-bottom: 4px;
            color: var(--green-dark);
            font-size: 12px;
        }

        .floating-card span {
            display: block;
            color: var(--muted);
            font-size: 10px;
        }

        .sparkle {
            position: absolute;
            z-index: 2;
            color: var(--gold-dark);
            font-size: 27px;
        }

        .sparkle.one {
            top: 65px;
            left: 42px;
        }

        .sparkle.two {
            right: 45px;
            bottom: 90px;
            font-size: 20px;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            width: 100%;
            margin-top: auto;
            border-top: 1px solid rgba(36, 76, 59, 0.08);
            background: rgba(255, 255, 255, 0.35);
        }

        .footer-inner {
            max-width: 1200px;
            margin: auto;
            padding: 22px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .footer-copy {
            color: var(--muted);
            font-size: 11px;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            font-weight: 700;
        }

        .footer-brand .denta {
            color: var(--gold-dark);
        }

        .footer-brand .care {
            color: var(--green);
        }

        /* =========================
           RESPONSIVE DESIGN
        ========================= */

        @media (max-width: 900px) {
            main {
                padding-top: 30px;
            }

            .hero {
                grid-template-columns: 1fr 0.85fr;
                gap: 15px;
            }

            h1 {
                font-size: clamp(36px, 5vw, 49px);
            }

            .hero-visual {
                min-height: 350px;
            }
        }

        @media (max-width: 650px) {
            .header-inner {
                min-height: 76px;
                padding: 14px 18px;
                gap: 10px;
            }

            .logo-text {
                font-size: 23px;
            }

            main {
                padding: 30px 20px 75px;
            }

            .hero {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .hero-content {
                padding: 10px 0 0;
                text-align: center;
            }

            h1 {
                margin: 0 auto 18px;
                font-size: clamp(36px, 9vw, 48px);
                letter-spacing: -1px;
            }

            .hero-description {
                margin: 0 auto 25px;
                font-size: 14px;
                line-height: 1.8;
            }

            .hero-actions {
                justify-content: center;
            }

            .admin-underlined-link {
                right: 16px;
                bottom: 14px;
                font-size: 12px;
                padding: 7px 13px;
            }

            .btn-hero {
                min-height: 48px;
                padding: 13px 17px;
                font-size: 12px;
            }

            .hero-visual {
                min-height: 320px;
                margin: 5px auto 0;
                width: 100%;
                max-width: 430px;
            }

            .footer-inner {
                padding: 19px 20px;
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER: Nagpapakita ng DentaCare logo sa kaliwa -->
    <header class="site-header">
        <div class="header-inner">

            <!-- DENTACARE LOGO WITH GOLD BORDER: Bumabalik sa welcome page -->
            <a href="{{ url('/') }}"
               class="brand-logo logo"
               aria-label="DentaCare home">

                <div class="brand-icon logo-symbol">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 48 48"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.3"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M24 7 C18 3 10 7 10 15 C10 22 14 29 16 35 C17 39 20 42 22 38 L24 31 L26 38 C28 42 31 39 32 35 C34 29 38 22 38 15 C38 7 30 3 24 7Z"/>
                        <path d="M17 14 C19 11 22 12 24 14 C26 12 29 11 31 14"/>
                        <path d="M36 5V11"/>
                        <path d="M33 8H39"/>
                    </svg>
                </div>

                <div>
                    <div class="logo-text">
                        <span class="denta">Denta</span><span class="care">Care</span>
                    </div>
                    <div class="logo-tagline">Your smile, our care</div>
                </div>
            </a>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main>
        <section class="hero">

            <!-- LEFT: WELCOME MESSAGE AT DALAWANG CLIENT BUTTONS (SIGN UP MUNA BAGO LOG IN) -->
            <div class="hero-content">

                <div class="eyebrow">
                    <span class="eyebrow-dot" aria-hidden="true">✦</span>
                    A healthier smile starts here
                </div>

                <h1>
                    Your Smile Deserves the
                    <span class="highlight">Best Care.</span>
                </h1>

                <p class="hero-description">
                    Taking care of your smile has never been easier.
                    Explore dental services, get to know our dentists,
                    and manage your appointments in one convenient place.
                </p>

                <!-- DALAWANG BUTTONS PARA SA CLIENT: Sign Up muna, tapos Log In -->
                <div class="hero-actions">

                    @auth
                        <!-- Kapag naka-login na: kung 'admin' ang role sa DB, diretso sa Admin Panel; kung client/user, sa Appointments/Dashboard -->
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-hero">
                                Open Admin Panel
                                <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('appointments.index') }}" class="btn btn-gold btn-hero">
                                Book an Appointment
                                <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>

                            <a href="{{ route('dashboard') }}" class="btn btn-outline btn-hero">
                                Go to Home
                            </a>
                        @endif
                    @else
                        <!-- 1st Button: Sign Up (para sa bagong client account) -->
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-gold btn-hero">
                                Sign Up
                                <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endif

                        <!-- 2nd Button: Log In (para sa existing accounts; kung 'admin' ang role sa DB, mag-a-access sa Admin Panel) -->
                        <a href="{{ route('login') }}" class="btn btn-outline btn-hero">
                            Log In
                        </a>
                    @endauth

                </div>
            </div>

            <!-- RIGHT: DENTAL ILLUSTRATION -->
            <div class="hero-visual" aria-label="Decorative dental illustration">

                <div class="visual-backdrop"></div>
                <div class="visual-ring"></div>

                <span class="sparkle one" aria-hidden="true">✦</span>
                <span class="sparkle two" aria-hidden="true">✧</span>

                <!-- TOOTH ILLUSTRATION -->
                <svg class="tooth-illustration"
                     viewBox="0 0 360 390"
                     fill="none"
                     xmlns="http://www.w3.org/2000/svg"
                     aria-hidden="true">

                    <ellipse cx="181" cy="341" rx="99" ry="15"
                             fill="#244C3B" opacity="0.08"/>

                    <path
                        d="M111 70C84 59 59 79 62 116C65 148 83 175 94 211C104 243 106 304 133 308C158 312 153 231 180 231C207 231 202 312 227 308C254 304 256 243 266 211C277 175 295 148 298 116C301 79 276 59 249 70C222 81 207 96 180 96C153 96 138 81 111 70Z"
                        fill="#FFFFFF"
                        stroke="#DCE6DC"
                        stroke-width="4"
                        stroke-linejoin="round"
                    />

                    <path d="M103 95C91 100 90 117 96 135"
                          stroke="#E8EEE7"
                          stroke-width="8"
                          stroke-linecap="round"/>

                    <path d="M143 168C154 180 167 186 180 186C193 186 206 180 217 168"
                          stroke="#244C3B"
                          stroke-width="5"
                          stroke-linecap="round"/>

                    <ellipse cx="124" cy="164" rx="11" ry="6"
                             fill="#F7C447" opacity="0.48"/>

                    <ellipse cx="236" cy="164" rx="11" ry="6"
                             fill="#F7C447" opacity="0.48"/>

                    <ellipse cx="145" cy="143" rx="5" ry="7"
                             fill="#244C3B"/>

                    <ellipse cx="215" cy="143" rx="5" ry="7"
                             fill="#244C3B"/>

                    <path d="M270 44L276 60L292 66L276 72L270 88L264 72L248 66L264 60L270 44Z"
                          fill="#F7C447"/>

                    <path d="M87 48L91 58L101 62L91 66L87 76L83 66L73 62L83 58L87 48Z"
                          fill="#D9A51D"
                          opacity="0.8"/>

                    <path d="M291 224V246M280 235H302"
                          stroke="#F7C447"
                          stroke-width="5"
                          stroke-linecap="round"/>
                </svg>

                <!-- FLOATING APPOINTMENT CARD -->
                <div class="floating-card top">
                    <div class="floating-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="3"/>
                            <path d="M16 3v4M8 3v4M3 10h18"/>
                            <path d="m9 15 2 2 4-4"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div>
                        <strong>Easy Appointments</strong>
                        <span>Book at your convenience</span>
                    </div>
                </div>

                <!-- FLOATING CARE CARD -->
                <div class="floating-card bottom">
                    <div class="floating-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             aria-hidden="true">
                            <path d="M12 21s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.5-8 11-8 11Z"
                                  stroke-linejoin="round"/>

                            <path d="M8 12h2l1.3-2.5L13 15l1.3-3H16"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <div>
                        <strong>Care for Your Smile</strong>
                        <span>Your dental health matters</span>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- UNDERLINED ADMIN LINK SA LOWER RIGHT: Nagdi-direct sa Admin Panel (protektado ng auth + admin role sa DB) -->
    <a href="{{ route('admin.dashboard') }}" class="admin-underlined-link">
        Admin
    </a>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <p class="footer-copy">
                &copy; {{ date('Y') }} DentaCare Dental System. All rights reserved.
            </p>

            <div class="footer-brand">
                <span class="denta">Denta</span><span class="care">Care</span>
            </div>
        </div>
    </footer>

</body>
</html>