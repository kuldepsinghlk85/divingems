@extends('layouts.app')

@section('title', 'Sign In — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 55px 0 80px;">
        <div style="max-width: 470px; margin: 0 auto; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 38px 34px; box-shadow: 0 10px 30px rgba(28, 25, 23, 0.06);">
            <div style="text-align: center; margin-bottom: 26px;">
                <span style="font-size: 0.74rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--color-gold); font-weight: 600;">Patron Portal</span>
                <h1 style="font-family: var(--font-serif); font-size: 2.3rem; font-weight: 500; margin-top: 6px;">Sign In to DIVINGEMS</h1>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary); margin-top: 4px;">
                    Sign in using your <strong>Mobile Number</strong> or <strong>Email Address</strong>.
                </p>
            </div>

            @if($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.84rem; margin-bottom: 18px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Mobile Number or Email Address *</label>
                    <input type="text" name="login" value="{{ old('login', old('email')) }}" class="form-input" placeholder="e.g. 9820112345 or aarav@example.com" required autofocus style="background: #FFFFFF;">
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                        <label class="form-label" style="margin: 0;">Password *</label>
                        <a href="{{ route('password.request') }}" style="font-size: 0.8rem; color: var(--color-gold-dark); font-weight: 600; text-decoration: underline;">
                            Forgot Password?
                        </a>
                    </div>
                    <div style="position: relative;">
                        <input type="password" name="password" id="loginPassword" class="form-input" placeholder="Enter your password" required style="background: #FFFFFF; padding-right: 42px;">
                        <button type="button" onclick="togglePassVis('loginPassword', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 0.85rem; color: #78716C;" title="Show/Hide Password">👁</button>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin: 14px 0 22px; font-size: 0.86rem;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; color: var(--color-text-secondary);">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 13px; font-size: 0.95rem;">
                    Sign In →
                </button>
            </form>

            <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--border-card); text-align: center; font-size: 0.88rem; color: var(--color-text-secondary);">
                New to DIVINGEMS?
                <a href="{{ route('register') }}" style="color: var(--color-gold-dark); font-weight: 700; text-decoration: underline; margin-left: 4px;">
                    Quick Register with Mobile
                </a>
            </div>

            <div style="margin-top: 12px; text-align: center; font-size: 0.82rem;">
                <a href="{{ route('order.track') }}" style="color: #57534E; text-decoration: underline;">
                    📦 Track an Order & Submit Query →
                </a>
            </div>
        </div>
    </section>

    <script>
        function togglePassVis(id, btn) {
            const el = document.getElementById(id);
            if (!el) return;
            el.type = el.type === 'password' ? 'text' : 'password';
            btn.textContent = el.type === 'password' ? '👁' : '🙈';
        }
    </script>

@endsection
