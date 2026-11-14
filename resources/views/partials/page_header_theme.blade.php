@php
    $pageKey = $page ?? 'general';
    $theme = \App\Models\StoreSetting::get("header_theme_{$pageKey}", \App\Models\StoreSetting::get("header_theme_global", 'sacred_mandala'));
    $customImg = \App\Models\StoreSetting::get("header_custom_img_{$pageKey}", '');
    $overlayOpacity = \App\Models\StoreSetting::get("header_overlay_{$pageKey}", '0.35');

    // Allow overriding via parameters
    $badgeText = $badge ?? \App\Models\StoreSetting::get("header_badge_{$pageKey}", '');
    $titleText = $title ?? \App\Models\StoreSetting::get("header_title_{$pageKey}", '');
    $subtitleText = $subtitle ?? \App\Models\StoreSetting::get("header_subtitle_{$pageKey}", '');

    // Theme Styles Resolver
    $bgColor = '#141414';
    $textColor = '#FFFFFF';
    $subColor = '#D6CEC1';
    $accentColor = '#D4AF37';
    $bgImg = asset('images/themes/sacred-mandala-dark.svg');
    $overlayBg = "rgba(0, 0, 0, {$overlayOpacity})";

    if ($theme === 'sacred_mandala') {
        $bgImg = asset('images/themes/sacred-mandala-dark.svg');
        $bgColor = '#141414';
        $textColor = '#FFFFFF';
        $subColor = '#D6CEC1';
        $accentColor = '#D4AF37';
    } elseif ($theme === 'celestial_zodiac') {
        $bgImg = asset('images/themes/celestial-zodiac-navy.svg');
        $bgColor = '#0A1526';
        $textColor = '#FFFFFF';
        $subColor = '#CBD5E1';
        $accentColor = '#FFE57F';
    } elseif ($theme === 'alabaster_marble') {
        $bgImg = asset('images/themes/alabaster-marble-gold.svg');
        $bgColor = '#FAF7F2';
        $textColor = '#141414';
        $subColor = '#4A4641';
        $accentColor = '#8A6418';
        $overlayBg = "rgba(255, 255, 255, {$overlayOpacity})";
    } elseif ($theme === 'royal_obsidian') {
        $bgImg = asset('images/themes/royal-obsidian.svg');
        $bgColor = '#121212';
        $textColor = '#FFFFFF';
        $subColor = '#E2E8F0';
        $accentColor = '#D4AF37';
    } elseif ($theme === 'custom_banner' && !empty($customImg)) {
        $bgImg = asset($customImg);
        $bgColor = '#141414';
        $textColor = '#FFFFFF';
        $subColor = '#D6CEC1';
        $accentColor = '#D4AF37';
    }
@endphp

<!-- Page Themed Hero Header (Dynamic Theme Background) -->
<section class="page-themed-hero-header" style="background: {{ $bgColor }} url('{{ $bgImg }}') center/cover no-repeat; position: relative; color: {{ $textColor }}; padding: 75px 0 65px 0; border-bottom: 2px solid {{ $accentColor }}; overflow: hidden;">
    <!-- Ambient Overlay for crystal clear readability -->
    <div style="position: absolute; inset: 0; background: {{ $overlayBg }}; pointer-events: none; z-index: 1;"></div>
    
    <!-- Top & Bottom Golden Shimmer Accent Lines -->
    <div style="position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, {{ $accentColor }}, transparent); z-index: 2;"></div>
    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, {{ $accentColor }}, transparent); z-index: 2;"></div>

    <div class="container-narrow text-center" style="max-width: 860px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 3;">
        @if(!empty($badgeText))
            <div style="display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 2.2px; text-transform: uppercase; color: {{ $accentColor }}; margin-bottom: 14px; background: rgba(0,0,0,0.3); padding: 4px 14px; border-radius: 20px; border: 1px solid rgba(212,175,55,0.35); backdrop-filter: blur(4px);">
                {{ $badgeText }}
            </div>
        @endif

        <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 3.2rem; font-weight: 700; line-height: 1.18; color: {{ $textColor }}; margin: 0 0 16px 0; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
            {!! $titleText !!}
        </h1>

        <div style="display: flex; align-items: center; justify-content: center; gap: 16px; color: {{ $accentColor }}; margin: 16px 0 20px 0;">
            <span style="height: 1px; width: 60px; background: {{ $accentColor }}; opacity: 0.8;"></span>
            <span style="font-size: 14px;">✦</span>
            <span style="height: 1px; width: 60px; background: {{ $accentColor }}; opacity: 0.8;"></span>
        </div>

        @if(!empty($subtitleText))
            <p style="font-size: 1.12rem; color: {{ $subColor }}; line-height: 1.75; margin: 0 auto; max-width: 720px; text-shadow: 0 1px 4px rgba(0,0,0,0.4);">
                {!! $subtitleText !!}
            </p>
        @endif

        {{ $slot ?? '' }}
    </div>
</section>
