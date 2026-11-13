@extends('layouts.admin')

@section('title', 'Media Library & Image Collection — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Media Library')

@section('content')

    <div class="admin-header-row">
        <div>
            <div style="display: inline-block; background: #FAF9F6; border: 1px solid #D4AF37; color: #8A6D1C; font-size: 11px; font-weight: 600; padding: 2px 10px; border-radius: 20px; margin-bottom: 6px;">
                Real-time Media & Asset Storage
            </div>
            <h1 class="admin-page-title">Media Library & Image Collection</h1>
            <p class="admin-page-sub">Central inventory of high-resolution product photos, proof banners, blogs, and marketing assets. Easily pick and reuse across any module.</p>
        </div>
        <div class="admin-header-buttons" style="display: flex; align-items: center; gap: 15px;">
            <div style="text-align: right; line-height: 1.3;">
                <div style="font-size: 11px; color: #78716C; text-transform: uppercase;">Total Assets: <strong style="color: #141414;">{{ $media->total() }}</strong></div>
                <div style="font-size: 11px; color: #16A34A; font-weight: 600;">Image Storage: OK</div>
            </div>
            <button type="button" class="btn-admin-white" onclick="toggleSelectAllMedia()">
                Select All
            </button>
            <button type="button" class="btn-admin-gold" onclick="document.getElementById('libraryBatchUploadInput').click()">
                ⬆ Upload Assets
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #E8F5E9; border-left: 3px solid #2E7D32; padding: 12px 18px; margin-bottom: 20px; font-size: 0.9rem; color: #1B5E20;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Drag & Drop Instant Upload Zone matching Screenshot 8 -->
    <div class="admin-card" style="border: 2px dashed #D4AF37; background: #FAF9F6; text-align: center; padding: 30px 20px; margin-bottom: 25px; cursor: pointer;" onclick="document.getElementById('libraryBatchUploadInput').click()" ondragover="event.preventDefault(); this.style.borderColor='#16A34A';" ondragleave="this.style.borderColor='#D4AF37';" ondrop="handleMediaDrop(event)">
        <form id="mediaLibraryUploadForm" action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" style="margin: 0;">
            @csrf
            <input type="file" id="libraryBatchUploadInput" name="file" accept="image/*" style="display: none;" onchange="document.getElementById('mediaLibraryUploadForm').submit()">
            <div style="width: 48px; height: 48px; border-radius: 50%; background: #FAF7F2; border: 1px solid #EAE0CE; color: #D4AF37; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
            </div>
            <h4 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin: 0 0 6px 0; color: #141414;">
                Upload Single / Batch Assets to Media Library
            </h4>
            <p style="font-size: 0.84rem; color: #78716C; margin: 0 0 12px 0;">
                Drag & drop files here, or paste from clipboard (Ctrl+V) or click to browse. Max 10MB per image.
            </p>
            <button type="button" class="btn-admin-gold" style="pointer-events: none; padding: 7px 18px; font-size: 12px;">
                ⬆ Upload Assets
            </button>
        </form>
    </div>

    <!-- Filter & Search Bar matching Screenshot 8 -->
    <div class="admin-card" style="border: 1.5px solid #EAE0CE; padding: 14px 20px; margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <!-- Category Tag Pills -->
            <div style="display: flex; gap: 8px; flex-wrap: wrap;" id="mediaTagFilterPills">
                <button type="button" class="btn-admin-white active-media-pill" style="font-size: 12px; padding: 5px 12px; background: #141414; color: #D4AF37; border-color: #141414;" onclick="filterMediaTag('all', this)">
                    All ({{ $media->total() }})
                </button>
                <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 5px 12px;" onclick="filterMediaTag('products', this)">
                    Products
                </button>
                <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 5px 12px;" onclick="filterMediaTag('bracelets', this)">
                    Crystals & Malas
                </button>
                <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 5px 12px;" onclick="filterMediaTag('banners', this)">
                    Banners
                </button>
                <button type="button" class="btn-admin-white" style="font-size: 12px; padding: 5px 12px;" onclick="filterMediaTag('articles', this)">
                    Articles
                </button>
            </div>

            <!-- Live Search -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="text" id="mediaLiveSearchInput" class="admin-input" placeholder="Search filenames, tags..." style="width: 240px; padding: 6px 12px; font-size: 12px;" oninput="searchMediaGrid(this.value)">
            </div>
        </div>
    </div>

    <!-- Media Assets Grid matching Screenshot 8 -->
    <div class="admin-card" style="padding: 20px; border: 1.5px solid #EAE0CE;">
        @if($media->count() > 0)
            <div id="mediaItemsGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 16px;">
                @foreach($media as $item)
                    @php
                        $fileName = $item->file_name ?: basename($item->file_path);
                        $fileUrl = asset($item->file_path);
                    @endphp
                    <div class="media-grid-item" data-name="{{ strtolower($fileName) }}" data-path="{{ strtolower($item->file_path) }}" style="border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; background: #fff; display: flex; flex-direction: column; transition: transform 0.15s, box-shadow 0.15s;">
                        <!-- Thumbnail Box with Checkbox -->
                        <div style="position: relative; height: 140px; background: #FAF9F6; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <input type="checkbox" class="media-select-cb" style="position: absolute; top: 8px; left: 8px; z-index: 2; cursor: pointer;">
                            <img src="{{ $fileUrl }}" alt="{{ $item->alt_text }}" style="max-width: 100%; max-height: 100%; object-fit: contain; padding: 4px;">
                        </div>

                        <!-- Info & Action -->
                        <div style="padding: 10px 12px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; border-top: 1px solid #FAF7F2;">
                            <div style="font-size: 0.78rem; font-weight: 600; color: #141414; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 2px;" title="{{ $fileName }}">
                                {{ $fileName }}
                            </div>
                            <div style="font-size: 0.72rem; color: #78716C; margin-bottom: 8px;">
                                {{ round($item->file_size / 1024, 1) }} KB
                            </div>

                            <div style="display: flex; gap: 4px;">
                                <button type="button" class="btn-admin-white" style="font-size: 10px; padding: 3px 6px; flex: 1; text-align: center;" onclick="copyToClipboard('{{ $item->file_path }}')">
                                    📋 Copy URL
                                </button>
                                <a href="{{ $fileUrl }}" target="_blank" class="btn-admin-white" style="font-size: 10px; padding: 3px 6px;" title="View in New Tab">
                                    🔍
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 24px; padding-top: 14px; border-top: 1px solid #FAF7F2;">
                {{ $media->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 60px 20px; color: #78716C;">
                <p style="font-size: 1rem; color: #57534E; margin: 0;">No media items found.</p>
            </div>
        @endif
    </div>

    <script>
        function toggleSelectAllMedia() {
            const cbs = document.querySelectorAll('.media-select-cb');
            const allChecked = Array.from(cbs).every(cb => cb.checked);
            cbs.forEach(cb => cb.checked = !allChecked);
        }

        function handleMediaDrop(e) {
            e.preventDefault();
            e.currentTarget.style.borderColor = '#D4AF37';
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                const input = document.getElementById('libraryBatchUploadInput');
                input.files = e.dataTransfer.files;
                document.getElementById('mediaLibraryUploadForm').submit();
            }
        }

        function filterMediaTag(tag, btn) {
            document.querySelectorAll('#mediaTagFilterPills button').forEach(b => {
                b.style.background = '#fff';
                b.style.color = '#141414';
                b.style.borderColor = '#EAE0CE';
            });
            btn.style.background = '#141414';
            btn.style.color = '#D4AF37';
            btn.style.borderColor = '#141414';

            const items = document.querySelectorAll('.media-grid-item');
            items.forEach(item => {
                if (tag === 'all') {
                    item.style.display = 'flex';
                } else {
                    const path = item.getAttribute('data-path') || '';
                    item.style.display = path.includes(tag) ? 'flex' : 'none';
                }
            });
        }

        function searchMediaGrid(term) {
            const clean = term.toLowerCase().trim();
            const items = document.querySelectorAll('.media-grid-item');
            items.forEach(item => {
                const name = item.getAttribute('data-name') || '';
                const path = item.getAttribute('data-path') || '';
                item.style.display = (name.includes(clean) || path.includes(clean)) ? 'flex' : 'none';
            });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Copied relative URL: ' + text);
            });
        }
    </script>

@endsection
