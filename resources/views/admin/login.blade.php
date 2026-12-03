<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — DIVINGEMS</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        body.login-body {
            background-color: #121212;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background-color: #1A1A1A;
            border: 1px solid #2F2F2F;
            border-radius: 8px;
            width: 100%;
            max-width: 420px;
            padding: 40px 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
            text-align: center;
        }
    </style>
</head>
<body class="login-body">

    <div class="login-card">
        <!-- Brand Logo Header -->
        <div style="margin-bottom: 24px;">
            <svg width="48" height="48" viewBox="0 0 100 100" fill="none" stroke="#D4AF37" style="margin-bottom: 8px;">
                <circle cx="50" cy="50" r="16" stroke="#D4AF37" stroke-width="2.5" />
                <path d="M50 8 V24 M50 76 V92 M8 50 H24 M76 50 H92" stroke="#D4AF37" stroke-width="2.5" stroke-linecap="round" />
                <path d="M20.3 20.3 L31.6 31.6 M68.4 68.4 L79.7 79.7 M20.3 79.7 L31.6 68.4 M68.4 31.6 L79.7 20.3" stroke="#D4AF37" stroke-width="2.5" stroke-linecap="round" />
                <polygon points="50,38 60,50 50,62 40,50" fill="#D4AF37" opacity="0.6"/>
            </svg>
            <div style="font-family: 'Cinzel', serif; font-size: 1.4rem; letter-spacing: 0.1em; color: #FFFFFF; font-weight: 600;">DIVINGEMS</div>
            <div style="font-size: 0.7rem; letter-spacing: 0.25em; color: #9C8255; text-transform: uppercase;">ADMIN PORTAL</div>
        </div>

        @if(session('error'))
            <div style="background-color: #381A1A; border: 1px solid #662B2B; color: #FCA5A5; padding: 10px; border-radius: 4px; font-size: 0.85rem; margin-bottom: 20px; text-align: left;">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div style="background-color: #1A3822; border: 1px solid #2B663B; color: #A7F3D0; padding: 10px; border-radius: 4px; font-size: 0.85rem; margin-bottom: 20px; text-align: left;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST" style="text-align: left;">
            @csrf
            <div class="admin-form-group">
                <label class="admin-label" style="color: #CBC4B5;">Email Address</label>
                <input type="email" name="email" value="{{ old('email', 'admin@divingems.com') }}" class="admin-input" style="background-color: #242424; border-color: #383838; color: #FFFFFF;" required autofocus>
            </div>

            <div class="admin-form-group">
                <label class="admin-label" style="color: #CBC4B5;">Password</label>
                <input type="password" name="password" value="AdminPassword123!" class="admin-input" style="background-color: #242424; border-color: #383838; color: #FFFFFF;" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; font-size: 0.85rem; color: #9E9689;">
                <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                    <input type="checkbox" name="remember" checked>
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" style="color: #D4AF37; text-decoration: underline;">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px; font-size: 0.95rem;">
                Sign In to Admin Panel →
            </button>
        </form>

        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #282828; font-size: 0.78rem; color: #78716C;">
            Demo Credentials: <code style="color: #D4AF37;">admin@divingems.com</code> / <code style="color: #D4AF37;">AdminPassword123!</code>
        </div>
    </div>

</body>
</html>
