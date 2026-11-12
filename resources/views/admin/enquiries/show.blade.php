@extends('layouts.admin')

@section('title', 'Enquiry ' . $enquiry->enquiry_number . ' — DIVINGEMS Admin')
@section('breadcrumb', 'Business / Enquiry Details')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Enquiry {{ $enquiry->enquiry_number }}</h1>
            <p class="admin-page-sub">Client interest in {{ $enquiry->product_name }}</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.enquiries.index') }}" class="btn-admin-white">← Back to Enquiries</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Left Column: Details -->
        <div>
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Requested Piece</h3>

                <div style="display: flex; gap: 16px; align-items: center; margin-bottom: 20px;">
                    @if($enquiry->product)
                        <img src="{{ $enquiry->product->main_image_url }}" alt="{{ $enquiry->product_name }}" style="width: 70px; height: 55px; object-fit: cover; border-radius: 4px;">
                    @endif
                    <div>
                        <h4 style="font-size: 1.15rem; font-weight: 600;">{{ $enquiry->product_name }}</h4>
                        <div style="font-size: 0.82rem; color: #78716C;">
                            Requested Size: <strong>{{ $enquiry->size ?: 'Standard' }}</strong> &bull; Quantity: <strong>{{ $enquiry->quantity }}</strong>
                        </div>
                    </div>
                </div>

                <div style="background-color: #FAF6EF; border: 1px solid var(--admin-border-card); padding: 18px; border-radius: 4px;">
                    <div style="font-weight: 600; font-size: 0.85rem; color: #9C8255; margin-bottom: 6px;">Client Message:</div>
                    <p style="font-size: 0.95rem; color: #38332C; line-height: 1.6;">
                        {{ $enquiry->message ?: 'Customer requested pricing and availability details.' }}
                    </p>
                </div>
            </div>

            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Client Contact Information</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; font-size: 0.9rem;">
                    <div>
                        <div style="color: #78716C;">Name:</div>
                        <strong>{{ $enquiry->name }}</strong>
                    </div>
                    <div>
                        <div style="color: #78716C;">Email:</div>
                        <a href="mailto:{{ $enquiry->email }}" style="color: #9C712C; font-weight: 600;">{{ $enquiry->email }}</a>
                    </div>
                    <div>
                        <div style="color: #78716C;">Phone / WhatsApp:</div>
                        <div>{{ $enquiry->phone ?: 'Not provided' }}</div>
                    </div>
                    <div>
                        <div style="color: #78716C;">Client IP:</div>
                        <div style="font-family: monospace; font-size: 0.8rem;">{{ $enquiry->ip_address ?: '127.0.0.1' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Status & Notes -->
        <div>
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 16px;">Enquiry Status & Notes</h3>

                <form action="{{ route('admin.enquiries.update', $enquiry->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="admin-form-group">
                        <label class="admin-label">Status</label>
                        <select name="status" class="admin-select">
                            <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="in_progress" {{ $enquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="quoted" {{ $enquiry->status === 'quoted' ? 'selected' : '' }}>Quoted</option>
                            <option value="closed" {{ $enquiry->status === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Internal Admin Notes</label>
                        <textarea name="admin_notes" class="admin-textarea" rows="4" placeholder="Quotation details provided, agreed wrist circumference, gemstone certificate number, etc.">{{ $enquiry->admin_notes }}</textarea>
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 10px;">
                        Save Enquiry Update
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
