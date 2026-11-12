@extends('layouts.admin')

@section('title', 'Homepage Slider & Showcase — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Homepage Slider')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Homepage Slider & Hero Banners</h1>
            <p class="admin-page-sub">Manage hero titles, subtitles, call-to-action buttons and banner images.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('home') }}" target="_blank" class="btn-admin-white">Preview Live Homepage ↗</a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.slider.update') }}" method="POST">
        @csrf
        <div class="admin-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #E8E5DF; padding-bottom: 15px;">
                <div>
                    <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: #141414;">Hero Slides</h2>
                    <p style="font-size: 0.85rem; color: #7A7670;">The homepage showcases featured collections directly under the primary navigation.</p>
                </div>
                <button type="submit" class="btn-admin-gold">Save Slider Changes</button>
            </div>

            @foreach($slides as $index => $slide)
                <input type="hidden" name="slides[{{ $index }}][id]" value="{{ $slide->id }}">
                <div style="border: 1px solid #E8E5DF; padding: 20px; margin-bottom: 24px; border-radius: 4px; background: #FAF9F6; display: grid; grid-template-columns: 260px 1fr; gap: 24px;">
                    <div>
                        <div style="width: 100%; height: 180px; overflow: hidden; border: 1px solid #E8E5DF; background: #fff; display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                            <img src="{{ asset($slide->image_url) }}" alt="{{ $slide->title }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                        <div style="font-size: 0.78rem; color: #7A7670; word-break: break-all;">
                            Asset: <code>{{ $slide->image_url }}</code>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="admin-form-group" style="grid-column: span 2;">
                            <label class="admin-label">Slide Title *</label>
                            <input type="text" name="slides[{{ $index }}][title]" value="{{ old('slides.'.$index.'.title', $slide->title) }}" class="admin-input" required>
                        </div>

                        <div class="admin-form-group" style="grid-column: span 2;">
                            <label class="admin-label">Subtitle / Description</label>
                            <input type="text" name="slides[{{ $index }}][subtitle]" value="{{ old('slides.'.$index.'.subtitle', $slide->subtitle) }}" class="admin-input">
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Button Text *</label>
                            <input type="text" name="slides[{{ $index }}][button_text]" value="{{ old('slides.'.$index.'.button_text', $slide->button_text) }}" class="admin-input" required>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-label">Button Target URL *</label>
                            <input type="text" name="slides[{{ $index }}][button_link]" value="{{ old('slides.'.$index.'.button_link', $slide->button_link) }}" class="admin-input" required>
                        </div>

                        <div style="grid-column: span 2; display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="slides[{{ $index }}][is_active]" id="slide_{{ $slide->id }}_active" value="1" {{ $slide->is_active ? 'checked' : '' }}>
                            <label for="slide_{{ $slide->id }}_active" style="font-size: 0.88rem; cursor: pointer; color: #141414;">Display this slide actively on homepage</label>
                        </div>
                    </div>
                </div>
            @endforeach

            <div style="text-align: right; margin-top: 10px;">
                <button type="submit" class="btn-admin-gold">Save Slider Changes</button>
            </div>
        </div>
    </form>

@endsection
