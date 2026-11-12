@extends('layouts.admin')

@section('title', 'Social Media Hub — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Social Media Hub')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Community & Social Media Cards</h1>
            <p class="admin-page-sub">Configure official channels for Instagram, YouTube, and Facebook matching the approved 3-card reference layout.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('home') }}#community" target="_blank" class="btn-admin-white">View on Homepage ↗</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: #FFF9ED; border-left: 3px solid #A67C37; padding: 14px 18px; margin-bottom: 25px; font-size: 0.88rem; color: #694C12;">
        <strong>Strict Brand Policy:</strong> Only official URLs are displayed. If an official account is not configured or left blank, the button will cleanly indicate unconfigured or link to official DIVINGEMS channels without claiming fake follower counts or simulated live feeds.
    </div>

    <form action="{{ route('admin.social.update') }}" method="POST">
        @csrf
        <div class="admin-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #E8E5DF; padding-bottom: 15px;">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414;">Active Community Channels</h2>
                <button type="submit" class="btn-admin-gold">Save Social Settings</button>
            </div>

            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
                @foreach($links as $index => $link)
                    <input type="hidden" name="links[{{ $index }}][id]" value="{{ $link->id }}">
                    <div style="border: 1px solid #E8E5DF; border-radius: 4px; overflow: hidden; background: #fff; display: flex; flex-direction: column;">
                        <div style="height: 160px; overflow: hidden; position: relative; background: #141414;">
                            <img src="{{ asset($link->image_url) }}" alt="{{ $link->title }}" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.85;">
                            <span style="position: absolute; top: 10px; left: 10px; background: rgba(20,20,20,0.8); color: #A67C37; font-size: 0.75rem; padding: 3px 8px; letter-spacing: 0.08em; text-transform: uppercase;">
                                {{ $link->platform }}
                            </span>
                        </div>
                        <div style="padding: 16px; flex: 1; display: flex; flex-direction: column; gap: 12px;">
                            <div class="admin-form-group">
                                <label class="admin-label">Card Title *</label>
                                <input type="text" name="links[{{ $index }}][title]" value="{{ old('links.'.$index.'.title', $link->title) }}" class="admin-input" required>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Description Copy</label>
                                <textarea name="links[{{ $index }}][description]" class="admin-textarea" rows="3">{{ old('links.'.$index.'.description', $link->description) }}</textarea>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Button CTA Label *</label>
                                <input type="text" name="links[{{ $index }}][button_text]" value="{{ old('links.'.$index.'.button_text', $link->button_text) }}" class="admin-input" required>
                            </div>

                            <div class="admin-form-group">
                                <label class="admin-label">Target URL (Official Profile)</label>
                                <input type="url" name="links[{{ $index }}][url]" value="{{ old('links.'.$index.'.url', $link->url) }}" class="admin-input" placeholder="https://instagram.com/divingems">
                            </div>

                            <div style="margin-top: auto; padding-top: 10px; border-top: 1px solid #f0ede6;">
                                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; cursor: pointer;">
                                    <input type="checkbox" name="links[{{ $index }}][is_active]" value="1" {{ $link->is_active ? 'checked' : '' }}>
                                    <span>Active on Community Section</span>
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="text-align: right; margin-top: 24px;">
                <button type="submit" class="btn-admin-gold">Save Social Settings</button>
            </div>
        </div>
    </form>

@endsection
