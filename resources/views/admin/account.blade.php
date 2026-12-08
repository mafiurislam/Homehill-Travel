@extends('layouts.admin')

@section('title', 'Admin Account & Credentials')
@section('page_title', 'Admin Login ID & Password')
@section('page_subtitle', 'Manage your dashboard username, display name, email & password')

@section('content')

    <div style="max-width:720px">
        <form method="POST" action="{{ route('admin.account.update') }}">
            @csrf

            <div class="adm-section-card">
                <div class="adm-section-header accent-violet">
                    <div class="adm-section-title-wrap">
                        <span class="adm-nav-ico ico-violet">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <div>
                            <h3 class="adm-section-title">Admin Credentials</h3>
                            <p class="adm-section-desc">Update your login username or change your dashboard password</p>
                        </div>
                    </div>
                </div>
                <div class="adm-section-body">
                    <div class="adm-grid-2">
                        <div class="adm-field">
                            <label class="adm-label">Display Name *</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="adm-input">
                        </div>
                        <div class="adm-field">
                            <label class="adm-label">Login ID / Username *</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="adm-input">
                        </div>
                    </div>

                    <div class="adm-field mt-2">
                        <label class="adm-label">Admin Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="adm-input">
                    </div>

                    <div class="adm-subbox mt-4">
                        <div class="adm-subbox-title">Change Password (Optional)</div>
                        <div class="adm-grid-2">
                            <div class="adm-field">
                                <label class="adm-label">New Password</label>
                                <input type="password" name="new_password" placeholder="Leave blank to keep current" class="adm-input">
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" placeholder="Repeat new password" class="adm-input">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/></svg>
                            <span>Update Admin Account</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection
