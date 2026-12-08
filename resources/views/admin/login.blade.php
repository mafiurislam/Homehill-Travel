@php
    $adminLogo = \App\Services\SiteContent::imageUrl('site_logo', 'images/logo.png');
    $brandName = $site['site_name'] ?? 'Hills Home Travels';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ $brandName }}</title>
    <link rel="icon" type="image/png" href="{{ $adminLogo }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
</head>
<body class="adm-login-body">

    <div class="adm-login-card">
        <div style="text-align:center;margin-bottom:26px">
            <a href="{{ route('home') }}" class="adm-login-logo-wrap">
                <img src="{{ $adminLogo }}" alt="{{ $brandName }}">
            </a>
            <span class="adm-badge badge-indigo" style="margin-bottom:10px">Admin CMS Studio</span>
            <h1 style="margin:6px 0 4px;font-size:24px;font-weight:800;color:#0f172a">Welcome Back</h1>
            <p class="text-xs text-muted" style="margin:0">Sign in to customize pages, upload images & manage tours</p>
        </div>

        @if(session('success'))
            <div class="adm-alert adm-alert-success" style="margin-bottom:16px">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="adm-alert adm-alert-error" style="margin-bottom:16px">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="adm-field">
                <label class="adm-label" for="username">Admin Login ID / Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter admin username"
                    class="adm-input"
                >
            </div>

            <div class="adm-field">
                <label class="adm-label" for="password">Password</label>
                <div class="adm-pass-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter password"
                        class="adm-input"
                        style="padding-right:44px"
                    >
                    <button type="button" class="adm-pass-toggle" onclick="togglePassword()" aria-label="Toggle password visibility">
                        <svg id="eyeIcon" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex-between" style="margin:14px 0 20px">
                <label style="display:flex;align-items:center;gap:7px;font-size:12.5px;color:#475569;cursor:pointer;font-weight:600">
                    <input type="checkbox" name="remember" checked style="width:16px;height:16px;accent-color:#6366f1">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('home') }}" style="font-size:12.5px;font-weight:700;color:#4f46e5">Back to Website &rarr;</a>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-full">
                <span>Sign In to Dashboard</span>
                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }
    </script>
</body>
</html>
