@extends('layouts.app')

@section('title', 'My Order Queries & Support — DIVINGEMS.com')

@section('content')

    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <span>/</span>
            <strong>Order Queries</strong>
        </div>
    </div>

    <section class="container-wide" style="padding-bottom: 70px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1 class="section-heading-title" style="margin: 0; font-size: 2.2rem;">My Order Queries & Support</h1>
                <p style="color: var(--color-text-secondary); font-size: 0.9rem;">Raise questions about your delivery, tracking status, or gemstone certificates and track responses.</p>
            </div>
            <a href="{{ route('account.dashboard') }}" class="btn-outline-card" style="width: auto; padding: 9px 18px;">← Back to Account</a>
        </div>

        @if($queries->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 18px;">
                @foreach($queries as $q)
                    @php $badge = $q->status_badge_style; @endphp
                    <div style="background: #FFFFFF; border: 1px solid var(--border-card); border-radius: var(--radius-md); padding: 22px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; border-bottom: 1px solid #F1ECE3; padding-bottom: 12px; margin-bottom: 14px;">
                            <div>
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <strong style="font-family: monospace; color: var(--color-gold-dark);">{{ $q->ticket_number }}</strong>
                                    <span style="padding: 2px 9px; border-radius: 4px; font-size: 11px; font-weight: 700; background: {{ $badge['bg'] }}; color: {{ $badge['color'] }};">
                                        {{ strtoupper(str_replace('_', ' ', $q->status)) }}
                                    </span>
                                    <span style="font-size: 0.78rem; color: #78716C;">{{ $q->category_label }}</span>
                                </div>
                                <h3 style="font-family: var(--font-serif); font-size: 1.35rem; margin: 4px 0 0;">{{ $q->subject }}</h3>
                            </div>
                            @if($q->order)
                                <a href="{{ route('account.orders.show', $q->order_id) }}" class="btn-outline-card" style="width: auto; padding: 6px 14px; font-size: 0.8rem;">
                                    Order {{ $q->order->order_number }} ({{ ucfirst($q->order->order_status) }}) →
                                </a>
                            @endif
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                            @foreach($q->messages as $msg)
                                <div style="padding: 10px 14px; border-radius: 6px; background: {{ $msg->sender_type === 'admin' ? '#F0FDF4' : '#FAF7F2' }}; border-left: 3px solid {{ $msg->sender_type === 'admin' ? '#166534' : '#A67C37' }}; font-size: 0.88rem;">
                                    <div style="display: flex; justify-content: space-between; font-size: 0.76rem; color: #78716C; margin-bottom: 4px;">
                                        <strong>{{ $msg->sender_type === 'admin' ? '✦ DIVINGEMS Concierge (' . $msg->sender_name . ')' : $msg->sender_name }}</strong>
                                        <span>{{ $msg->created_at->format('d M Y, h:i A') }}</span>
                                    </div>
                                    <div style="color: #1C1917;">{{ $msg->message }}</div>
                                </div>
                            @endforeach
                        </div>

                        <form action="{{ route('account.queries.reply', $q->id) }}" method="POST" style="display: flex; gap: 10px;">
                            @csrf
                            <input type="text" name="message" class="form-input" placeholder="Write a follow-up message..." required style="background: #fff;">
                            <button type="submit" class="btn-gold" style="white-space: nowrap; padding: 8px 18px; font-size: 0.84rem;">Send Reply</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 22px;">
                {{ $queries->links() }}
            </div>
        @else
            <div style="background: var(--bg-card); border: 1px solid var(--border-card); padding: 45px; text-align: center; border-radius: var(--radius-md);">
                <h3 style="font-family: var(--font-serif); font-size: 1.6rem; margin-bottom: 8px;">No Order Queries Yet</h3>
                <p style="color: #57534E; margin-bottom: 16px;">You can raise a query from any of your order tracking pages.</p>
                <a href="{{ route('account.orders') }}" class="btn-gold">View My Orders →</a>
            </div>
        @endif
    </section>

@endsection
