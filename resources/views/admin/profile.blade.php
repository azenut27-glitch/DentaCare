@extends('layouts.admin')

@section('content')
    @php
        $adminName = $user->name ?? 'Admin';
        $adminEmail = $user->email ?? '';
        $adminInitial = strtoupper(mb_substr(trim($adminName), 0, 1));
    @endphp

    <div style="max-width: 820px; margin: 0 auto; padding: 24px 16px;">

        <!-- Header ng Admin Profile Settings -->
        <div style="margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 24px; font-weight: 700; color: #17382B; margin-bottom: 4px;">
                    Admin Profile Settings
                </h1>
                <p style="font-size: 13px; color: #77847C;">
                    Manage your admin account details inside the DentaCare Admin Panel.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               style="background: #FFFFFF; color: #17382B; border: 1px solid #E7E9E1; padding: 8px 14px; border-radius: 10px; text-decoration: none; font-size: 13px; font-weight: 700;">
                Back to Admin Panel
            </a>
        </div>

        <!-- Confirmation message kapag na-update ang profile -->
        @if (session('status') === 'profile-updated')
            <div style="background: #EAF1EC; color: #17382B; border: 1px solid #244C3B; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; font-weight: 600;">
                Admin profile updated.
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #FFF4F2; color: #B83E3E; border: 1px solid #F4D8D3; padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 13px;">
                <ul style="margin-left: 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Admin Profile Card -->
        <div style="background: #FFFFFF; border: 1px solid #E7E9E1; border-radius: 16px; padding: 24px;">
            <div style="display: flex; align-items: center; gap: 14px; padding-bottom: 18px; margin-bottom: 20px; border-bottom: 1px solid #F1F3EE;">
                @if(!empty($user->avatar))
                    <img src="{{ asset('storage/' . $user->avatar) }}"
                         alt="{{ $adminName }}"
                         style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #F7C447;">
                @elseif(!empty($user->profile_photo_path))
                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}"
                         alt="{{ $adminName }}"
                         style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 2px solid #F7C447;">
                @else
                    <div aria-hidden="true"
                         style="width: 56px; height: 56px; border-radius: 50%; background: #FFF3CC; color: #17382B; border: 2px solid #F7C447; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700;">
                        {{ $adminInitial }}
                    </div>
                @endif

                <div>
                    <div style="font-size: 16px; font-weight: 700; color: #17382B;">{{ $adminName }}</div>
                    <div style="font-size: 12px; color: #77847C;">Role: {{ strtoupper($user->role ?? 'admin') }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 14px;">
                    <label for="admin_name" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                        Admin Name
                    </label>
                    <input id="admin_name"
                           type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                </div>

                <div style="margin-bottom: 18px;">
                    <label for="admin_email" style="display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                        Email Address
                    </label>
                    <input id="admin_email"
                           type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           style="width: 100%; padding: 10px 12px; border: 1px solid #E7E9E1; border-radius: 10px; font-size: 13px;">
                </div>

                <button type="submit"
                        style="background: #244C3B; color: #FFFFFF; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; cursor: pointer;">
                    Save Profile Changes
                </button>
            </form>
        </div>

    </div>
@endsection