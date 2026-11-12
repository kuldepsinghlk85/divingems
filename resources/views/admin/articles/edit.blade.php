@extends('layouts.admin')

@section('title', 'Edit Article — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Edit Article')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Edit Editorial Article</h1>
            <p class="admin-page-sub">Update content, category, publication status, or cover photograph.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('admin.articles.index') }}" class="btn-admin-white">← Back to Articles</a>
            <a href="{{ route('journal.show', $article->slug) }}" target="_blank" class="btn-admin-white">View on Site ↗</a>
        </div>
    </div>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Left: Article Body -->
            <div>
                <div class="admin-card">
                    <div class="admin-form-group">
                        <label class="admin-label">Article Title *</label>
                        <input type="text" name="title" class="admin-input" value="{{ old('title', $article->title) }}" required>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Subtitle / Deck</label>
                        <input type="text" name="subtitle" class="admin-input" value="{{ old('subtitle', $article->subtitle) }}">
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Article Body Content (HTML allowed) *</label>
                        <textarea name="content" class="admin-textarea" rows="14" required>{{ old('content', $article->content) }}</textarea>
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
                                <option value="{{ $cat->id }}" {{ $article->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Type Badge *</label>
                        <select name="type_badge" class="admin-select">
                            <option value="ARTICLE" {{ $article->type_badge == 'ARTICLE' ? 'selected' : '' }}>ARTICLE</option>
                            <option value="GUIDE" {{ $article->type_badge == 'GUIDE' ? 'selected' : '' }}>GUIDE</option>
                            <option value="JOURNAL" {{ $article->type_badge == 'JOURNAL' ? 'selected' : '' }}>JOURNAL</option>
                            <option value="THE ZODIAC EDIT" {{ $article->type_badge == 'THE ZODIAC EDIT' ? 'selected' : '' }}>THE ZODIAC EDIT</option>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label class="admin-label">Estimated Read Time</label>
                        <input type="text" name="read_time" value="{{ old('read_time', $article->read_time) }}" class="admin-input">
                    </div>

                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; cursor: pointer;">
                        <input type="checkbox" name="is_published" value="1" {{ $article->is_published ? 'checked' : '' }}>
                        <span>Published on Public Journal</span>
                    </label>

                    <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 20px; cursor: pointer;">
                        <input type="checkbox" name="is_featured" value="1" {{ $article->is_featured ? 'checked' : '' }}>
                        <span>Set as Featured Story</span>
                    </label>

                    <button type="submit" class="btn-admin-gold" style="width: 100%; justify-content: center; padding: 12px;">
                        Save Changes
                    </button>
                </div>

                <div class="admin-card">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; margin-bottom: 14px;">Cover Photograph</h3>
                    @if($article->featured_image)
                        <div style="margin-bottom: 14px;">
                            <img src="{{ asset($article->featured_image) }}" alt="{{ $article->title }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 4px; border: 1px solid #E8E5DF;">
                        </div>
                    @endif
                    <input type="file" name="image" class="admin-input" accept="image/*">
                </div>
            </div>
        </div>
    </form>

@endsection
