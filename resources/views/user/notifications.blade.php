@extends('layouts.user')

@section('title', 'Notification Settings')
@section('page-title', 'Notification Settings')

@section('page-content')

<div class="notif-container">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert success-alert">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('notifications.settings.update') }}" class="notif-form">
        @csrf

        <div class="notif-card">
            <h2>Notification Preferences</h2>
            <p class="description">Choose how you want to receive notifications from the system.</p>

            <div class="notif-option">
                <label>
                    <input type="checkbox" name="email_notifications"
                        {{ $settings->email_notifications ? 'checked' : '' }}>
                    <span>Email Notifications</span>
                </label>
                <small>Receive updates and alerts via your email.</small>
            </div>

            <div class="notif-option">
                <label>
                    <input type="checkbox" name="sms_notifications"
                        {{ $settings->sms_notifications ? 'checked' : '' }}>
                    <span>SMS Notifications</span>
                </label>
                <small>Receive urgent alerts on your phone.</small>
            </div>

            <div class="notif-option">
                <label>
                    <input type="checkbox" name="app_notifications"
                        {{ $settings->app_notifications ? 'checked' : '' }}>
                    <span>App Notifications</span>
                </label>
                <small>Receive real-time alerts inside the app.</small>
            </div>

            <button type="submit" class="primary-btn">Save Changes</button>
        </div>

    </form>

</div>

{{-- PAGE STYLE --}}
<style>
    .notif-container {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .success-alert {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .notif-card {
        background: #f9fafb;
        padding: 25px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    h2 {
        margin-bottom: 10px;
        font-weight: 700;
        color: #111827;
    }

    .description {
        color: #6b7280;
        margin-bottom: 20px;
    }

    .notif-option {
        margin-bottom: 20px;
    }

    .notif-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }

    .notif-option small {
        color: #6b7280;
        margin-left: 28px;
        display: block;
    }

    input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .primary-btn {
        background-color: #2563eb;
        color: #fff;
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 10px;
    }

    .primary-btn:hover {
        background-color: #1d4ed8;
    }
</style>

@endsection
