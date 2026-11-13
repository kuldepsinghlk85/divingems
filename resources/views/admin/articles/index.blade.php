@extends('layouts.admin')

@section('title', 'Manage Articles & Guides — DIVINGEMS Admin')
@section('breadcrumb', 'Content / Blog & Articles')

@section('content')

    <div class="admin-header-row">
        <div>
            <h1 class="admin-page-title">Blog, Articles & Guides</h1>
            <p class="admin-page-sub">Curate stories, gemstone guides, and jewellery care editorial content.</p>
        </div>
        <div class="admin-header-buttons">
            <a href="{{ route('journal.index') }}" target="_blank" class="btn-admin-white">View Journal ↗</a>
            <a href="{{ route('admin.articles.create') }}" class="btn-admin-gold">+ Add Article</a>
        </div>
    </div>

    <!-- Articles Table -->
    <div class="admin-card" style="padding: 0; overflow: hidden;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Category</th>
                    <th>Type Badge</th>
                    <th>Read Time</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $art)
                    <tr>
                        <td>
                            <div class="table-product-cell">
                                <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="table-product-thumb" style="width: 50px; height: 35px;">
                                <div>
                                    <strong style="color: #1F1D1A; display: block;">{{ $art->title }}</strong>
                                    <span style="font-size: 0.78rem; color: #78716C;">{{ $art->subtitle ?: 'Standard' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $art->category ? $art->category->name : 'Uncategorised' }}</td>
                        <td>
                            <span class="badge-tag badge-tag-gray">{{ $art->type_badge }}</span>
                        </td>
                        <td style="font-size: 0.82rem; color: #78716C;">{{ $art->read_time }}</td>
                        <td>
                            @if($art->is_published)
                                <span class="status-pill status-delivered">Published</span>
                            @else
                                <span class="status-pill status-processing">Draft</span>
                            @endif
                        </td>
                        <td style="font-size: 0.8rem; color: #78716C;">
                            {{ $art->created_at->format('M d, Y') }}
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('admin.articles.edit', $art->id) }}" class="btn-admin-table-action" style="color: #8A6D1C; font-weight: 600;">✏ Edit</a>
                                <a href="{{ route('journal.show', $art->slug) }}" target="_blank" class="btn-admin-table-action">View ↗</a>
                                <form action="{{ route('admin.articles.destroy', $art->id) }}" method="POST" onsubmit="return confirm('Delete this article?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-admin-table-action" style="color: #A83E3E;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="padding: 16px 20px; border-top: 1px solid var(--admin-border);">
            {{ $articles->links() }}
        </div>
    </div>

@endsection
