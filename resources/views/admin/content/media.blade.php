@extends('layouts.admin')

@section('title', 'Media Library — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Media Library')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Media Library</h1>
            <p class="admin-page-sub">Manage uploaded gemstones, jewelry photography, and editorial assets.</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
        <!-- Media Grid -->
        <div class="admin-card">
            <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Uploaded Assets ({{ $media->total() }})</h2>

            @if($media->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 14px;">
                    @foreach($media as $item)
                        <div style="border: 1px solid #E8E5DF; border-radius: 4px; overflow: hidden; background: #FAF9F6; position: relative; group">
                            <div style="height: 120px; display: flex; align-items: center; justify-content: center; background: #fff; overflow: hidden;">
                                <img src="{{ asset($item->file_path) }}" alt="{{ $item->alt_text }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <div style="padding: 8px; font-size: 0.75rem; color: #7A7670; border-top: 1px solid #E8E5DF; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $item->file_name }}">
                                {{ $item->file_name }}
                            </div>
                            <div style="padding: 0 8px 8px; font-size: 0.72rem; color: #A67C37;">
                                {{ round($item->file_size / 1024, 1) }} KB
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 20px;">
                    {{ $media->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 40px; color: #7A7670;">
                    <p>No media files uploaded yet. Use the upload panel to add original photography.</p>
                </div>
            @endif
        </div>

        <!-- Upload Form -->
        <div>
            <div class="admin-card">
                <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Upload New Asset</h3>
                <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="admin-form-group">
                        <label class="admin-label">Image File (JPG, PNG, WebP up to 5MB) *</label>
                        <input type="file" name="file" class="admin-input" accept="image/*" required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Alt Text (Accessibility & SEO)</label>
                        <input type="text" name="alt_text" class="admin-input" placeholder="e.g. Certified Cambodian Blue Sapphire Ring">
                    </div>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                        Upload to Library
                    </button>
                </form>
            </div>

            <div class="admin-card">
                <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.15rem; margin-bottom: 10px;">Asset Integrity Policy</h4>
                <p style="font-size: 0.82rem; color: #7A7670; line-height: 1.5;">
                    All uploaded gemstones and jewelry photographs must depict genuine inventory or lab-certified specimens (such as Cambay Gemmological Lab certified reports). Generic or stock photographs that do not reflect actual stock are prohibited.
                </p>
            </div>
        </div>
    </div>

@endsection
