@extends('layouts.app')

@section('title', 'Shipping & Delivery Policy — DIVINGEMS')
@section('meta_description', 'Learn about DIVINGEMS order processing, dispatch schedules, transit times across India, and courier tracking details.')

@section('content')

    <!-- Hero Header -->
    <section style="background: #141414; color: #FFF; padding: 60px 0 50px 0; border-bottom: 1px solid rgba(212, 175, 55, 0.3);">
        <div class="container-narrow text-center" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; margin-bottom: 12px;">
                DELIVERY INFORMATION
            </div>
            <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.8rem; font-weight: 700; line-height: 1.2; color: #FFF; margin: 0 0 16px 0;">
                Shipping & Delivery Policy
            </h1>
            <div style="display: flex; align-items: center; justify-content: center; gap: 16px; color: #D4AF37; margin: 16px 0 20px 0;">
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
                <span>✦</span>
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
            </div>
            <p style="font-size: 1.05rem; color: #D6CEC1; line-height: 1.7; margin: 0 auto; max-width: 680px;">
                Carefully packaged, securely insured, and delivered across India through leading courier partners.
            </p>
        </div>
    </section>

    <!-- Policy Content -->
    <section style="background: #FFF; padding: 60px 0 80px 0;">
        <div class="container-narrow" style="max-width: 840px; margin: 0 auto; padding: 0 20px;">

            <!-- Overview Box -->
            <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-left: 4px solid #A67C37; border-radius: 4px; padding: 24px 28px; margin-bottom: 40px;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.4rem; font-weight: 700; color: #141414; margin: 0 0 10px 0;">
                    Overview
                </h3>
                <p style="margin: 0; font-size: 0.98rem; line-height: 1.75; color: #4A4641;">
                    DIVINGEMS delivers orders across serviceable pin codes in India through reputed courier partners. We package each item with care to ensure it reaches you safely. This policy outlines our processing times, delivery expectations and shipping terms.
                </p>
            </div>

            <!-- Policy Sections -->
            <div class="policy-body" style="font-size: 1rem; line-height: 1.8; color: #2B2824;">

                <!-- Section 1 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        1. Service Coverage
                    </h2>
                    <p style="margin-bottom: 12px; color: #4A4641;">
                        We currently deliver within India to locations serviced by our courier partners. If a destination pin code is temporarily unserviceable, our system will notify you at checkout or our team will contact you promptly.
                    </p>
                    <p style="margin: 0; color: #4A4641;">
                        For international shipping enquiries, please contact us at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a>.
                    </p>
                </div>

                <!-- Section 2 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        2. Order Processing & Dispatch
                    </h2>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 10px;">
                        <li><strong>In-stock items:</strong> Typically processed and dispatched within <strong>1–2 business days</strong> (Monday to Saturday, excluding public holidays).</li>
                        <li><strong>Certified & Custom Items:</strong> Orders with laboratory certification or bespoke arrangements may require 1–3 additional business days for verification and packaging. Any extended processing time will be stated on the listing or communicated by email.</li>
                        <li><strong>Sundays & Holidays:</strong> Orders placed on Sundays or public holidays are processed on the following business day.</li>
                    </ul>
                </div>

                <!-- Section 3 Timeline Cards -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        3. Delivery Timelines
                    </h2>
                    <p style="margin-bottom: 16px; color: #4A4641;">
                        Once dispatched, estimated delivery transit times across India are:
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-bottom: 16px;">
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 20px; text-align: center;">
                            <div style="font-size: 11px; font-weight: 700; color: #8A6418; letter-spacing: 1px; text-transform: uppercase;">METRO CITIES</div>
                            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2rem; font-weight: 700; color: #141414; margin: 6px 0;">2–4 Days</div>
                            <div style="font-size: 0.85rem; color: #736B63;">Delhi NCR, Mumbai, Bengaluru, etc.</div>
                        </div>
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 20px; text-align: center;">
                            <div style="font-size: 11px; font-weight: 700; color: #8A6418; letter-spacing: 1px; text-transform: uppercase;">OTHER URBAN AREAS</div>
                            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2rem; font-weight: 700; color: #141414; margin: 6px 0;">3–6 Days</div>
                            <div style="font-size: 0.85rem; color: #736B63;">State capitals & major tier 2/3 cities</div>
                        </div>
                        <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 20px; text-align: center;">
                            <div style="font-size: 11px; font-weight: 700; color: #8A6418; letter-spacing: 1px; text-transform: uppercase;">REGIONAL & REMOTE</div>
                            <div style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2rem; font-weight: 700; color: #141414; margin: 6px 0;">5–8 Days</div>
                            <div style="font-size: 0.85rem; color: #736B63;">Interior districts & remote pin codes</div>
                        </div>
                    </div>

                    <p style="font-size: 0.9rem; color: #736B63; margin: 0;">
                        <em>Note: Estimated delivery dates provided at checkout or via tracking are indicative. Unforeseen courier delays, weather disruptions or operational restrictions may occasionally affect transit times.</em>
                    </p>
                </div>

                <!-- Section 4 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        4. Shipping Charges
                    </h2>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>Standard shipping charges are calculated at checkout based on destination pin code, parcel weight and order value.</li>
                        <li>Any applicable promotional free-shipping threshold will be shown in your shopping cart before payment.</li>
                    </ul>
                </div>

                <!-- Section 5 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        5. Order Tracking
                    </h2>
                    <p style="margin-bottom: 10px; color: #4A4641;">Once your parcel is handed to the courier partner:</p>
                    <ul style="padding-left: 22px; margin: 0 0 14px 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>You will receive a dispatch notification by email or SMS containing your courier tracking number and a tracking link.</li>
                        <li>You can also track your shipment using the <a href="{{ route('order.track') }}" style="color: #A67C37; font-weight: 600;">Track Your Order</a> page on our website with your order number.</li>
                        <li>Please allow up to 24 hours for the courier's system to update tracking status after dispatch.</li>
                    </ul>
                </div>

                <!-- Section 6 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        6. Delivery Attempts & Undelivered Parcels
                    </h2>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>Our courier partners typically make up to <strong>2–3 delivery attempts</strong>.</li>
                        <li>Please ensure that your contact number and full address (including landmarks and correct pin code) are entered accurately at checkout.</li>
                        <li>If a parcel is returned to us due to an incorrect address, recipient unavailability after multiple attempts or refusal to accept without valid cause, re-dispatch charges may apply.</li>
                    </ul>
                </div>

                <!-- Section 7 -->
                <div style="margin-bottom: 40px; background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 6px; padding: 24px 26px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #141414; margin: 0 0 12px 0;">
                        7. Damaged Parcels Upon Delivery
                    </h2>
                    <ul style="padding-left: 20px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>If the outer courier carton or seal appears significantly tampered with or damaged upon delivery, please note the condition with the delivery agent before signing, or refuse the parcel and take clear photos.</li>
                        <li>Contact us at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a> within <strong>24–48 hours</strong> of delivery so that we can take prompt action with the courier.</li>
                        <li>Please retain all original packaging materials until the issue is resolved.</li>
                    </ul>
                </div>

                <!-- Contact Box -->
                <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 26px 28px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #141414; margin: 0 0 10px 0;">
                        Contact Us About Shipping
                    </h2>
                    <p style="margin: 0 0 12px 0; color: #4A4641;">
                        For shipping or delivery questions:
                    </p>
                    <div style="font-size: 0.95rem; color: #141414; line-height: 1.8;">
                        <strong>DIVINGEMS Customer Care</strong><br>
                        Email: <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a><br>
                        Website: <a href="https://www.divingems.com" style="color: #A67C37;">www.divingems.com</a><br>
                        Business hours: Monday to Saturday, 10:00 AM – 6:00 PM IST
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
