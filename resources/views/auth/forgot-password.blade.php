@extends('layouts.app')

@section('title', 'Forgot Password — DIVINGEMS.com')

@section('content')

    <section class="container-wide" style="padding: 60px 0 90px;">
        <div style="max-width: 470px; margin: 0 auto; background: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 38px 34px; box-shadow: 0 10px 30px rgba(28, 25, 23, 0.06);">
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="font-size: 0.74rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--color-gold); font-weight: 600;">Account Recovery</span>
                <h1 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 500; margin-top: 6px;">Forgot Your Password?</h1>
                <p style="font-size: 0.88rem; color: var(--color-text-secondary); margin-top: 6px;">
                    Enter your registered email address and we will send you a secure link to reset your password.
                </p>
            </div>

            @if(session('status'))
                <div style="background: #F0FDF4; border: 1px solid #BBF7D0; color: #166534; padding: 12px 14px; border-radius: 4px; font-size: 0.86rem; margin-bottom: 18px;">
                    ✓ {{ session('status') }}
                </div>
            @endif

            @if(session('dev_reset_url'))
                <div style="background: #FFFBEB; border: 1px solid #FCD34D; color: #92400E; padding: 14px; border-radius: 6px; font-size: 0.84rem; margin-bottom: 18px;">
                    <div style="font-weight: 700; margin-bottom: 6px;">🔑 Instant Password Reset Link (Local Mail Mode):</div>
                    <a href="{{ session('dev_reset_url') }}" class="btn-gold" style="width: 100%; justify-content: center; padding: 9px 14px; font-size: 0.85rem;">
                        Reset Password Now →
                    </a>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.84rem; margin-bottom: 18px;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label">Registered Mobile Number or Email Address *</label>
                    <input type="text" name="identifier" value="{{ old('identifier', old('email')) }}" class="form-input" placeholder="e.g. 9820112345 or aarav@example.com" required autofocus style="background: #FFFFFF;">
                </div>

                <button type="submit" class="btn-gold" style="width: 100%; justify-content: center; padding: 13px; font-size: 0.95rem;">
                    Send Password Reset Link →
                </button>
            </form>

            <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid var(--border-card); text-align: center; font-size: 0.88rem;">
                <a href="{{ route('login') }}" style="color: var(--color-gold-dark); font-weight: 600; text-decoration: underline;">
                    ← Back to Sign In
                </a>
            </div>
        </div>
    </section>

@endsection
