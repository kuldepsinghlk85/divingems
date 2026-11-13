@extends('layouts.app')

@section('title', 'Returns, Refunds & Cancellations Policy — DIVINGEMS')
@section('meta_description', 'Read our clear returns, refunds, transit damage claims, and order cancellation guidelines at DIVINGEMS.')

@section('content')

    <!-- Hero Header -->
    <section style="background: #141414; color: #FFF; padding: 60px 0 50px 0; border-bottom: 1px solid rgba(212, 175, 55, 0.3);">
        <div class="container-narrow text-center" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; margin-bottom: 12px;">
                STORE POLICY
            </div>
            <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 2.8rem; font-weight: 700; line-height: 1.2; color: #FFF; margin: 0 0 16px 0;">
                Returns, Refunds & Cancellations
            </h1>
            <div style="display: flex; align-items: center; justify-content: center; gap: 16px; color: #D4AF37; margin: 16px 0 20px 0;">
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
                <span>✦</span>
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
            </div>
            <p style="font-size: 1.05rem; color: #D6CEC1; line-height: 1.7; margin: 0 auto; max-width: 680px;">
                Clear, transparent, and fair policies for returns, arrival issues, replacements, and cancellations.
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
                    At DIVINGEMS, we take care to describe and package every product thoughtfully. We want you to feel clear and confident about your purchase. Because our collection includes personal, devotional and natural items, this policy outlines the conditions and steps for returns, refunds and cancellations.
                </p>
            </div>

            <!-- Policy Sections -->
            <div class="policy-body" style="font-size: 1rem; line-height: 1.8; color: #2B2824;">

                <!-- Section 1 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        1. Eligibility for Returns
                    </h2>
                    <p style="margin-bottom: 12px;">To be eligible for a return:</p>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>You must contact us within <strong>7 calendar days</strong> of the recorded delivery date.</li>
                        <li>The item must be unused, unworn and in the condition in which it arrived.</li>
                        <li>The item must be in its original packaging, with all labels, tags, protective wrapping, pouches, certificates and cards intact.</li>
                        <li>A proof of purchase (order confirmation or tax invoice) must accompany the request.</li>
                    </ul>
                </div>

                <!-- Section 2 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        2. Items That Cannot Be Returned
                    </h2>
                    <p style="margin-bottom: 12px;">Certain items cannot be accepted for return:</p>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li>Products that show signs of wear, alteration, resizing or use.</li>
                        <li>Items damaged due to mishandling, improper care, contact with chemicals, perfume or water after delivery.</li>
                        <li>Customised or personalised pieces, including custom sizes, custom bead counts or bespoke prayer arrangements.</li>
                        <li>Items clearly marked as Final Sale, Clearance or Non-Returnable on the product page.</li>
                        <li>Laboratory certificates or documentation returned separately from the accompanying item.</li>
                    </ul>
                </div>

                <!-- Section 3 -->
                <div style="margin-bottom: 40px; background: #FFFDF9; border: 1px solid #EAE0CE; border-radius: 6px; padding: 26px 26px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin: 0 0 14px 0;">
                        3. Damaged, Defective or Incorrect Items
                    </h2>
                    <p style="margin-bottom: 14px; color: #4A4641;">
                        Please inspect your parcel upon arrival. If an item arrives broken, defective or does not match what you ordered:
                    </p>
                    <ol style="padding-left: 20px; margin: 0 0 16px 0; color: #4A4641; display: flex; flex-direction: column; gap: 10px;">
                        <li>
                            <strong>Contact us</strong> at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a> within <strong>7 calendar days</strong> of delivery.
                        </li>
                        <li>
                            <strong>Include proof:</strong> Provide your order number, a brief description of the issue and clear photos or a short video showing the outer parcel, the shipping label and the specific damage or error. <em>An unboxing video recorded continuously from opening the sealed outer courier package is strongly recommended.</em>
                        </li>
                        <li>
                            <strong>Return Authorisation:</strong> Once we review the details, we will confirm whether the item should be returned and provide return shipping guidance.
                        </li>
                        <li>
                            <strong>Resolution:</strong> For verified transit damage or incorrect items, we will offer a replacement (subject to stock availability) or a full refund, including applicable shipping charges.
                        </li>
                    </ol>
                </div>

                <!-- Section 4 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        4. Cancellations
                    </h2>
                    <div style="margin-bottom: 14px;">
                        <strong style="color: #141414; display: block; margin-bottom: 4px;">Before Dispatch:</strong>
                        <p style="margin: 0; color: #4A4641;">
                            You may request cancellation of an order before it has been dispatched. Please email <a href="mailto:divingems@gmail.com" style="color: #A67C37;">divingems@gmail.com</a> as quickly as possible with your order number. If the order has not yet been processed for shipping, we will cancel the order and process a refund to your original payment method.
                        </p>
                    </div>
                    <div>
                        <strong style="color: #141414; display: block; margin-bottom: 4px;">After Dispatch:</strong>
                        <p style="margin: 0; color: #4A4641;">
                            Once an order has been collected by the courier, it cannot be cancelled in transit. You may follow our return process after the parcel is delivered, subject to return eligibility.
                        </p>
                    </div>
                </div>

                <!-- Section 5 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        5. Return Process
                    </h2>
                    <ol style="padding-left: 20px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 10px;">
                        <li><strong>Contact Us:</strong> Email <a href="mailto:divingems@gmail.com" style="color: #A67C37;">divingems@gmail.com</a> with your order number, the item(s) you wish to return and the reason for return.</li>
                        <li><strong>Review & Authorisation:</strong> We will review your request within 2 business days and, if eligible, provide return instructions and the return address.</li>
                        <li><strong>Pack Securely:</strong> Pack the item carefully in its original packaging with all documentation, certificates and protective padding to avoid transit damage.</li>
                        <li><strong>Dispatch:</strong> Send the parcel using a trackable courier service and share the tracking details with us. Return shipping costs are the customer's responsibility unless the return is due to transit damage, defect or an error on our part.</li>
                    </ol>
                </div>

                <!-- Section 6 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        6. Refunds
                    </h2>
                    <ul style="padding-left: 22px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 8px;">
                        <li><strong>Inspection:</strong> Once your return is received, we will inspect the item and notify you by email regarding the approval or rejection of your refund.</li>
                        <li><strong>Approval:</strong> If approved, your refund will be processed to the original payment method within <strong>5–7 business days</strong>.</li>
                        <li><strong>Bank Processing Time:</strong> Depending on your card issuer or bank, the credit may take an additional <strong>2–5 business days</strong> to reflect on your account.</li>
                        <li><strong>Shipping Charges:</strong> Original shipping fees (if any) are non-refundable, except where the return is due to our error or transit damage.</li>
                    </ul>
                </div>

                <!-- Section 7 -->
                <div style="margin-bottom: 40px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.6rem; font-weight: 700; color: #141414; margin-bottom: 14px; border-bottom: 1px solid #EAE0CE; padding-bottom: 8px;">
                        7. Late or Missing Refunds
                    </h2>
                    <p style="margin-bottom: 8px; color: #4A4641;">If you have not received your refund within the expected timeframe:</p>
                    <ol style="padding-left: 20px; margin: 0; color: #4A4641; display: flex; flex-direction: column; gap: 6px;">
                        <li>Check your bank account or payment provider statement again.</li>
                        <li>Contact your bank or credit card issuer; processing times can vary.</li>
                        <li>If you have done this and still have not received your refund, contact us at <a href="mailto:divingems@gmail.com" style="color: #A67C37;">divingems@gmail.com</a>.</li>
                    </ol>
                </div>

                <!-- Section 8 Contact Box -->
                <div style="background: #FAF7F2; border: 1px solid #EAE0CE; border-radius: 6px; padding: 26px 28px;">
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #141414; margin: 0 0 10px 0;">
                        Contact Us About Returns
                    </h2>
                    <p style="margin: 0 0 12px 0; color: #4A4641;">
                        For questions regarding returns, refunds or cancellations:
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
