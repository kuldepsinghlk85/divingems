@extends('layouts.admin')

@section('title', 'Smart CSV Import — DIVINGEMS Admin')
@section('breadcrumb', 'Catalogue / Smart Import')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Smart CSV Catalogue Import</h1>
            <p class="admin-page-sub">Bulk import gemstones, zodiac bracelets, specifications, and prices via CSV.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.products.index') }}" class="btn-admin-white">← Back to Products</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 30px;">
        <!-- Upload Form -->
        <div class="admin-card">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 16px;">Upload CSV File</h3>

            <form action="{{ route('admin.products.import.process') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="admin-form-group">
                    <label class="admin-label">Choose .CSV File *</label>
                    <input type="file" name="csv_file" class="admin-input" accept=".csv,text/csv" required>
                    <p style="font-size: 0.78rem; color: #78716C; margin-top: 6px;">Supported format: UTF-8 CSV with comma separation.</p>
                </div>

                <button type="submit" class="btn-admin-gold" style="padding: 12px 24px;">
                    Validate & Import Products →
                </button>
            </form>
        </div>

        <!-- Sample CSV Format Guide -->
        <div class="admin-card">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; margin-bottom: 12px;">Expected CSV Headers</h3>
            <p style="font-size: 0.85rem; color: #555; margin-bottom: 16px;">
                Your CSV file must include these column headers in the first row:
            </p>

            <div style="background-color: #FAF6EF; border: 1px solid var(--admin-border-card); padding: 14px; border-radius: 4px; font-family: monospace; font-size: 0.78rem; line-height: 1.6; color: #1C1917;">
                name,sku,subtitle,price_type,price,category,stock,short_description<br>
                "Amethyst Bead Bracelet","DG-GEM-AM-02","Natural Amethyst","fixed",3450,"Natural Gemstones",10,"Natural calming crystal"<br>
                "Scorpio Smoky Bracelet","DG-ZOD-SCORP-03","Grounding Resilience","on_request",,"Zodiac Bracelets",8,"Smoky quartz beads"
            </div>

            <div style="margin-top: 16px; font-size: 0.82rem; color: #78716C;">
                ✦ <strong>Price on request:</strong> set <code>price_type</code> to <code>on_request</code> and leave <code>price</code> blank.<br>
                ✦ Existing SKUs will be updated; new SKUs will create new pieces.
            </div>
        </div>
    </div>

@endsection
