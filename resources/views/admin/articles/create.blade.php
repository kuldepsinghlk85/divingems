@extends('layouts.admin')

@section('title', 'Add New Article — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Add Article')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Add Editorial Article</h1>
            <p class="admin-page-sub">Write a journal story, buyer's guide, or care tutorial.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.articles.index') }}" class="btn-admin-white">← Back to Articles</a>
        </div>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Left: Article Body -->
            <div>
                <div class="admin-card">
                    <div class="admin-form-group">
                        <label class="admin-label">Article Title *</label>
                        <input type="text" name="title" class="admin-input" placeholder="e.g. Small rituals for lasting beauty." required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle / Deck</label>
                        <input type="text" name="subtitle" class="admin-input" placeholder="e.g. Simple ways to care for the pieces that hold meaning.">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Article Body Content (HTML allowed) *</label>
                        <textarea name="content" class="admin-textarea" rows="12" placeholder="Write or paste your article content here..." required></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Meta & Publication -->
            <div>
                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Publication Controls</h3>

                    <div class="admin-form-group">
                        <label class="admin-label">Category *</label>
                        <select name="category_id" class="admin-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Type Badge *</label>
                        <select name="type_badge" class="admin-select">
                            <option value="ARTICLE">ARTICLE</option>
                            <option value="GUIDE">GUIDE</option>
                            <option value="JOURNAL">JOURNAL</option>
                            <option value="THE ZODIAC EDIT">THE ZODIAC EDIT</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Estimated Read Time</label>
                        <input type="text" name="read_time" value="5 min read" class="admin-input">
                    </div>

                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_published" value="1" checked>
                        <span>Publish Immediately</span>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1">
                        <span>Set as Featured Story</span>
                    </label>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                        Save & Publish Story
                    </button>
                </div>

                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Cover Photograph</h3>
                    <input type="file" name="image" class="admin-input" accept="image/*">
                </div>
            </div>
        </div>
    </form>

@endsection
