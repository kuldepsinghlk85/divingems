@extends('layouts.app')

@section('title', 'Complete Cashfree Payment — DIVINGEMS.com')

@section('content')
    <section class="container-wide" style="padding: 60px 0 90px; text-align: center;">
        <div style="max-width: 560px; margin: 0 auto; background-color: var(--bg-card); border: 1px solid var(--border-card); border-radius: var(--radius-sm); padding: 36px;">
            <span style="font-size: 0.78rem; letter-spacing: 0.16em; text-transform: uppercase; color: #9C712C; font-weight: 700;">
                Cashfree Secure Checkout ({{ strtoupper($environment) }})
            </span>
            <h1 style="font-family: var(--font-serif); font-size: 2.2rem; font-weight: 400; margin: 8px 0 12px;">
                Order {{ $order->order_number }}
            </h1>
            <p style="font-size: 0.95rem; color: #57534E; margin-bottom: 20px;">
                Total Payable: <strong style="color: #7D561F; font-size: 1.2rem;">₹{{ number_format($order->total, 2) }}</strong>
            </p>

            @if(session('error'))
                <div style="background: #FEF2F2; border-left: 3px solid #B91C1C; color: #991B1B; padding: 10px 14px; border-radius: 4px; font-size: 0.86rem; margin-bottom: 18px; text-align: left;">
                    {{ session('error') }}
                </div>
            @endif

            <button type="button" id="cfPayBtn" onclick="launchCashfreeCheckout()" class="btn-gold" style="width: 100%; justify-content: center; padding: 14px; font-size: 1rem;">
                Pay ₹{{ number_format($order->total, 2) }} Securely with Cashfree →
            </button>

            <div style="margin-top: 14px; font-size: 0.78rem; color: #78716C;">
                Supports Visa, Mastercard, RuPay, UPI, NetBanking &amp; Wallets.
            </div>
        </div>
    </section>

    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    <script>
        function launchCashfreeCheckout() {
            const btn = document.getElementById('cfPayBtn');
            btn.disabled = true;
            btn.textContent = 'Opening Cashfree Checkout...';

            const cashfree = Cashfree({
                mode: "{{ $environment }}"
            });

            cashfree.checkout({
                paymentSessionId: "{{ $paymentSessionId }}",
                redirectTarget: "_self"
            }).then(function(result) {
                if (result.error) {
                    btn.disabled = false;
                    btn.textContent = 'Retry Cashfree Payment →';
                    alert(result.error.message || 'Payment could not be started.');
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(launchCashfreeCheckout, 400);
        });
    </script>
@endsection
