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
                @php
                    // Auto-inject anchor IDs into h2 and h3 if missing
                    $processedContent = preg_replace_callback('/<(h[23])([^>]*)>(.*?)<\/\1>/i', function($m) {
                        $tag = $m[1];
                        $attrs = $m[2];
                        $text = $m[3];
                        if (!str_contains($attrs, 'id=')) {
                            $slug = \Illuminate\Support\Str::slug(strip_tags($text));
                            return "<{$tag}{$attrs} id=\"{$slug}\">{$text}</{$tag}>";
                        }
                        return $m[0];
                    }, $article->content);

                    // Resolve story navigation items
                    $storyNavItems = [];
                    $rawStory = $article->in_this_story;

                    if (is_array($rawStory)) {
                        if (!empty($rawStory['topics']) && is_array($rawStory['topics'])) {
                            $storyNavItems = $rawStory['topics'];
                        } elseif (!empty($rawStory['sections']) && is_array($rawStory['sections'])) {
                            $storyNavItems = $rawStory['sections'];
                        } else {
                            // Check for sequential list with 'title' keys (seed data)
                            $isSequentialList = true;
                            foreach ($rawStory as $k => $v) {
                                if (!is_numeric($k) || !is_array($v) || empty($v['title'])) {
                                    $isSequentialList = false;
                                    break;
                                }
                            }
                            if ($isSequentialList && !empty($rawStory)) {
                                $storyNavItems = $rawStory;
                            }
                        }
                    }

                    // Auto-extract from content headings if not explicitly configured
                    if (empty($storyNavItems) && !empty($article->content)) {
                        preg_match_all('/<h[23][^>]*>(.*?)<\/h[23]>/i', $article->content, $headingMatches);
                        if (!empty($headingMatches[1])) {
                            foreach ($headingMatches[1] as $headingHtml) {
                                $cleanTitle = trim(strip_tags($headingHtml));
                                if ($cleanTitle) {
                                    $storyNavItems[] = [
                                        'title' => $cleanTitle,
                                        'anchor' => \Illuminate\Support\Str::slug($cleanTitle)
                                    ];
                                }
                            }
                        }
                    }

                    // Fallback topics
                    if (empty($storyNavItems)) {
                        $storyNavItems = [
                            ['title' => 'Sacred Origins & Significance', 'anchor' => 'origins'],
                            ['title' => 'Mindful Pairing & Sacred Care', 'anchor' => 'sacred-care'],
                            ['title' => 'Authenticity & Vedic Wisdom', 'anchor' => 'authenticity']
                        ];
                    }
                @endphp

                <!-- Main Body -->
                <div class="article-content-prose">
                    {!! $processedContent !!}

                    @php
                        $inThisStory = $article->in_this_story ?: [];
                        $galleryImages = $inThisStory['gallery_images'] ?? [];
                        // Render any uploaded article photos that were not already placed inside the HTML text
                        $unembeddedImages = array_filter($galleryImages, function($img) use ($processedContent) {
                            return !empty($img['url']) && !str_contains($processedContent, $img['url']);
                        });
                    @endphp

                    @if(!empty($unembeddedImages))
                        <div class="article-unembedded-gallery" style="margin-top: 45px; padding-top: 30px; border-top: 1px solid #EAE0CE;">
                            <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; font-weight: 700; margin-bottom: 16px; text-align: center;">SACRED GALLERY & VISUAL DETAILS</div>
                            @if(count($unembeddedImages) === 1)
                                @php $one = reset($unembeddedImages); @endphp
                                <figure class="article-figure-block">
                                    <img src="{{ asset($one['url']) }}" alt="{{ $one['caption'] ?? $article->title }}">
                                    @if(!empty($one['caption']))
                                        <figcaption>{{ $one['caption'] }}</figcaption>
                                    @endif
                                </figure>
                            @elseif(count($unembeddedImages) === 2)
                                <div class="photo-gallery-2col">
                                    @foreach($unembeddedImages as $img)
                                        <div class="photo-gallery-item">
                                            <img src="{{ asset($img['url']) }}" alt="{{ $img['caption'] ?? $article->title }}">
                                            @if(!empty($img['caption']))
                                                <div class="article-photo-caption">{{ $img['caption'] }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="photo-gallery-3col">
                                    @foreach($unembeddedImages as $img)
                                        <div class="photo-gallery-item">
                                            <img src="{{ asset($img['url']) }}" alt="{{ $img['caption'] ?? $article->title }}">
                                            @if(!empty($img['caption']))
                                                <div class="article-photo-caption">{{ $img['caption'] }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Right Sticky "IN THIS STORY" Sidebar -->
                <aside class="in-this-story-sidebar">
                    <div class="in-this-story-title">IN THIS STORY</div>
                    <ul class="in-this-story-links">
                        @foreach($storyNavItems as $navItem)
                            @php
                                $itemTitle = is_array($navItem) ? ($navItem['title'] ?? '') : (string)$navItem;
                                $itemAnchor = is_array($navItem) ? ($navItem['anchor'] ?? \Illuminate\Support\Str::slug($itemTitle)) : \Illuminate\Support\Str::slug($itemTitle);
                            @endphp
                            @if(!empty($itemTitle))
                                <li>
                                    <a href="#{{ $itemAnchor }}" class="in-this-story-link">
                                        {{ $itemTitle }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>

        <!-- Attached / Recommended Pieces in This Article (Bottom Attachment) -->
        @php
            $storyMeta = $article->in_this_story ?: [];
            $attachedIds = $storyMeta['recommended_products'] ?? [];
            $attachedProducts = !empty($attachedIds)
                ? \App\Models\Product::whereIn('id', $attachedIds)->where('is_active', true)->get()
                : collect();
        @endphp

        @if($attachedProducts->count() > 0)
            <section class="container-wide" style="padding: 45px 0 20px; border-top: 1px solid #EAE0CE; margin-top: 40px;">
                <div class="section-heading-wrap" style="margin: 0 0 28px; text-align: left;">
                    <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; font-weight: 700; margin-bottom: 6px;">FEATURED IN THIS STORY</div>
                    <h3 class="section-heading-title" style="font-size: 1.85rem; margin: 0; color: #141414;">Shop Pieces Mentioned in this Editorial</h3>
                </div>

                <div class="product-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px;">
                    @foreach($attachedProducts as $p)
                        <div class="product-card" style="border: 1px solid #EAE0CE; border-radius: 4px; overflow: hidden; background: #FFF; padding: 16px; transition: transform 0.2s, box-shadow 0.2s;">
                            <a href="{{ route('products.show', $p->slug) }}" style="display: block; position: relative; margin-bottom: 12px; background: #FAF7F2; border-radius: 2px; overflow: hidden;">
                                <img src="{{ $p->main_image_url }}" alt="{{ $p->name }}" style="width: 100%; height: 220px; object-fit: cover;">
                            </a>
                            <div style="font-size: 10px; text-transform: uppercase; color: #A67C37; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 4px;">{{ $p->subtitle ?: 'AUTHENTIC GEMSTONE' }}</div>
                            <h4 style="font-family: var(--font-serif); font-size: 1.15rem; margin: 0 0 8px 0; line-height: 1.3;">
                                <a href="{{ route('products.show', $p->slug) }}" style="color: #141414; text-decoration: none;">{{ $p->name }}</a>
                            </h4>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 12px; padding-top: 10px; border-top: 1px solid #FAF7F2;">
                                <div style="font-size: 1.1rem; font-weight: 700; color: #141414; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                                    <span style="font-size: 1.28rem; font-weight: 700; color: #141414;">{{ $p->formatted_price }}</span>
                                    @if($p->has_discount)
                                        <span style="font-size: 0.92rem; color: #8A8175; text-decoration: line-through; font-weight: 500;">₹{{ number_format($p->price, 0) }}</span>
                                        <span style="font-size: 0.78rem; font-weight: 800; color: #FFFFFF; background: linear-gradient(135deg, #B91C1C 0%, #DC2626 100%); padding: 3px 9px; border-radius: 5px; letter-spacing: 0.04em; box-shadow: 0 2px 5px rgba(185, 28, 28, 0.26); white-space: nowrap; display: inline-block;">{{ $p->discount_percent }}% OFF</span>
                                    @endif
                                </div>
                                <a href="{{ route('products.show', $p->slug) }}" class="btn-gold" style="font-size: 10px; padding: 7px 14px; text-transform: uppercase; letter-spacing: 1px;">
                                    View Piece →
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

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
                            <a href="{{ \App\Models\StoreSetting::get('social_profile_instagram_url', 'https://instagram.com/divingems') }}" target="_blank" class="btn-social-gold">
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
                            <a href="{{ \App\Models\StoreSetting::get('social_profile_youtube_url', 'https://youtube.com/@divingems') }}" target="_blank" class="btn-social-gold">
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
                            <a href="{{ \App\Models\StoreSetting::get('social_profile_facebook_url', 'https://facebook.com/divingems') }}" target="_blank" class="btn-social-gold">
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
