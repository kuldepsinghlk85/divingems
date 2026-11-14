@php
    $missionActive = \App\Models\StoreSetting::get('mission_section_active', '1');
    $missionTitle = \App\Models\StoreSetting::get('mission_title', 'Our Mission');
    $missionBadge = \App\Models\StoreSetting::get('mission_badge', 'DIVINGEMS PHILOSOPHY');
    
    // Pillar 1: Missions
    $p1Heading = \App\Models\StoreSetting::get('mission_p1_heading', 'Missions');
    $p1Text = \App\Models\StoreSetting::get('mission_p1_text', '<strong>DIVINGEMS</strong> mission is to show that real change does not come from blind rituals, but from <strong>awareness and intent</strong>. Through genuine remedies and simple guidance, we help people understand the true logic behind ancient practices and use them to bring healing, clarity, and peace into their lives.');
    
    // Pillar 2: Vision
    $p2Heading = \App\Models\StoreSetting::get('mission_p2_heading', 'Vision');
    $p2Text = \App\Models\StoreSetting::get('mission_p2_text', 'Our vision is to create a world where <strong>spirituality is seen as a science of energy and consciousness</strong>—free from fear and superstition. A world where remedies are not seen as miracles, but as supportive tools that help people grow, manifest their goals, and find inner peace.');

    // Pillar 3: Values
    $p3Heading = \App\Models\StoreSetting::get('mission_p3_heading', 'Values');
    $p3Text = \App\Models\StoreSetting::get('mission_p3_text', '<strong>DIVINGEMS</strong> believes that remedies only work when combined with <strong>belief and intent</strong>. We value honesty, compassion, and balance, making spirituality simple and free from fear. For us, every bead, fast, mantra, or gemstone is meaningful only when it awakens strength within and helps people walk their spiritual journey with awareness and confidence.');

    // Diamond 1 (Top): Vastu
    $d1Img = \App\Models\StoreSetting::get('mission_diamond_1_img', 'images/about/vastu-purusha-mandala.jpg');
    $d1Badge = \App\Models\StoreSetting::get('mission_diamond_1_badge', 'VASTU MANDALA');
    $d1Title = \App\Models\StoreSetting::get('mission_diamond_1_title', 'Vastu Purusha Mandala & Sacred Geometry');

    // Diamond 2 (Left): Loose Gemstones
    $d2Img = \App\Models\StoreSetting::get('mission_diamond_2_img', 'images/about/loose-gemstones-crystals.jpg');
    $d2Badge = \App\Models\StoreSetting::get('mission_diamond_2_badge', 'NATURAL GEMSTONES');
    $d2Title = \App\Models\StoreSetting::get('mission_diamond_2_title', 'Certified Natural Gemstones & Crystals');

    // Diamond 3 (Right): Zodiac Wheel
    $d3Img = \App\Models\StoreSetting::get('mission_diamond_3_img', 'images/about/astrology-zodiac-wheel.jpg');
    $d3Badge = \App\Models\StoreSetting::get('mission_diamond_3_badge', 'ZODIAC HARMONY');
    $d3Title = \App\Models\StoreSetting::get('mission_diamond_3_title', 'Zodiac Astrology & Planetary Harmonies');

    // Diamond 4 (Bottom): Numerology
    $d4Img = \App\Models\StoreSetting::get('mission_diamond_4_img', 'images/about/numerology-sacred-matrix.jpg');
    $d4Badge = \App\Models\StoreSetting::get('mission_diamond_4_badge', 'VEDIC NUMEROLOGY');
    $d4Title = \App\Models\StoreSetting::get('mission_diamond_4_title', 'Sacred Vedic Numerology Yantra');
@endphp

@if($missionActive == '1')
<!-- ==========================================================================
     DIVINGEMS SACRED MISSION, VISION & VALUES WITH DIAMOND SHOWCASE
     ========================================================================== -->
