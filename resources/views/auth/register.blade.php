@extends('layouts.app')

@section('title', 'Quick Registration — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 50px 0 80px;">
        <div style="max-width: 480px; margin: 0 auto; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 38px 34px; box-shadow: 0 10px 30px rgba(28, 25, 23, 0.06);">
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="font-size: 0.74rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--color-gold); font-weight: 600;">Instant Patron Access</span>
                <h1 style="font-family: var(--font-serif); font-size: 2.25rem; font-weight: 500; margin-top: 6px;">Create Your Account</h1>
                <p style="font-size: 0.86rem; color: var(--color-text-secondary); margin-top: 6px;">
                    Quick 10-second sign up — only your <strong>Mobile Number</strong> is needed now. You can add your full profile & multiple addresses inside your account anytime.
                </p>
            </div>

            @if($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.84rem; margin-bottom: 18px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Mobile Number * (10 Digits)</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" class="form-input" placeholder="e.g. 9820112345" required autofocus style="background: #FFFFFF; font-size: 1rem; letter-spacing: 0.04em;">
                </div>

                <div class="form-group">
                    <label class="form-label">Password * (min 6 characters)</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="regPassword" class="form-input" placeholder="Create a password" required minlength="6" style="background: #FFFFFF; padding-right: 42px;">
                        <button type="button" onclick="toggleRegPass('regPassword', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 0.85rem; color: #78716C;">👁</button>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="form-label">Confirm Password *</label>
                    <div style="position: relative;">
                        <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-input" placeholder="Re-enter password" required minlength="6" style="background: #FFFFFF; padding-right: 42px;">
                        <button type="button" onclick="toggleRegPass('regPasswordConfirm', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 0.85rem; color: #78716C;">👁</button>
                    </div>
                </div>

                <details style="margin-bottom: 20px; border: 1px dashed #DFD5C4; padding: 10px 14px; border-radius: 4px; background: rgba(255,255,255,0.5);">
                    <summary style="cursor: pointer; font-size: 0.82rem; font-weight: 600; color: var(--color-gold-dark);">
                        Optional: Add Name or Email now (can also be filled later in Account)
                    </summary>
                    <div style="margin-top: 12px;">
                        <div class="form-group">
                            <label class="form-label">Full Name (Optional)</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="e.g. Aarav Sharma" style="background: #FFFFFF;">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Email Address (Optional)</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="e.g. aarav@example.com" style="background: #FFFFFF;">
                        </div>
                    </div>
                </details>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 13px; font-size: 0.95rem;">
                    Create Account with Mobile →
                </button>
            </form>

            <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--border-card); text-align: center; font-size: 0.88rem; color: var(--color-text-secondary);">
                Already registered?
                <a href="{{ route('login') }}" style="color: var(--color-gold-dark); font-weight: 700; text-decoration: underline; margin-left: 4px;">
                    Sign In
                </a>
            </div>
        </div>
    </section>

    <script>
        function toggleRegPass(id, btn) {
            const el = document.getElementById(id);
            if (!el) return;
            el.type = el.type === 'password' ? 'text' : 'password';
            btn.textContent = el.type === 'password' ? '👁' : '🙈';
        }
    </script>

@endsection
