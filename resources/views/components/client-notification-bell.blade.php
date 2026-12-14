@php
    $clientUser = auth()->user();
    $clientNotifications = $clientUser
        ? \App\Models\Notification::where('user_id', $clientUser->id)->latest()->take(15)->get()
        : collect();
    $unreadCount = $clientNotifications->where('is_read', false)->count();
@endphp

<style>
    .dc-client-bell-btn {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        background: var(--gold-light, #FFF8E5);
        color: var(--gold-dark, #D9A51D);
        border: 2px solid #F5E2A7;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dc-client-bell-btn:hover,
    .dc-client-bell-btn.is-open {
        background: var(--gold-soft, #FFF3CC);
        border-color: var(--gold, #F7C447);
        color: #C59114;
    }

    .dc-client-bell-btn svg {
        width: 21px;
        height: 21px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.9;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
</style>

<div style="position: relative; display: inline-block;" id="dcClientBellWrap">
    <button type="button"
            id="dcClientBellBtn"
            class="dc-client-bell-btn"
            aria-label="Notifications"
            aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>

        @if($unreadCount > 0)
            <span style="position: absolute; top: -4px; right: -4px; background: #DC4545; color: #FFFFFF; font-size: 11px; font-weight: 800; min-width: 19px; height: 19px; border-radius: 999px; padding: 0 5px; display: inline-flex; align-items: center; justify-content: center; border: 2px solid #FFFFFF;">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div id="dcClientBellMenu"
         style="display: none; position: absolute; right: 0; top: 54px; width: 330px; max-height: 460px; overflow-y: auto; background: #FFFFFF; color: #202938; border: 1px solid #E8EBF0; border-radius: 16px; box-shadow: 0 15px 40px rgba(15, 23, 42, 0.12); padding: 12px; z-index: 210;">
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 4px 6px 10px; border-bottom: 1px solid #E8EBF0;">
            <strong style="font-size: 13px; color: #244C3B;">Notifications</strong>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}" style="margin: 0;">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            style="background: transparent; border: none; color: #D9A51D; font-size: 12px; font-weight: 700; cursor: pointer;">
                        Mark all read
                    </button>
                </form>
            @endif
        </div>

        @forelse($clientNotifications as $notif)
            <div style="padding: 11px; margin-top: 8px; border-radius: 12px; background: {{ $notif->is_read ? '#F8F9FB' : '#FFF8E5' }}; border: 1px solid {{ $notif->is_read ? '#E8EBF0' : '#F5E2A7' }};">
                <div style="font-size: 13px; font-weight: 700; color: #244C3B;">{{ $notif->title }}</div>
                <div style="font-size: 12px; color: #475467; margin-top: 4px; line-height: 1.5;">{{ $notif->message }}</div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px; font-size: 11px; color: #7A8493;">
                    <span>{{ $notif->created_at->diffForHumans() }}</span>
                    @unless($notif->is_read)
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}" style="margin: 0;">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    style="background: #244C3B; color: #FFFFFF; border: none; padding: 4px 9px; border-radius: 7px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                Mark read
                            </button>
                        </form>
                    @endunless
                </div>
            </div>
        @empty
            <div style="padding: 16px 8px; text-align: center; font-size: 13px; color: #7A8493;">
                No notifications yet.
            </div>
        @endforelse

        <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #E8EBF0;">
            <div style="font-size: 12px; font-weight: 800; color: #244C3B; margin-bottom: 8px;">
                Email / Reply to Admin
            </div>

            <form method="POST" action="{{ route('notifications.reply-admin') }}" style="margin: 0;">
                @csrf
                <input type="text"
                       name="subject"
                       placeholder="Subject (e.g., Schedule question)"
                       required
                       style="width: 100%; padding: 8px 10px; margin-bottom: 8px; border: 1px solid #D9DEE7; border-radius: 9px; font-size: 12px; color: #202938;">

                <textarea name="message"
                          rows="3"
                          placeholder="Write your message to Admin..."
                          required
                          style="width: 100%; padding: 8px 10px; margin-bottom: 8px; border: 1px solid #D9DEE7; border-radius: 9px; font-size: 12px; color: #202938; resize: vertical;"></textarea>

                <button type="submit"
                        style="width: 100%; background: #F7C447; color: #001D3D; border: 1px solid #F7C447; padding: 8px 12px; border-radius: 9px; font-size: 12px; font-weight: 800; cursor: pointer;">
                    Send to Admin
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    (function () {
        const bellBtn = document.getElementById('dcClientBellBtn');
        const bellMenu = document.getElementById('dcClientBellMenu');

        if (bellBtn && bellMenu) {
            bellBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = bellMenu.style.display === 'block';
                bellMenu.style.display = isOpen ? 'none' : 'block';
                bellBtn.classList.toggle('is-open', !isOpen);
                bellBtn.setAttribute('aria-expanded', (!isOpen).toString());
            });
        }

        document.addEventListener('click', function (e) {
            if (bellMenu && bellBtn && !bellMenu.contains(e.target) && e.target !== bellBtn) {
                bellMenu.style.display = 'none';
                bellBtn.classList.remove('is-open');
                bellBtn.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>