<section class="sacred-mission-section">
    <div class="container-wide">
        <!-- Section Header with Tri-Diamond Divider Line -->
        <div class="sacred-mission-header">
            <div class="sacred-mission-header-flex">
                <h2 class="sacred-mission-title">{{ $missionTitle }}</h2>
                <div class="mission-tri-diamond-divider">
                    <span class="mission-divider-line"></span>
                    <span class="mission-diamond-pip">◆</span>
                    <span class="mission-diamond-pip gold-pip">◆</span>
                    <span class="mission-diamond-pip">◆</span>
                    <span class="mission-divider-line"></span>
                </div>
            </div>
        </div>

        <!-- Main 2-Column Grid -->
        <div class="sacred-mission-grid">
            <!-- Left Column: Mission, Vision, Values -->
            <div class="mission-pillars-list">
                <!-- 1. Missions -->
                <div class="mission-pillar-card">
                    <div class="pillar-diamond-icon-wrap" title="{{ $p1Heading }}">
                        <svg class="pillar-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <path d="m9 14 2 2 4-4"></path>
                        </svg>
                    </div>
                    <div class="mission-pillar-content">
                        <h3 class="mission-pillar-heading">{{ $p1Heading }}</h3>
                        <div class="mission-pillar-text">
                            {!! $p1Text !!}
                        </div>
                    </div>
                </div>

                <!-- 2. Vision -->
                <div class="mission-pillar-card">
                    <div class="pillar-diamond-icon-wrap" title="{{ $p2Heading }}">
                        <svg class="pillar-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                            <line x1="12" y1="2" x2="12" y2="4"></line>
                            <line x1="12" y1="20" x2="12" y2="22"></line>
                            <line x1="2" y1="12" x2="4" y2="12"></line>
                            <line x1="20" y1="12" x2="22" y2="12"></line>
                        </svg>
                    </div>
                    <div class="mission-pillar-content">
                        <h3 class="mission-pillar-heading">{{ $p2Heading }}</h3>
                        <div class="mission-pillar-text">
                            {!! $p2Text !!}
                        </div>
                    </div>
                </div>

                <!-- 3. Values -->
                <div class="mission-pillar-card">
                    <div class="pillar-diamond-icon-wrap" title="{{ $p3Heading }}">
                        <svg class="pillar-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="6 3 18 3 22 9 12 22 2 9"></polygon>
                            <line x1="2" y1="9" x2="22" y2="9"></line>
                            <line x1="12" y1="22" x2="6" y2="9"></line>
                            <line x1="12" y1="22" x2="18" y2="9"></line>
                            <line x1="12" y1="3" x2="18" y2="9"></line>
                            <line x1="12" y1="3" x2="6" y2="9"></line>
                        </svg>
                    </div>
                    <div class="mission-pillar-content">
                        <h3 class="mission-pillar-heading">{{ $p3Heading }}</h3>
                        <div class="mission-pillar-text">
                            {!! $p3Text !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Diamond Rotated Showcase Collage -->
            <div class="mission-diamonds-showcase" aria-label="DIVINGEMS Sacred Vedic Dimensions">
                <!-- Diamond 1 (Top): Vastu Purusha Mandala -->
                <div class="diamond-tile diamond-tile-vastu" title="{{ $d1Title }}">
                    <img src="{{ asset($d1Img) }}" alt="{{ $d1Title }}">
                    <span class="diamond-tag-badge">{{ $d1Badge }}</span>
                </div>

                <!-- Diamond 2 (Center-Left): Loose Sparkling Gemstones -->
                <div class="diamond-tile diamond-tile-gems" title="{{ $d2Title }}">
                    <img src="{{ asset($d2Img) }}" alt="{{ $d2Title }}">
                    <span class="diamond-tag-badge">{{ $d2Badge }}</span>
                </div>

                <!-- Diamond 3 (Large Right): Celestial Astrology & Zodiac Wheel -->
                <div class="diamond-tile diamond-tile-astrology" title="{{ $d3Title }}">
                    <img src="{{ asset($d3Img) }}" alt="{{ $d3Title }}">
                    <span class="diamond-tag-badge">{{ $d3Badge }}</span>
                </div>

                <!-- Diamond 4 (Bottom-Center): Sacred Numerology & Yantra Matrix -->
                <div class="diamond-tile diamond-tile-numerology" title="{{ $d4Title }}">
                    <img src="{{ asset($d4Img) }}" alt="{{ $d4Title }}">
                    <span class="diamond-tag-badge">{{ $d4Badge }}</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
