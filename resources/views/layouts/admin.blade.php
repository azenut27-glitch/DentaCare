<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DentaCare — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin: 0; font-family: 'Poppins', sans-serif; background: #F6F5EE; color: #17382B;">
    @php
        $headerUser = auth()->user();
        $headerName =$headerUser->name ?? 'robert';
        $headerInitial = strtoupper(mb_substr(trim($headerName), 0, 1));
    @endphp

    <header style="background: #17382B; color: #FFFFFF; padding: 12px 28px; border-bottom: 1px solid rgba(247, 196, 71, 0.25);">
        <div style="max-width: 1240px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 18px; flex-wrap: wrap;">
            <a href="{{ route('admin.dashboard') }}"
               style="display: inline-flex; align-items: center; gap: 10px; text-decoration: none;">
                <span style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #F7C447;">
                    DentaCare
                </span>
                <span style="background: #244C3B; color: #E5E7EB; font-size: 11px; font-weight: 700; letter-spacing: 0.6px; padding: 3px 9px; border-radius: 999px; text-transform: uppercase;">
                    ADMIN
                </span>
            </a>

            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <button type="button"
                        data-admin-target="dc-sec-overview"
                        data-nav-tab
                        style="background: transparent; color: rgba(255, 255, 255, 0.92); border: none; padding: 7px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; cursor: pointer;">
                    Overview
                </button>

                <button type="button"
                        data-admin-target="dc-sec-add-both"
                        data-nav-tab
                        style="background: transparent; color: rgba(255, 255, 255, 0.92); border: none; padding: 7px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; cursor: pointer;">
                    Add Dentist &amp; Service
                </button>

                <button type="button"
                        data-admin-target="dc-sec-active-both"
                        data-nav-tab
                        style="background: transparent; color: rgba(255, 255, 255, 0.92); border: none; padding: 7px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; cursor: pointer;">
                    Active Roster
                </button>

                <button type="button"
                        data-admin-target="dc-sec-archives-both"
                        data-nav-tab
                        style="background: transparent; color: rgba(255, 255, 255, 0.92); border: none; padding: 7px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; cursor: pointer;">
                    Archives
                </button>

                <div style="position: relative;" id="dcHeaderApptWrap">
                    <button type="button"
                            id="dcHeaderApptBtn"
                            style="background: transparent; color: rgba(255, 255, 255, 0.92); border: none; padding: 7px 12px; border-radius: 999px; font-size: 13px; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                        <span>Appointments</span>
                        <span aria-hidden="true">&#9662;</span>
                    </button>
                    <div id="dcHeaderApptMenu"
                         style="display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 220px; background: #FFFFFF; color: #17382B; border: 1px solid #E4E7DE; border-radius: 12px; box-shadow: 0 14px 30px rgba(23, 56, 43, 0.16); padding: 6px; z-index: 120;">
                        <button type="button"
                                data-admin-target="dc-sec-appt-pending"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: #17382B; cursor: pointer;">
                            Pending
                        </button>
                        <button type="button"
                                data-admin-target="dc-sec-appt-cancel-req"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: #17382B; cursor: pointer;">
                            Cancellation Requests
                        </button>
                        <button type="button"
                                data-admin-target="dc-sec-appt-ongoing"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: #17382B; cursor: pointer;">
                            Approved / On Going
                        </button>
                        <button type="button"
                                data-admin-target="dc-sec-appt-done"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: #17382B; cursor: pointer;">
                            Done
                        </button>
                        <button type="button"
                                data-admin-target="dc-sec-appt-archived"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; color: #17382B; cursor: pointer;">
                            Archived
                        </button>
                    </div>
                </div>

                <div style="position: relative; margin-left: 4px;" id="dcHeaderProfileWrap">
                    <button type="button"
                            id="dcHeaderProfileBtn"
                            style="background: #244C3B; color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.14); padding: 5px 12px 5px 6px; border-radius: 999px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                        <span style="width: 26px; height: 26px; border-radius: 50%; background: #F7C447; color: #17291F; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">
                            {{ $headerInitial }}
                        </span>
                        <span>{{ $headerName }}</span>
                        <span aria-hidden="true">&#9662;</span>
                    </button>
                    <div id="dcHeaderProfileMenu"
                         style="display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 190px; background: #FFFFFF; color: #17382B; border: 1px solid #E4E7DE; border-radius: 12px; box-shadow: 0 14px 30px rgba(23, 56, 43, 0.16); padding: 6px; z-index: 120;">
                        <button type="button"
                                data-admin-target="dc-sec-profile"
                                style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; font-weight: 500; color: #17382B; cursor: pointer;">
                            Profile Settings
                        </button>
                        @if(\Illuminate\Support\Facades\Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        style="width: 100%; text-align: left; background: transparent; border: none; padding: 9px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; color: #B83E3E; cursor: pointer;">
                                    Log Out
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const apptBtn = document.getElementById('dcHeaderApptBtn');
            const apptMenu = document.getElementById('dcHeaderApptMenu');
            const profBtn = document.getElementById('dcHeaderProfileBtn');
            const profMenu = document.getElementById('dcHeaderProfileMenu');

            if (apptBtn && apptMenu) {
                apptBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    apptMenu.style.display = apptMenu.style.display === 'block' ? 'none' : 'block';
                    if (profMenu) profMenu.style.display = 'none';
                });
            }

            if (profBtn && profMenu) {
                profBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    profMenu.style.display = profMenu.style.display === 'block' ? 'none' : 'block';
                    if (apptMenu) apptMenu.style.display = 'none';
                });
            }

            document.addEventListener('click', function (e) {
                if (apptMenu && !apptMenu.contains(e.target) && e.target !== apptBtn) {
                    apptMenu.style.display = 'none';
                }
                if (profMenu && !profMenu.contains(e.target) && e.target !== profBtn) {
                    profMenu.style.display = 'none';
                }
            });

            const triggers = document.querySelectorAll('[data-admin-target]');
            const sections = document.querySelectorAll('.dc-admin-section');
            const navTabs = document.querySelectorAll('[data-nav-tab]');

            function activateSection(targetId) {
                if (!targetId || !sections.length) return false;

                let found = false;
                sections.forEach(function (sec) {
                    const match = sec.id === targetId;
                    sec.classList.toggle('is-active', match);
                    sec.style.display = match ? 'block' : 'none';
                    if (match) found = true;
                });

                navTabs.forEach(function (tab) {
                    const isCurrent = tab.getAttribute('data-admin-target') === targetId;
                    tab.style.background = isCurrent ? '#F7C447' : 'transparent';
                    tab.style.color = isCurrent ? '#17291F' : 'rgba(255, 255, 255, 0.92)';
                    tab.style.fontWeight = isCurrent ? '700' : '500';
                });

                if (apptBtn) {
                    const isApptSec = targetId.indexOf('dc-sec-appt-') === 0;
                    apptBtn.style.background = isApptSec ? '#F7C447' : 'transparent';
                    apptBtn.style.color = isApptSec ? '#17291F' : 'rgba(255, 255, 255, 0.92)';
                    apptBtn.style.fontWeight = isApptSec ? '700' : '500';
                }

                if (found && apptMenu) apptMenu.style.display = 'none';
                if (found && profMenu) profMenu.style.display = 'none';

                return found;
            }

            triggers.forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('data-admin-target');
                    if (activateSection(targetId)) {
                        e.preventDefault();
                    }
                });
            });

            if (sections.length) {
                const activeSec = document.querySelector('.dc-admin-section.is-active') || document.getElementById('dc-sec-overview') || sections[0];
                if (activeSec && activeSec.id) {
                    activateSection(activeSec.id);
                }
            }
        });
    </script>
</body>
</html>