@extends('layouts.admin')

@section('content')
    @php
        // Kinukuha ang lahat ng natanggap na client emails mula sa controller
        $allEmails = is_array($clientEmails ?? null) ? $clientEmails : [];
        $activeFilter = request('status', 'all');

        // Binibilang ang total, unread, at read messages para sa filter tabs
        $totalCount = count($allEmails);
        $unreadCount = collect($allEmails)->where('is_read', false)->count();
        $readCount = collect($allEmails)->where('is_read', true)->count();

        // Sinasala ang listahan ayon sa napiling status filter (`all`, `unread`, o `read`)
        $emailsList = collect($allEmails)->filter(function ($item) use ($activeFilter) {
            $isUnread = empty($item['is_read']);

            if ($activeFilter === 'unread') {
                return $isUnread;
            }

            if ($activeFilter === 'read') {
                return !$isUnread;
            }

            return true;
        })->values()->all();
    @endphp

    <div style="font-family: 'Poppins', sans-serif; color: #17382B; background: #F6F5EE; min-height: 100vh; padding: 24px 20px 56px;">
        <div style="max-width: 1040px; margin: 0 auto;">

            <!-- HEADER AT NAVIGATION BACK TO ADMIN DASHBOARD -->
            <div style="background: #FFFFFF; border: 1px solid #E4E7DE; border-radius: 16px; padding: 22px 24px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                <div>
                    <h1 style="font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; color: #17382B; margin: 0 0 4px;">
                        Client Emails Inbox ({{ $unreadCount }} unread)
                    </h1>
                    <p style="font-size: 14px; color: #68736C; margin: 0;">
                        Messages and replies sent by clients from their notification bell.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   style="text-decoration: none; background: #FFF8E5; color: #17382B; border: 1.5px solid #F7C447; padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 700;">
                    Back to Admin Dashboard
                </a>
            </div>

            <!-- FILTER BUTTONS: ALL / UNREAD ONLY / READ ONLY -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px;">
                <a href="{{ route('admin.emails.index', ['status' => 'all']) }}"
                   style="text-decoration: none; padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 700; border: 1px solid {{ $activeFilter === 'all' ? '#244C3B' : '#E4E7DE' }}; background: {{ $activeFilter === 'all' ? '#244C3B' : '#FFFFFF' }}; color: {{ $activeFilter === 'all' ? '#FFFFFF' : '#17382B' }};">
                    All ({{ $totalCount }})
                </a>

                <a href="{{ route('admin.emails.index', ['status' => 'unread']) }}"
                   style="text-decoration: none; padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 700; border: 1px solid {{ $activeFilter === 'unread' ? '#F7C447' : '#E4E7DE' }}; background: {{ $activeFilter === 'unread' ? '#FFF8E5' : '#FFFFFF' }}; color: #17382B;">
                    Unread Only ({{ $unreadCount }})
                </a>

                <a href="{{ route('admin.emails.index', ['status' => 'read']) }}"
                   style="text-decoration: none; padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 700; border: 1px solid {{ $activeFilter === 'read' ? '#244C3B' : '#E4E7DE' }}; background: {{ $activeFilter === 'read' ? '#EAF1EC' : '#FFFFFF' }}; color: #17382B;">
                    Read Only ({{ $readCount }})
                </a>
            </div>

            <!-- SUCCESS ALERT MESSAGE -->
            @if(session('success'))
                <div style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- LISTAHAN NG MGA NATANGGAP NA CLIENT EMAILS -->
            @forelse($emailsList as $index => $mailItem)
                @php
                    $isUnread = empty($mailItem['is_read']);
                    $clientEmailAddr = $mailItem['client_email'] ?? '';
                    $rawSubject = $mailItem['subject'] ?? 'No Subject';
                    $replySubject = str_starts_with(strtolower($rawSubject), 're:') ? $rawSubject : 'Re: ' . $rawSubject;
                    $replyBoxId = 'quick-reply-' . ($mailItem['id'] ?? $index);
                @endphp
                <div style="background: {{ $isUnread ? '#FFFDF7' : '#FFFFFF' }}; border: 1px solid {{ $isUnread ? '#F7C447' : '#E4E7DE' }}; border-radius: 14px; padding: 20px; margin-bottom: 14px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.02);">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <strong style="font-size: 16px; color: #17382B;">
                            {{ $rawSubject }}
                        </strong>
                        <span style="font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: {{ $isUnread ? '#FFF3CC' : '#EAF1EC' }}; color: #17382B;">
                            {{ $isUnread ? 'Unread' : 'Read' }}
                        </span>
                    </div>

                    <div style="font-size: 13px; color: #68736C; margin-top: 6px;">
                        From: <strong>{{ $mailItem['client_name'] ?? 'Client' }}</strong>
                        @if($clientEmailAddr !== '')
                            ({{ $clientEmailAddr }})
                        @endif
                        @if(!empty($mailItem['sent_at']))
                            &bull; {{ $mailItem['sent_at'] }}
                        @endif
                    </div>

                    <div style="font-size: 14px; color: #17382B; margin-top: 12px; white-space: pre-line; line-height: 1.65;">
                        {{ $mailItem['message'] ?? '' }}
                    </div>

                    <!-- ACTIONS: QUICK REPLY, MARK AS READ, AT DELETE -->
                    <div style="display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; align-items: center;">
                        @if($clientEmailAddr !== '')
                            <button type="button"
                                    onclick="toggleQuickReply('{{ $replyBoxId }}')"
                                    style="background: #FFF8E5; color: #17382B; border: 1px solid #F7C447; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                Quick Reply
                            </button>
                        @endif

                        @if(!empty($mailItem['id']))
                            @if($isUnread)
                                <form method="POST" action="{{ route('admin.emails.read', $mailItem['id']) }}" style="margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            style="background: #244C3B; color: #FFFFFF; border: none; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        Mark as Read
                                    </button>
                                </form>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.emails.destroy', $mailItem['id']) }}"
                                  onsubmit="return confirm('Delete this client email?');"
                                  style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- QUICK REPLY FORM (PRE-FILLED EMAIL & SUBJECT) -->
                    @if($clientEmailAddr !== '')
                        <div id="{{ $replyBoxId }}"
                             style="display: none; margin-top: 16px; padding-top: 16px; border-top: 1px dashed #DFDDD3;">
                            <form method="POST" action="{{ route('admin.emails.send') }}">
                                @csrf
                                @if(!empty($mailItem['appointment_id']))
                                    <input type="hidden" name="appointment_id" value="{{ $mailItem['appointment_id'] }}">
                                @endif

                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 12px;">
                                    <div>
                                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #17382B;">
                                            Client Email
                                        </label>
                                        <input type="email"
                                               name="email"
                                               value="{{ $clientEmailAddr }}"
                                               required
                                               style="width: 100%; padding: 9px 12px; border: 1px solid #DFDDD3; border-radius: 8px; font-size: 13px; color: #17382B; background: #FCFAF4; box-sizing: border-box;">
                                    </div>

                                    <div>
                                        <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #17382B;">
                                            Subject
                                        </label>
                                        <input type="text"
                                               name="subject"
                                               value="{{ $replySubject }}"
                                               required
                                               style="width: 100%; padding: 9px 12px; border: 1px solid #DFDDD3; border-radius: 8px; font-size: 13px; color: #17382B; background: #FFFFFF; box-sizing: border-box;">
                                    </div>
                                </div>

                                <div style="margin-bottom: 12px;">
                                    <label style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 5px; color: #17382B;">
                                        Reply Message
                                    </label>
                                    <textarea name="body"
                                              rows="3"
                                              required
                                              placeholder="Write your reply to {{ $mailItem['client_name'] ?? 'the client' }}..."
                                              style="width: 100%; padding: 10px 12px; border: 1px solid #DFDDD3; border-radius: 8px; font-size: 13px; color: #17382B; background: #FFFFFF; resize: vertical; box-sizing: border-box;"></textarea>
                                </div>

                                <div style="display: flex; gap: 8px;">
                                    <button type="submit"
                                            style="background: #F7C447; color: #17291F; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        Send Reply
                                    </button>
                                    <button type="button"
                                            onclick="toggleQuickReply('{{ $replyBoxId }}')"
                                            style="background: #FFFFFF; color: #17382B; border: 1px solid #D7DCD4; padding: 8px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div style="background: #FFFFFF; border: 1px solid #E4E7DE; border-radius: 14px; padding: 28px; text-align: center; color: #68736C; font-size: 14px;">
                    No client emails match this filter.
                </div>
            @endforelse

        </div>
    </div>

    <script>
        function toggleQuickReply(boxId) {
            const box = document.getElementById(boxId);
            if (!box) return;
            box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
        }
    </script>
@endsection