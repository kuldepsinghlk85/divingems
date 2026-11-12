@extends('layouts.app')

@section('title', 'The DIVINGEMS Journal — Stories with Meaning')
@section('meta_description', 'A thoughtful space for gemstones, tradition and everyday beauty.')

@section('content')

    <!-- Journal Hero Header (03-blog-articles.png) -->
    <section class="container-wide journal-hero-header">
        <div class="journal-eyebrow">Stories with Meaning</div>
        <h1 class="journal-main-title">The DIVINGEMS Journal</h1>
        <p class="journal-main-sub">A thoughtful space for gemstones, tradition and everyday beauty.</p>

        <!-- Filter Pills & Search Bar -->
        <div class="journal-filter-bar">
            <div class="journal-pills-row">
                <a href="{{ route('journal.index') }}" class="journal-pill-btn {{ !request('category') || request('category') == 'all-stories' ? 'active' : '' }}">
                    All Stories
                </a>
                @foreach($categories as $cat)
                    @if($cat->slug !== 'all-stories')
                        <a href="{{ route('journal.index', ['category' => $cat->slug]) }}" class="journal-pill-btn {{ request('category') == $cat->slug ? 'active' : '' }}">
                            {{ $cat->name }}
                        </a>
                    @endif
                @endforeach
            </div>

            <form action="{{ route('journal.index') }}" method="GET" class="journal-search-box">
                <svg class="journal-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" name="q" value="{{ request('q') }}" class="journal-search-input" placeholder="Search the Journal...">
            </form>
        </div>

        <!-- Featured Article Card (03-blog-articles.png) -->
        @if($featuredArticle && !request('q') && !request('category'))
            <div class="featured-article-card">
                <div>
                    <a href="{{ route('journal.show', $featuredArticle->slug) }}">
                        <img src="{{ $featuredArticle->image_url }}" alt="{{ $featuredArticle->title }}" class="featured-article-img">
                    </a>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
                        <img src="{{ asset('images/blog/article-choosing-piece.png') }}" alt="Gemstone Beads" style="width: 100%; height: 60px; object-fit: cover; border-radius: 2px;">
                        <img src="{{ asset('images/blog/article-small-rituals.png') }}" alt="Sacred Pieces" style="width: 100%; height: 60px; object-fit: cover; border-radius: 2px;">
                    </div>
                </div>
                <div class="featured-article-info" style="text-align: left;">
                    <div class="featured-article-eyebrow">{{ $featuredArticle->subtitle ?: 'THE ZODIAC EDIT' }}</div>
                    <h2 class="featured-article-title">
                        <a href="{{ route('journal.show', $featuredArticle->slug) }}">{{ $featuredArticle->title }}</a>
                    </h2>
                    <p class="featured-article-excerpt">
                        {{ \Illuminate\Support\Str::limit(strip_tags($featuredArticle->content), 180) }}
                    </p>
                    <div>
                        <a href="{{ route('journal.show', $featuredArticle->slug) }}" class="journal-card-link" style="font-size: 0.92rem; font-weight: 600;">
                            Read the Story →
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Articles 6-Grid (03-blog-articles.png) -->
        <div class="articles-grid-3x2" style="text-align: left;">
            @foreach($articles as $art)
                <div class="article-item-card">
                    <a href="{{ route('journal.show', $art->slug) }}">
                        <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="article-item-img">
                    </a>
                    <div class="article-meta-row">
                        <span class="article-badge">{{ $art->type_badge ?: 'ARTICLE' }}</span>
                        <span>{{ $art->read_time ?: '5 min read' }}</span>
                    </div>
                    <h3 class="article-title-heading">
                        <a href="{{ route('journal.show', $art->slug) }}">{{ $art->title }}</a>
                    </h3>
                    <p class="article-excerpt-text">
                        {{ $art->subtitle ?: \Illuminate\Support\Str::limit(strip_tags($art->content), 110) }}
                    </p>
                    <div>
                        <a href="{{ route('journal.show', $art->slug) }}" class="journal-card-link">
                            Read the {{ ucfirst(strtolower($art->type_badge ?: 'Article')) }} →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-row">
            {{ $articles->links() }}
        </div>
    </section>

    <!-- Notes from DIVINGEMS Newsletter Banner (03-blog-articles.png) -->
    <div style="background-color: #F8F3EA; border-top: 1px solid var(--border-card); border-bottom: 1px solid var(--border-card); padding: 36px 0;">
        <div class="container-wide" style="display: flex; align-items: center; justify-content: space-between; gap: 40px;">
            <div style="max-width: 480px;">
                <h3 style="font-family: var(--font-serif); font-size: 1.8rem; margin-bottom: 4px;">Notes from DIVINGEMS</h3>
                <p style="font-size: 0.9rem; color: #555;">Fresh stories, simple guides and inspiration from the world of gemstones and jewellery.</p>
            </div>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" style="display: flex; min-width: 400px;">
                @csrf
                <input type="email" name="email" class="form-input" style="border-radius: 2px 0 0 2px;" placeholder="Enter your email address" required>
                <button type="submit" class="btn-gold" style="border-radius: 0 2px 2px 0; padding: 10px 24px;">Subscribe</button>
            </form>
        </div>
    </div>

@endsection
