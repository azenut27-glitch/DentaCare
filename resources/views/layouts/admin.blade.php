<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>DentaCare Admin | {{ $title ?? 'Admin Panel' }}</title>

    <!-- Google Fonts para tugma sa DentaCare branding -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        /* Sinisigurong kasama ang padding at border sa total width/height */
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
            background: #FCFAF4;
            color: #24352D;
            display: flex;
            flex-direction: column;
        }

        /* Top Navigation Bar para sa Admin lang */
        .admin-nav {
            background: #17382B;
            color: #FFFFFF;
            border-bottom: 2px solid #F7C447;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .admin-nav-inner {
            max-width: 1160px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #FFFFFF;
        }

        .admin-brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
        }

        .admin-brand-title span {
            color: #F7C447;
        }

        .admin-badge {
            font-size: 11px;
            font-weight: 700;
            background: rgba(247, 196, 71, 0.18);
            color: #F7C447;
            border: 1px solid rgba(247, 196, 71, 0.45);
            padding: 3px 9px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .admin-links {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Default state ng navigation links: walang permanenteng highlight */
        .admin-link {
            color: #EAF1EC;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 7px 12px;
            border-radius: 9px;
            background: transparent;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .admin-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #F7C447;
        }

        /* Active highlight state: lalabas lang sa tab na kasalukuyang aktibo */
        .admin-link.active {
            background: rgba(255, 255, 255, 0.14);
            color: #F7C447;
        }

        /* Wrapper para sa Admin Profile Dropdown sa upper right */
        .admin-dropdown {
            position: relative;
        }

        /* Clickable profile trigger button sa header */
        .admin-nav-profile {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 4px 11px 4px 5px;
            border-radius: 999px;
            color: #FFFFFF;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .admin-nav-profile:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(247, 196, 71, 0.5);
        }

        .admin-nav-avatar {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            object-fit: cover;
            background: #F7C447;
            color: #17291F;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .dropdown-caret {
            font-size: 10px;
            opacity: 0.85;
            margin-left: 2px;
        }

        /* Dropdown menu na nakatago by default at lalabas kapag na-click ang profile badge */
        .admin-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            min-width: 195px;
            background: #FFFFFF;
            color: #24352D;
            border: 1px solid #E7E9E1;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(23, 56, 43, 0.18);
            padding: 6px;
            z-index: 40;
        }

        .admin-dropdown.open .admin-dropdown-menu {
            display: block;
        }

        .admin-dropdown-header {
            padding: 8px 10px;
            border-bottom: 1px solid #F1F3EE;
            margin-bottom: 4px;
        }

        .admin-dropdown-header strong {
            display: block;
            font-size: 12px;
            color: #17382B;
        }

        .admin-dropdown-header span {
            display: block;
            font-size: 11px;
            color: #77847C;
            word-break: break-all;
        }

        .dropdown-item {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            border: none;
            text-align: left;
            text-decoration: none;
            color: #24352D;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .dropdown-item:hover,
        .dropdown-item.active-item {
            background: #FCFAF4;
            color: #17382B;
        }

        .dropdown-item.logout-item {
            color: #B83E3E;
            margin-top: 2px;
            border-top: 1px solid #F1F3EE;
            border-radius: 0 0 8px 8px;
            padding-top: 10px;
        }

        .dropdown-item.logout-item:hover {
            background: #FFF4F2;
        }

        .admin-main {
            flex: 1;
            width: 100%;
        }
    </style>
</head>
<body>

    @php
        // Kinukuha ang details ng kasalukuyang naka-login na admin
        $adminUser = auth()->user();
        $adminName = $adminUser->name ?? 'Admin';
        $adminEmail = $adminUser->email ?? '';
        $adminInitial = strtoupper(mb_substr(trim($adminName), 0, 1));
    @endphp

    <!-- ADMIN HEADER: Ang active highlight ay lilipat base sa kasalukuyang active page/section -->
    <nav class="admin-nav" aria-label="Admin Navigation">
        <div class="admin-nav-inner">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                <span class="admin-brand-title">Denta<span>Care</span></span>
                <span class="admin-badge">Admin</span>
            </a>

            <div class="admin-links">
                <!-- Pangunahing Admin Panel view: magha-highlight lang kapag nasa Admin Panel view (at wala sa #booked-appointments) -->
                <a href="{{ route('admin.dashboard') }}"
                   id="navAdminPanel"
                   class="admin-link">
                    Admin Panel
                </a>

                <!-- Appointments link: magha-highlight lang kapag pinindot o nasa #booked-appointments section -->
                <a href="{{ route('admin.dashboard') }}#booked-appointments"
                   id="navAppointments"
                   class="admin-link">
                    Appointments
                </a>

                <!-- ADMIN PROFILE DROPDOWN: Naglalaman ng dedicated Admin Profile settings at Log Out -->
                <div class="admin-dropdown" id="adminProfileDropdown">
                    <button type="button"
                            class="admin-nav-profile"
                            id="adminProfileToggle"
                            aria-expanded="false"
                            aria-haspopup="true">
                        @if(!empty($adminUser->avatar))
                            <img src="{{ asset('storage/' . $adminUser->avatar) }}" alt="{{ $adminName }}" class="admin-nav-avatar">
                        @elseif(!empty($adminUser->profile_photo_path))
                            <img src="{{ asset('storage/' . $adminUser->profile_photo_path) }}" alt="{{ $adminName }}" class="admin-nav-avatar">
                        @else
                            <span class="admin-nav-avatar">{{ $adminInitial }}</span>
                        @endif
                        <span>{{ $adminName }}</span>
                        <span class="dropdown-caret" aria-hidden="true">▾</span>
                    </button>

                    <div class="admin-dropdown-menu" role="menu">
                        <div class="admin-dropdown-header">
                            <strong>{{ $adminName }}</strong>
                            @if($adminEmail)
                                <span>{{ $adminEmail }}</span>
                            @endif
                        </div>

                        <!-- Link papunta sa hiwalay na Admin Profile settings (`/admin/profile`) -->
                        <a href="{{ route('admin.profile.edit') }}"
                           class="dropdown-item {{ request()->routeIs('admin.profile.*') ? 'active-item' : '' }}"
                           role="menuitem">
                            <span>Profile</span>
                        </a>

                        <!-- Log Out action sa loob ng dropdown -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout-item" role="menuitem">
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dito papasok ang nilalaman ng `admin/dashboard.blade.php` o `admin/profile.blade.php` -->
    <main class="admin-main">
        @yield('content')
    </main>

    <script>
        (function () {
            // 1. Admin Profile Dropdown toggle
            const dropdown = document.getElementById('adminProfileDropdown');
            const toggle = document.getElementById('adminProfileToggle');

            if (dropdown && toggle) {
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = dropdown.classList.toggle('open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });

                document.addEventListener('click', function (e) {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.remove('open');
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            // 2. Dynamic Active Highlight para sa Admin Panel at Appointments
            const navAdminPanel = document.getElementById('navAdminPanel');
            const navAppointments = document.getElementById('navAppointments');
            const isAdminDashboardRoute = {{ request()->routeIs('admin.dashboard') ? 'true' : 'false' }};

            function updateActiveNav() {
                if (!navAdminPanel || !navAppointments) return;

                // Alisin muna ang highlight sa parehong link
                navAdminPanel.classList.remove('active');
                navAppointments.classList.remove('active');

                if (!isAdminDashboardRoute) {
                    return;
                }

                // Kapag nasa #booked-appointments ang URL hash, ang Appointments ang naka-highlight
                if (window.location.hash === '#booked-appointments') {
                    navAppointments.classList.add('active');
                } else {
                    // Kapag nasa main Admin Panel page, ang Admin Panel lang ang naka-highlight
                    navAdminPanel.classList.add('active');
                }
            }

            // I-update agad pagka-load at tuwing magbabago ang hash o pinindot ang links
            updateActiveNav();
            window.addEventListener('hashchange', updateActiveNav);

            if (navAdminPanel) {
                navAdminPanel.addEventListener('click', function () {
                    if (window.location.hash === '#booked-appointments') {
                        history.replaceState(null, '', window.location.pathname);
                    }
                    updateActiveNav();
                });
            }

            if (navAppointments) {
                navAppointments.addEventListener('click', function () {
                    navAdminPanel.classList.remove('active');
                    navAppointments.classList.add('active');
                });
            }
        })();
    </script>

</body>
</html>