@extends('layouts.app')

@section('title', 'Disclaimer — DIVINGEMS.com')
@section('meta_description', 'Read the official DIVINGEMS.com Disclaimer regarding spiritual, holistic, and personal wellness products.')

@section('content')

    <!-- Themed Hero Header -->
    @include('partials.page_header_theme', [
        'page' => 'privacy',
        'badge' => 'LEGAL & POLICY',
        'title' => 'Disclaimer',
        'subtitle' => 'Last Updated: December 2026'
    ])

    <!-- Disclaimer Content -->
    <section style="background: #FFF; padding: 60px 0 80px 0;">
        <div class="container-narrow" style="max-width: 840px; margin: 0 auto; padding: 0 20px;">

            <!-- Overview Box -->
            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-left: 4px solid #A67C37; border-radius: 4px; padding: 24px 28px; margin-bottom: 40px;">
                <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: #8A6418; margin-bottom: 8px;">
                    Last Updated: December 2026
                </div>
                <p style="margin: 0; font-size: 1rem; line-height: 1.8; color: #2B2824;">
                    The information, products, and services provided by <strong>DIVINGEMS.com</strong> (&ldquo;we,&rdquo; &ldquo;us,&rdquo; or &ldquo;our&rdquo;) on our website are for general informational, spiritual, and personal wellness purposes only. All items&mdash;including natural crystal bracelets, tumbled stones, gemstones, yantras, malas, and puja essentials&mdash;are sold as spiritual and holistic tools.
                </p>
            </div>

            <!-- Policy Sections -->
            <div class="policy-body" style="font-size: 1rem; line-height: 1.8; color: #2B2824;">

                <div style="margin-bottom: 36px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.7rem; font-weight: 700; color: #141414; margin-bottom: 16px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        No Medical, Legal, or Financial Advice
                    </h2>

                    <div style="margin-bottom: 22px;">
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin-bottom: 6px;">
                            Not a Substitute for Professional Care
                        </h3>
                        <p style="margin: 0; color: #4A4641;">
                            Crystals, gemstones, and spiritual remedies are not intended to diagnose, treat, cure, or prevent any medical, psychological, or physical health condition. Always seek the advice of a qualified physician or healthcare provider regarding any medical condition.
                        </p>
                    </div>

                    <div>
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.3rem; font-weight: 700; color: #141414; margin-bottom: 6px;">
                            No Guaranteed Outcomes
                        </h3>
                        <p style="margin: 0; color: #4A4641;">
                            While many customers use crystals, numerology bracelets, and Vastu items for mindfulness, prosperity, and emotional balance, spiritual experiences are subjective. <strong>DIVINGEMS.com</strong> makes no guarantees regarding specific financial, astrological, health, or personal results.
                        </p>
                    </div>
                </div>

                <!-- Contact Box -->
                <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 24px 28px;">
                    <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; font-weight: 700; color: #141414; margin: 0 0 8px 0;">
                        Questions About This Disclaimer
                    </h3>
                    <p style="margin: 0; font-size: 0.94rem; color: #4A4641; line-height: 1.75;">
                        If you have any questions regarding our products or this disclaimer, please contact us at
                        <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a>
                        or call <a href="tel:+919194269505" style="color: #A67C37; font-weight: 600;">+91 9194269505</a>.
                    </p>
                </div>

            </div>
        </div>
    </section>

@endsection
