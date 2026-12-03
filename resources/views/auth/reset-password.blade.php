@extends('layouts.app')

@section('title', 'Reset Password — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 60px 0 90px;">
        <div style="max-width: 470px; margin: 0 auto; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 38px 34px; box-shadow: 0 10px 30px rgba(28, 25, 23, 0.06);">
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="font-size: 0.74rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--color-gold); font-weight: 600;">Security Verification</span>
                <h1 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 500; margin-top: 6px;">Create New Password</h1>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary); margin-top: 6px;">
                    Choose a strong new password for your DIVINGEMS account.
                </p>
            </div>

            @if($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.84rem; margin-bottom: 18px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label">Registered Mobile or Email *</label>
                    <input type="text" name="email" value="{{ old('email', $email) }}" class="form-input" required style="background: #FFFFFF;">
                </div>

                <div class="form-group">
                    <label class="form-label">New Password * (min 8 characters)</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="resetPass" class="form-input" placeholder="Enter new password" required minlength="8" autofocus style="background: #FFFFFF; padding-right: 42px;">
                        <button type="button" onclick="toggleResetPass('resetPass', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 0.85rem; color: #78716C;">👁</button>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 22px;">
                    <label class="form-label">Confirm New Password *</label>
                    <div style="position: relative;">
                        <input type="password" name="password_confirmation" id="resetPassConfirm" class="form-input" placeholder="Confirm new password" required minlength="8" style="background: #FFFFFF; padding-right: 42px;">
                        <button type="button" onclick="toggleResetPass('resetPassConfirm', this)" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 0.85rem; color: #78716C;">👁</button>
                    </div>
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 13px; font-size: 0.95rem;">
                    Update Password & Sign In →
                </button>
            </form>
        </div>
    </section>

    <script>
        function toggleResetPass(id, btn) {
            const el = document.getElementById(id);
            if (!el) return;
            el.type = el.type === 'password' ? 'text' : 'password';
            btn.textContent = el.type === 'password' ? '👁' : '🙈';
        }
    </script>

@endsection
