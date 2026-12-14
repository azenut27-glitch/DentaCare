<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'DentaCare') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --gold: #F7C447;
            --gold-dark: #D9A51D;
            --gold-light: #FFF8E5;
            --gold-soft: #FFF3CC;
            --green: #244C3B;
            --navy: #001D3D;
            --background: #F8F9FB;
            --white: #FFFFFF;
            --text: #202938;
            --muted: #7A8493;
            --border: #E8EBF0;
            --danger: #DC4545;
            --sidebar-width: 118px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "DM Sans", sans-serif;
        }

        h1, h2, h3 {
            font-family: "Manrope", sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }

        a {
            -webkit-tap-highlight-color: transparent;
        }

        button, input, select, textarea {
            font: inherit;
        }

        /* DENTACARE BRANDING - PLAYFAIR DISPLAY */

        .dentacare-brand,
        .brand-title,
        .brand-title span,
        .header-brand h2,
        .header-brand h2 span {
            font-family: "Playfair Display", serif !important;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .dentacare-brand {
            display: inline;
        }

        .dentacare-brand .denta-gold,
        .header-brand h2 .denta-gold,
        h1 .denta-gold,
        h2 .denta-gold,
        h3 .denta-gold {
            color: var(--gold) !important;
        }

        .dentacare-brand .care-green,
        .header-brand h2 .care-green,
        h1 .care-green,
        h2 .care-green,
        h3 .care-green {
            color: var(--green) !important;
        }

        /* SIDEBAR */

        aside {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 27px 10px 20px;
            background: var(--white);
            border-right: 1px solid var(--border);
            box-shadow: 3px 0 18px rgba(30, 41, 59, 0.025);
        }

        .sidebar-top {
            width: 100%;
        }

        /* BRAND LOGO */

        .brand-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            margin-bottom: 36px;
            text-align: center;
            text-decoration: none;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--gold-light);
            border: 1px solid #F9E6AD;
            border-radius: 18px;
            transition: transform 0.25s ease;
        }

        .brand-logo:hover .brand-icon {
            transform: translateY(-2px);
        }

        .brand-icon svg {
            width: 36px;
            height: 36px;
            fill: none;
            stroke: var(--gold);
        }

        .brand-title {
            display: inline-block;
            color: var(--gold);
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .brand-title .brand-care {
            color: var(--green);
        }

        .brand-subtitle {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-family: "DM Sans", sans-serif;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        /* NAVIGATION */

        .nav-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
            width: 100%;
        }

        .nav-link {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            min-height: 70px;
            padding: 12px 4px;
            color: var(--muted);
            text-decoration: none;
            text-align: center;
            border: 1px solid transparent;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 750;
            letter-spacing: 0.1px;
            transition: color 0.2s ease,
                        background 0.2s ease,
                        border-color 0.2s ease,
                        transform 0.2s ease;
        }

        .nav-link svg {
            width: 25px;
            height: 25px;
            flex-shrink: 0;
            fill: none;
            stroke: var(--gold);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform 0.2s ease, stroke 0.2s ease;
        }

        /* SVG REPOSITORY ICONS */

        .nav-link .nav-image-icon {
            display: block;
            width: 25px;
            height: 25px;
            flex: 0 0 25px;
            object-fit: contain;
            filter: brightness(0)
                    saturate(100%)
                    invert(79%)
                    sepia(62%)
                    saturate(525%)
                    hue-rotate(351deg)
                    brightness(102%)
                    contrast(94%);
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .nav-link span {
            color: inherit;
            line-height: 1.3;
        }

        .nav-link:hover {
            color: var(--green);
            background: #FFF9EA;
            border-color: #F8E9BE;
        }

        .nav-link:hover svg,
        .nav-link:hover .nav-image-icon {
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: var(--green);
            background: var(--gold-light);
            border-color: #F6E5B4;
        }

        .nav-link.active::before {
            content: "";
            position: absolute;
            left: -11px;
            top: 20px;
            bottom: 20px;
            width: 4px;
            background: var(--gold);
            border-radius: 0 5px 5px 0;
        }

        .nav-link.active svg {
            stroke: var(--gold-dark);
            stroke-width: 2;
        }

        .nav-link.active .nav-image-icon {
            filter: brightness(0)
                    saturate(100%)
                    invert(66%)
                    sepia(72%)
                    saturate(655%)
                    hue-rotate(3deg)
                    brightness(91%)
                    contrast(91%);
        }

        .sidebar-bottom {
            width: 100%;
            padding-top: 15px;
            border-top: 1px solid var(--border);
        }

        .sidebar-bottom .nav-link {
            min-height: 68px;
        }

        .sidebar-bottom .nav-link svg {
            width: 24px;
            height: 24px;
        }

        /* MAIN LAYOUT */

        .main-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
            margin-left: var(--sidebar-width);
            overflow-x: clip;
        }

        /* TOP HEADER */

        .top-navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 76px;
            padding: 12px 42px;
            background: rgba(255, 255, 255, 0.97);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .header-brand {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .header-brand h2 {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header-brand p {
            color: var(--muted);
            font-family: "DM Sans", sans-serif;
            font-size: 12px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex-shrink: 0;
        }

        .header-greeting {
            text-align: right;
            min-width: 0;
        }

        .header-greeting strong {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        .header-greeting span {
            display: block;
            margin-top: 3px;
            color: var(--muted);
            font-size: 11px;
        }

        /* PROFILE DROPDOWN */

        .dropdown-container {
            position: relative;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            color: var(--green);
            background: var(--gold-light);
            border: 2px solid #F5E2A7;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .profile-btn:hover,
        .profile-btn[aria-expanded="true"] {
            background: var(--gold-soft);
            border-color: var(--gold);
        }

        .dropdown-menu {
            position: absolute;
            top: 54px;
            right: 0;
            z-index: 200;
            width: 255px;
            overflow: hidden;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12);
        }

        .dropdown-user-info {
            padding: 18px;
            background: #FFFBF0;
            border-bottom: 1px solid #F3EBD8;
        }

        .dropdown-user-name {
            margin-bottom: 5px;
            color: var(--green);
            font-size: 14px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .dropdown-user-email {
            color: var(--muted);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 13px 17px;
            color: #475467;
            background: transparent;
            border: 0;
            font-size: 13px;
            font-weight: 650;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .dropdown-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .dropdown-item:hover {
            color: var(--green);
            background: var(--gold-light);
        }

        .dropdown-item.logout-item {
            color: var(--danger);
            border-top: 1px solid var(--border);
        }

        .dropdown-item.logout-item:hover {
            background: #FFF1F1;
        }

        .dropdown-menu form {
            margin: 0;
        }

        /* PAGE CONTENT */

        main {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 36px 42px 45px;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            margin-bottom: 7px;
            color: var(--green);
            font-size: clamp(23px, 2.3vw, 30px);
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
        }

        /* CARDS */

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .content-card {
            padding: 25px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(30, 41, 59, 0.025);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            min-width: 0;
        }

        .content-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(30, 41, 59, 0.06);
        }

        .content-card h2 {
            margin-bottom: 9px;
            color: var(--green);
            font-size: 18px;
            font-weight: 800;
        }

        .content-card p {
            margin-bottom: 20px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .card-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            margin-bottom: 19px;
            color: var(--gold-dark);
            background: var(--gold-light);
            border: 1px solid #F8E8B9;
            border-radius: 14px;
        }

        .card-icon svg {
            width: 26px;
            height: 26px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* BUTTONS */

        .btn-green,
        .btn-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            color: var(--navy);
            background: var(--gold);
            border: 1px solid var(--gold);
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-green:hover,
        .btn-gold:hover {
            color: var(--navy);
            background: #F2B92D;
            border-color: #F2B92D;
            transform: translateY(-1px);
            box-shadow: 0 5px 13px rgba(247, 196, 71, 0.2);
        }

        .btn-gold svg,
        .btn-green svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* FORMS */

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #344054;
            font-size: 13px;
            font-weight: 750;
        }

        .form-control {
            display: block;
            width: 100%;
            max-width: 100%;
            padding: 12px 14px;
            color: var(--text);
            background: var(--white);
            border: 1px solid #D9DEE7;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--gold-dark);
            box-shadow: 0 0 0 3px rgba(247, 196, 71, 0.17);
        }

        /* LARGE SCREENS */

        @media (min-width: 1500px) {
            main {
                padding-left: 55px;
                padding-right: 55px;
            }
        }

        /* TABLETS */

        @media (max-width: 1000px) {
            :root {
                --sidebar-width: 100px;
            }

            .top-navbar {
                padding-left: 25px;
                padding-right: 25px;
            }

            main {
                padding: 30px 25px;
            }
        }

        /* MOBILE NAVIGATION */

        @media (max-width: 700px) {
            :root {
                --sidebar-width: 0px;
            }

            aside {
                width: 100%;
                height: 76px;
                top: auto;
                bottom: 0;
                left: 0;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                padding: 5px 7px;
                border-top: 1px solid var(--border);
                border-right: 0;
                box-shadow: 0 -4px 20px rgba(30, 41, 59, 0.06);
            }

            .sidebar-top {
                width: 100%;
            }

            .brand-logo,
            .sidebar-bottom {
                display: none;
            }

            .nav-list {
                flex-direction: row;
                align-items: center;
                justify-content: space-around;
                gap: 2px;
            }

            .nav-link {
                flex: 1;
                gap: 4px;
                min-width: 0;
                min-height: 61px;
                padding: 7px 2px;
                border-radius: 11px;
                font-size: 9px;
            }

            .nav-link svg,
            .nav-link .nav-image-icon {
                width: 21px;
                height: 21px;
                flex-basis: 21px;
            }

            .nav-link.active::before {
                top: -5px;
                bottom: auto;
                left: 25%;
                width: 50%;
                height: 3px;
                border-radius: 0 0 4px 4px;
            }

            .main-wrapper {
                margin-left: 0;
                padding-bottom: 76px;
            }

            .top-navbar {
                min-height: 68px;
                padding: 10px 16px;
            }

            .header-brand h2 {
                font-size: 19px;
            }

            .header-brand p {
                font-size: 11px;
            }

            .header-greeting {
                display: none;
            }

            main {
                padding: 22px 14px;
            }

            .card-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .content-card {
                padding: 20px 16px;
            }

            .dropdown-menu {
                right: -3px;
                width: min(255px, calc(100vw - 25px));
            }
        }

        @media (max-width: 360px) {
            .nav-link {
                font-size: 8px;
            }

            .nav-link svg,
            .nav-link .nav-image-icon {
                width: 19px;
                height: 19px;
                flex-basis: 19px;
            }
        }

        /* ACCESSIBILITY */

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid rgba(217, 165, 29, 0.6);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
                animation-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside>
        <div class="sidebar-top">

            <!-- DENTACARE LOGO -->
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <div class="brand-icon">
                    <svg viewBox="0 0 48 48"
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
                    <span class="brand-title">Denta<span class="brand-care">Care</span></span>
                    <span class="brand-subtitle">Dental Clinic</span>
                </div>
            </a>

            <!-- NAVIGATION -->
            <nav class="nav-list" aria-label="Main navigation">

                <!-- HOME -->
                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 10.5L12 3l9 7.5"/>
                        <path d="M5.5 9.5V20h13V9.5"/>
                        <path d="M9 20v-6h6v6"/>
                    </svg>
                    <span>Home</span>
                </a>

                <!-- SERVICES -->
                <a href="{{ route('services') }}"
                   class="nav-link services-link {{ request()->routeIs('services') ? 'active' : '' }}"
                   @if(request()->routeIs('services')) aria-current="page" @endif>
                    <svg class="nav-image-icon" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 60.969 60.969" xml:space="preserve" fill="#f7c447" stroke="#f7c447">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier"> 
                            <path style="fill:#f7c447;" d="M5.193,12.367l1.668-0.362c1.918-0.416,3.141-2.314,2.726-4.233l-0.878-4.05 C8.355,2.096,6.89,0.917,5.226,0.917c-0.252,0-0.505,0.027-0.752,0.081L2.806,1.359C1.879,1.56,1.085,2.111,0.57,2.913 C0.054,3.714-0.12,4.666,0.082,5.592l0.878,4.05c0.353,1.626,1.816,2.806,3.481,2.806C4.693,12.448,4.946,12.421,5.193,12.367z M2.915,9.219L2.037,5.168C1.949,4.764,2.025,4.347,2.252,3.995S2.826,3.401,3.23,3.314l1.668-0.362 c0.108-0.023,0.219-0.035,0.328-0.035c0.73,0,1.373,0.517,1.527,1.229l0.878,4.049c0.182,0.841-0.354,1.673-1.194,1.856 l-1.668,0.362C3.938,10.593,3.092,10.038,2.915,9.219z M59.927,43.216L44.191,27.512c-1.181-1.178-3.411-2.1-5.078-2.1l-3.429,0.001 v-3.441c1.963,0,3.561-1.436,3.561-3.2s-1.598-3.2-3.561-3.2H25.649c-1.963,0-3.56,1.436-3.56,3.2s1.597,3.2,3.56,3.2v3.444 l-0.578,0c-1.144,0-2.854-0.709-3.663-1.517l-9.923-9.922c-1.34-1.341-3.694-1.339-5.034,0l-1.207,1.207 c-0.67,0.67-1.039,1.564-1.039,2.517c0,0.953,0.369,1.847,1.04,2.517l11.936,11.92c1.181,1.179,3.411,2.102,5.078,2.102h7.408v8.133 h-4.12c-0.553,0-1,0.448-1,1v4.12h-2.2c-1.963,0-3.56,1.597-3.56,3.56v5.44c0,1.963,1.597,3.56,3.56,3.56h20.48 c1.963,0,3.561-1.597,3.561-3.56v-5.44c0-1.963-1.598-3.56-3.561-3.56h-2.199v-4.12c0-0.552-0.447-1-1-1h-4.12v-8.133h0.817 c1.143,0,2.854,0.709,3.663,1.517l13.701,13.701c0.67,0.67,1.563,1.04,2.518,1.04c0.953,0,1.847-0.369,2.517-1.04l1.207-1.207 c0.671-0.671,1.039-1.564,1.039-2.517C60.969,44.78,60.599,43.886,59.927,43.216z M24.089,18.772c0-0.65,0.714-1.2,1.56-1.2h10.035 c0.846,0,1.561,0.55,1.561,1.2s-0.715,1.2-1.561,1.2H25.649C24.803,19.972,24.089,19.422,24.089,18.772z M27.649,21.972h6.035v3.442 l-6.035,0.002V21.972z M44.387,51.052v5.44c0,0.86-0.7,1.56-1.561,1.56h-20.48c-0.86,0-1.56-0.7-1.56-1.56v-5.44 c0-0.86,0.699-1.56,1.56-1.56h3.2h14.081h3.199C43.687,49.492,44.387,50.192,44.387,51.052z M38.627,47.492H26.546v-3.12h4.12h3.841 h4.12V47.492z M33.507,42.372h-1.841v-8.133h1.841V42.372z M36.325,32.239h-1.817h-3.841h-8.408c-1.143,0-2.855-0.709-3.664-1.517 L6.659,18.802C6.366,18.51,6.205,18.119,6.205,17.7c0-0.418,0.161-0.81,0.453-1.103l1.207-1.207 c0.293-0.292,0.685-0.454,1.104-0.454c0.418,0,0.81,0.161,1.103,0.454l9.923,9.922c1.179,1.179,3.409,2.103,5.077,2.103l0.578,0 v2.249c0,0.552,0.447,1,1,1s1-0.448,1-1v-2.25l6.035-0.002v2.251c0,0.552,0.447,1,1,1s1-0.448,1-1v-2.252l3.429-0.001 c1.144,0,2.856,0.708,3.666,1.516l12.931,12.904l-3.276,3.541L41.402,34.341C40.222,33.163,37.992,32.239,36.325,32.239z M58.516,46.836l-1.207,1.207c-0.586,0.586-1.62,0.584-2.206,0l-1.254-1.254l3.277-3.542l1.389,1.386 c0.293,0.292,0.454,0.683,0.454,1.102C58.969,46.152,58.808,46.543,58.516,46.836z"></path> 
                        </g>
                    </svg>
                    <span>Services</span>
                </a>

                <!-- DENTISTS -->
                <a href="{{ route('dentists') }}"
                   class="nav-link dentists-link {{ request()->routeIs('dentists') ? 'active' : '' }}"
                   @if(request()->routeIs('dentists')) aria-current="page" @endif>

                    <svg
                        class="nav-image-icon"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 512 512"
                        fill="#F4C447"
                        aria-hidden="true">
                        <g>
                            <path fill="#F4C447" d="M453.047,429.766c-2.016-7.516-4.844-14.25-8.344-20.25c-6.109-10.516-14.234-18.703-23.188-25.188c-6.719-4.875-13.891-8.844-21.188-12.266c-4.047-1.891-8.125-3.625-12.172-5.25c-0.969-11.328-19.922-20.547-19.516-53.688c0.219-17.031,16.875-50.547-4.016-77.625c2.578-2.625,5.016-5.656,7.234-9.156c4.313-6.813,7.781-15.266,10.125-25.719c0.672-2.906,0.969-5.781,0.969-8.625c0.016-5.922-1.375-11.563-3.734-16.625c-1.625-3.5-3.719-6.719-6.125-9.625c1.234-4.563,2.734-10.688,4.063-17.875c1.844-9.969,3.375-21.922,3.375-34.516c0-8.109-0.641-16.5-2.297-24.781c-1.234-6.203-3.047-12.359-5.609-18.266c-3.859-8.875-9.453-17.219-17.234-24.109c-7.203-6.375-16.234-11.453-27.141-14.719c-4.609-5.516-9.359-10.203-14.266-14.109c-8.297-6.625-17.031-11.031-25.922-13.719S270.172,0,261.203,0c-4.734,0-9.469,0.281-14.203,0.703c-4.453,0.391-8.141,0.859-11.438,1.406c-4.922,0.828-8.984,1.922-12.938,3.281c-3.953,1.375-7.734,2.953-12.719,4.922c-1.891,0.734-4.375,1.828-7.375,3.344c-5.219,2.641-11.938,6.531-19.156,11.906C172.578,33.625,160.641,45,151.344,60.406c-4.641,7.703-8.609,16.422-11.422,26.156c-2.797,9.734-4.422,20.5-4.422,32.266c0,7.328,0.641,15.078,2,23.188c0,0.563,0.031,1.094,0.047,1.641c0.063,1.016,0.172,2.063,0.281,3.156c0.172,1.625,0.359,3.281,0.516,4.688c0.063,0.703,0.125,1.328,0.172,1.813c0.016,0.25,0.031,0.453,0.047,0.594v0.172v0.047v0.938l2,8.813c-2.875,3.125-5.344,6.609-7.266,10.453c-2.656,5.328-4.25,11.328-4.25,17.703c0,2.813,0.313,5.703,0.969,8.594l0,0c1.578,6.969,3.641,13.063,6.109,18.359c3.297,7.047,7.344,12.703,11.859,17.125c-20.203,26.953-3.781,60.109-3.563,77.016c0.406,32.719-18.063,42.125-19.469,53.25c-0.328,0.156-0.656,0.266-0.984,0.406c-8.266,3.297-16.641,7.047-24.625,11.75c-5.969,3.531-11.75,7.594-17.031,12.453c-7.938,7.266-14.781,16.313-19.516,27.516c-4.75,11.219-7.375,24.5-7.359,40.172c0,2.203,0.453,4.328,1.219,6.266c0.719,1.828,1.703,3.5,2.844,5.094c2.188,2.969,5,5.609,8.453,8.172c6.031,4.453,14.078,8.641,24.469,12.563c15.594,5.875,36.5,11.156,63.516,15C182.953,509.594,216.078,512,256,512c34.609,0,64.109-1.797,88.953-4.781c18.625-2.234,34.625-5.125,48.219-8.453c10.203-2.484,19.031-5.203,26.625-8.078c5.672-2.156,10.656-4.406,14.984-6.703c3.25-1.734,6.125-3.516,8.672-5.344c3.797-2.75,6.859-5.594,9.188-8.813c1.156-1.609,2.109-3.328,2.813-5.188s1.125-3.875,1.109-5.969C456.563,447.938,455.344,438.344,453.047,429.766z M146.328,196.938h-0.016c-0.375-1.688-0.547-3.328-0.547-4.906c0-3.578,0.875-6.984,2.484-10.234c1.344-2.688,3.234-5.234,5.5-7.547c3.844,5.813,7.016,10.406,8.172,11.563c3.766,3.75,4.297-5.109,2.5-15.063c-3.281-18.297,5.594-10.016,28.172-53.906c45.125,10.031,124.016-37.938,124.016-37.938s0.938,21.891,15.984,41.953C346.875,139.891,355,184.563,355,184.563s1.953-3.688,4.828-8.625c1.734,2.031,3.172,4.219,4.234,6.484c1.422,3.063,2.188,6.25,2.188,9.578c0,1.609-0.172,3.25-0.563,4.938c-1.344,5.953-3.047,10.875-4.953,14.953c-2.875,6.109-6.172,10.328-9.625,13.422s-7.125,5.094-10.953,6.5l-3.703,1.344l-1.297,3.719c-4.016,11.313-7.922,20.406-11.844,27.703s-7.828,12.766-11.875,17.047l-1.609,1.703l-0.484,2.266c-1.828,8.344-3.641,17.563-3.625,28.469c0,3.375,0.156,6.875,0.547,10.578c0.453,4.328,1.438,8.391,2.938,12.141c0.063,0.188,0.141,0.344,0.203,0.531L258.609,364l-56.266-26.109c1.734-4.047,2.906-8.484,3.406-13.25v-0.016c0.375-3.688,0.547-7.188,0.547-10.563c0-10.906-1.797-20.156-3.625-28.5l-0.5-2.25l-1.594-1.688c-4.047-4.297-7.969-9.766-11.875-17.063c-3.922-7.281-7.828-16.375-11.828-27.688l-1.328-3.688l-3.672-1.375c-2.563-0.922-5.047-2.141-7.438-3.75c-3.609-2.422-7.016-5.719-10.156-10.656C151.156,212.484,148.344,205.875,146.328,196.938z M276.484,367.844l38.828-20.422c1.078,1.375,2.219,2.703,3.422,3.938c2.578,2.641,5.391,4.953,8.391,7.047l-50.063,78.172l-5.563-38.375l14.188-15.047L276.484,367.844z M244.219,398.203l-5.25,36.125l-54.766-75.453c1.391-.953,2.75-1.938,4.047-2.969c2.922-2.344,5.641-4.984,8.016-7.938l42.922,19.922l-9.156,15.266L244.219,398.203z M439.422,459.531c-.563.938-1.875,2.5-4.078,4.281c-1.922,1.563-4.516,3.281-7.781,5.063c-5.703,3.125-13.453,6.391-23.297,9.469c-14.75,4.656-34.219,8.906-58.781,11.969-24.578,3.063-54.25,4.969-89.484,4.969c-34.031,0-62.891-1.766-86.953-4.656-18.063-2.172-33.422-4.969-46.25-8.094-9.625-2.344-17.828-4.891-24.656-7.484-5.125-1.938-9.469-3.906-13.047-5.813-2.688-1.438-4.938-2.859-6.766-4.172-2.766-1.969-4.516-3.75-5.375-4.984-.438-.609-.656-1.047-.75-1.297-.031-.094-.047-.141-.047-.172c0-9.359,1.047-17.359,2.891-24.328c1.609-6.094,3.828-11.359,6.516-16.047c4.719-8.172,10.906-14.594,18.266-20.016c5.5-4.063,11.641-7.547,18.172-10.656c9.781-4.641,20.375-8.438,30.781-12.266c8.75-3.234,17.359-6.484,25.266-10.5L260.578,484l76.609-119.594c3.828,1.969,7.813,3.766,11.922,5.469c10.266,4.219,21.219,7.859,31.781,12.047c7.938,3.141,15.641,6.563,22.641,10.641c5.266,3.063,10.141,6.484,14.484,10.391c6.5,5.891,11.844,12.875,15.672,21.797c3.828,8.938,6.141,19.906,6.156,33.875C439.828,458.703,439.734,459.031,439.422,459.531z"/>
                            <rect x="318.625" y="449.188" width="66.875" height="11.719" fill="#F4C447"/>
                        </g>
                    </svg>

                    <span>Dentists</span>
                </a>

                <!-- MY APPOINTMENTS -->
                <a href="{{ route('appointments.index') }}"
                   class="nav-link appointments-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}"
                   @if(request()->routeIs('appointments.*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4"/>
                        <path d="M17 3v4"/>
                        <path d="M3 9h18"/>
                        <path d="M12 17.2s-4.1-2.4-4.1-5.1a2.2 2.2 0 0 1 4.1-1.1 2.2 2.2 0 0 1 4.1 1.1c0 2.7-4.1 5.1-4.1 5.1Z"/>
                    </svg>
                    <span>My Appointments</span>
                </a>

                <!-- ABOUT US -->
                <a href="{{ route('about') }}"
                   class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                   @if(request()->routeIs('about')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 11v5"/>
                        <path d="M12 7.5h.01"/>
                    </svg>
                    <span>About Us</span>
                </a>

            </nav>
        </div>

        <!-- PROFILE -->
        <div class="sidebar-bottom">
            <a href="{{ route('profile.edit') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               @if(request()->routeIs('profile.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                </svg>
                <span>Profile</span>
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="header-brand">
                <h2 class="dentacare-brand">
                    <span class="denta-gold">Denta</span><span class="care-green">Care</span>
                </h2>
                <p>Your smile, our priority.</p>
            </div>

            @auth
                <div class="header-right">
                    <div class="header-greeting">
                        <strong>Hello, {{ Auth::user()->name }}</strong>
                        <span>Welcome back!</span>
                    </div>

                    <!-- CLIENT NOTIFICATION BELL -->
                    <x-client-notification-bell />

                    <!-- PROFILE DROPDOWN -->
                    <div class="dropdown-container"
                         x-data="{ open: false }"
                         @click.outside="open = false"
                         @keydown.escape.window="open = false">

                        <button type="button"
                                class="profile-btn"
                                @click="open = !open"
                                :aria-expanded="open.toString()"
                                aria-label="Open profile menu">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </button>

                        <div class="dropdown-menu"
                             x-show="open"
                             x-transition.origin.top.right
                             style="display: none;">

                            <div class="dropdown-user-info">
                                <div class="dropdown-user-name">
                                    {{ Auth::user()->name }}
                                </div>
                                <div class="dropdown-user-email">
                                    {{ Auth::user()->email }}
                                </div>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="dropdown-item">
                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                                </svg>
                                Profile Settings
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="dropdown-item logout-item">
                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.8"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">
                                        <path d="M10 17l5-5-5-5"/>
                                        <path d="M15 12H3"/>
                                        <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/>
                                    </svg>
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </header>

        <!-- PAGE CONTENT -->
        <main>
            {{ $slot }}
        </main>

    </div>

</body>
</html>