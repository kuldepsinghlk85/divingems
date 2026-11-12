@extends('layouts.app')

@section('title', $article->title . ' — The DIVINGEMS Journal')
@section('meta_description', $article->subtitle)

@section('content')

    <!-- Breadcrumbs -->
    <div class="container-wide">
        <div class="breadcrumbs-bar">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('journal.index') }}">Journal</a>
            @if($article->category)
                <span>/</span>
                <a href="{{ route('journal.index', ['category' => $article->category->slug]) }}">{{ $article->category->name }}</a>
            @endif
        </div>
    </div>

    <!-- Article Header (04-article-social.png) -->
    <article>
        <div class="container-wide">
            <header class="single-article-header">
                <div class="journal-eyebrow">{{ $article->subtitle ?: 'THE CARE GUIDE' }}</div>
                <h1 style="font-family: var(--font-serif); font-size: 3.2rem; font-weight: 400; line-height: 1.15; margin-bottom: 8px;">
                    {{ $article->title }}
                </h1>
                @if($article->subtitle)
                    <div style="font-family: var(--font-serif); font-style: italic; font-size: 1.25rem; color: #55504A; margin-bottom: 12px;">
                        {{ $article->subtitle }}
                    </div>
                @endif
                <div style="font-size: 0.85rem; color: #8A8173;">
                    {{ $article->read_time ?: '4 minute read' }}
                </div>
            </header>

            <!-- Hero Image -->
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="single-article-hero-img">

            <!-- Content Grid with Sticky Sidebar -->
            <div class="single-article-body-layout">
                <!-- Main Body -->
                <div class="article-content-prose">
                    {!! $article->content !!}
                </div>

                <!-- Right Sticky "IN THIS STORY" Sidebar -->
                <aside class="in-this-story-sidebar">
                    <div class="in-this-story-title">IN THIS STORY</div>
                    <ul class="in-this-story-links">
                        @if(!empty($article->in_this_story))
                            @foreach($article->in_this_story as $item)
                                <li>
                                    <a href="#{{ $item['anchor'] ?? '' }}" class="in-this-story-link">
                                        {{ $item['title'] }}
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li><a href="#" class="in-this-story-link">A little care, every day</a></li>
                            <li><a href="#" class="in-this-story-link">Give every piece its own space</a></li>
                            <li><a href="#" class="in-this-story-link">Care begins with knowing your materials</a></li>
                        @endif
                    </ul>
                </aside>
            </div>
        </div>

        <!-- Dark Community Section (04-article-social.png) -->
        <section class="dark-community-strip">
            <div class="container-wide">
                <div class="dark-community-header">
                    <div class="dark-community-eyebrow">COMMUNITY</div>
                    <h2 class="dark-community-title">Stay close to what inspires you.</h2>
                    <p class="dark-community-sub">
                        Join our community on social media for jewellery inspiration, deeper stories, and a closer look at the world of DIVINGEMS.
                    </p>
                </div>

                <div class="community-cards-grid" style="margin-bottom: 0;">
                    <!-- Instagram -->
                    <div class="dark-social-card">
                        <img src="{{ asset('images/social/social-instagram.png') }}" alt="Instagram inspiration" class="dark-social-card-img">
                        <div class="dark-social-card-body">
                            <h3 class="dark-social-card-title">Daily inspiration</h3>
                            <p class="dark-social-card-desc">
                                Discover new looks, meaningful pairings, and ideas for everyday wear.
                            </p>
                            <a href="https://instagram.com/divingems" target="_blank" class="btn-social-gold">
                                CONNECT ON INSTAGRAM →
                            </a>
                        </div>
                    </div>

                    <!-- YouTube -->
                    <div class="dark-social-card">
                        <img src="{{ asset('images/social/social-youtube.png') }}" alt="YouTube videos" class="dark-social-card-img">
                        <div class="dark-social-card-body">
                            <h3 class="dark-social-card-title">Stories in motion</h3>
                            <p class="dark-social-card-desc">
                                Watch closer looks, styling ideas, and the stories behind our pieces.
                            </p>
                            <a href="https://youtube.com/@divingems" target="_blank" class="btn-social-gold">
                                CONNECT ON YOUTUBE →
                            </a>
                        </div>
                    </div>

                    <!-- Facebook -->
                    <div class="dark-social-card">
                        <img src="{{ asset('images/social/social-facebook.png') }}" alt="Facebook community" class="dark-social-card-img">
                        <div class="dark-social-card-body">
                            <h3 class="dark-social-card-title">A shared love for meaning</h3>
                            <p class="dark-social-card-desc">
                                Be part of a like-minded community that values jewellery with purpose.
                            </p>
                            <a href="https://facebook.com/divingems" target="_blank" class="btn-social-gold">
                                CONNECT ON FACEBOOK →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Stories (04-article-social.png) -->
        <section class="container-wide" style="padding: 50px 0 20px;">
            <div class="section-heading-wrap" style="margin: 0 0 35px;">
                <h3 class="section-heading-title">Related stories</h3>
            </div>

            <div class="journal-previews-grid">
                @foreach($relatedArticles as $rel)
                    <div class="journal-card">
                        <a href="{{ route('journal.show', $rel->slug) }}" class="journal-card-img">
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}">
                        </a>
                        <div style="font-size: 0.75rem; letter-spacing: 0.12em; text-transform: uppercase; color: #9C712C; font-weight: 600; margin-bottom: 4px;">
                            {{ $rel->type_badge ?: 'THE GUIDE' }}
                        </div>
                        <h4 class="journal-card-title" style="font-size: 1.15rem;">
                            <a href="{{ route('journal.show', $rel->slug) }}">{{ $rel->title }}</a>
                        </h4>
                        <a href="{{ route('journal.show', $rel->slug) }}" class="journal-card-link">
                            →
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    </article>

@endsection
