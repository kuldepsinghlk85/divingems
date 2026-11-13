@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQ) — DIVINGEMS')
@section('meta_description', 'Find answers to common questions about DIVINGEMS crystals, gemstones, certifications, order dispatch, shipping, returns, and gemstone care.')

@section('content')

    <!-- Hero Header -->
    <section style="background: #141414; color: #FFF; padding: 60px 0 50px 0; border-bottom: 1px solid rgba(212, 175, 55, 0.3);">
        <div class="container-narrow text-center" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; margin-bottom: 12px;">
                HELP & CUSTOMER GUIDANCE
            </div>
            <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 3rem; font-weight: 700; line-height: 1.15; color: #FFF; margin: 0 0 16px 0;">
                Frequently Asked Questions
            </h1>
            <div style="display: flex; align-items: center; justify-content: center; gap: 16px; color: #D4AF37; margin: 16px 0 20px 0;">
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
                <span>✦</span>
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
            </div>
            <p style="font-size: 1.05rem; color: #D6CEC1; line-height: 1.7; margin: 0 auto; max-width: 680px;">
                Clear information on our collection, certifications, orders, delivery, and care instructions to help you shop with confidence.
            </p>
        </div>
    </section>

    <!-- Main FAQ Content -->
    <section style="background: #FAF7F2; padding: 60px 0 80px 0;">
        <div class="container-narrow" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
            
            <!-- Quick Category Filter Pills -->
            <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin-bottom: 36px;" id="faqFilters">
                <button type="button" class="faq-filter-btn active" data-filter="all" style="padding: 9px 20px; font-size: 13px; font-weight: 600; border-radius: 30px; border: 1px solid #141414; background: #141414; color: #FFF; cursor: pointer; transition: all 0.2s;">
                    All Questions (18)
                </button>
                <button type="button" class="faq-filter-btn" data-filter="products" style="padding: 9px 20px; font-size: 13px; font-weight: 600; border-radius: 30px; border: 1px solid #D8CFC4; background: #FFF; color: #333; cursor: pointer; transition: all 0.2s;">
                    Collection & Materials
                </button>
                <button type="button" class="faq-filter-btn" data-filter="orders" style="padding: 9px 20px; font-size: 13px; font-weight: 600; border-radius: 30px; border: 1px solid #D8CFC4; background: #FFF; color: #333; cursor: pointer; transition: all 0.2s;">
                    Orders & Shipping
                </button>
                <button type="button" class="faq-filter-btn" data-filter="returns" style="padding: 9px 20px; font-size: 13px; font-weight: 600; border-radius: 30px; border: 1px solid #D8CFC4; background: #FFF; color: #333; cursor: pointer; transition: all 0.2s;">
                    Returns & Refunds
                </button>
                <button type="button" class="faq-filter-btn" data-filter="care" style="padding: 9px 20px; font-size: 13px; font-weight: 600; border-radius: 30px; border: 1px solid #D8CFC4; background: #FFF; color: #333; cursor: pointer; transition: all 0.2s;">
                    Care & Support
                </button>
            </div>

            <!-- FAQ Accordion List -->
            <div class="faq-accordion-list" style="display: flex; flex-direction: column; gap: 16px;">
                
                <!-- Q1 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>1. What products do you offer?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        We offer crystal bracelets, natural and treated gemstones, sacred malas, Vastu items, Feng Shui accessories and spiritual gifts.
                    </div>
                </div>

                <!-- Q2 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>2. Are all your products natural?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Many of our products are made from natural stones and materials, but our range also includes treated, manufactured or mixed-material items. Where a piece is treated or synthetic, that is stated in its product description.
                    </div>
                </div>

                <!-- Q3 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>3. Are your gemstones and crystals certified?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Certain products are offered with a laboratory certificate. Where certification is available, the listing describes the scope of the report and what documentation is included. Not all products are laboratory-certified.
                    </div>
                </div>

                <!-- Q4 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>4. How do I know the size of a bracelet or mala?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Each listing includes bead size (in millimetres), approximate inner circumference or length, and the stringing material used (such as elastic cord or knotted thread).
                    </div>
                </div>

                <!-- Q5 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>5. Will the item I receive look identical to the photo?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Natural stones vary in colour depth, pattern, inclusions and surface texture. We aim to show representative photographs, but subtle differences are normal and part of the character of natural materials.
                    </div>
                </div>

                <!-- Q6 -->
                <div class="faq-item" data-category="products" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>6. Do you guarantee specific astrological or spiritual results?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        No. We share traditional associations and cultural context for interest and devotional purpose, but we do not make claims of guaranteed health, wealth, relationship or life outcomes.
                    </div>
                </div>

                <!-- Q7 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>7. How do I place an order?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Select your items, add them to your cart, proceed to checkout and enter your shipping and payment details. You will receive an order confirmation email once your payment is confirmed.
                    </div>
                </div>

                <!-- Q8 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>8. Which payment methods do you accept?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        We accept major debit and credit cards, UPI, net banking and popular digital wallets through our secure payment gateway. Cash on Delivery (COD) availability, if any, is indicated at checkout.
                    </div>
                </div>

                <!-- Q9 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>9. How long does dispatch take?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        In-stock orders are typically dispatched within 1–2 business days. If an item requires extra preparation or certification verification, that will be noted on the product page or communicated by email.
                    </div>
                </div>

                <!-- Q10 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>10. How can I track my parcel?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Once dispatched, you will receive a tracking link by email or SMS. You can also track your order through the tracking link on our website with your order number.
                    </div>
                </div>

                <!-- Q11 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>11. What are your delivery charges?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Delivery charges are calculated at checkout based on destination and order value. Any promotional free-shipping threshold will be displayed in your cart.
                    </div>
                </div>

                <!-- Q12 -->
                <div class="faq-item" data-category="orders" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>12. Do you ship internationally?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        We currently focus on domestic shipping within India. For international delivery enquiries, please email us directly at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600; text-decoration: underline;">divingems@gmail.com</a>.
                    </div>
                </div>

                <!-- Q13 -->
                <div class="faq-item" data-category="returns" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>13. What should I do if my parcel arrives damaged or incorrect?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Please contact us at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a> within 7 calendar days of delivery with your order number and photographs or an unboxing video of the parcel and damaged item. We will review and arrange a replacement or refund as appropriate.
                    </div>
                </div>

                <!-- Q14 -->
                <div class="faq-item" data-category="returns" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>14. What is your return window?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Please review our full <a href="{{ route('returns') }}" style="color: #A67C37; font-weight: 600; text-decoration: underline;">Returns, Refunds & Cancellations Policy</a> for return eligibility, deadlines and process details. Because of the nature of spiritual and devotional items, specific conditions apply.
                    </div>
                </div>

                <!-- Q15 -->
                <div class="faq-item" data-category="returns" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>15. How long do refunds take?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Once an approved return is received and inspected, refunds are processed within 5–7 business days to the original payment method. Depending on your bank or payment provider, credit may take an additional 2–5 business days to appear.
                    </div>
                </div>

                <!-- Q16 -->
                <div class="faq-item" data-category="care" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>16. How do I care for my crystal bracelets and malas?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Wipe gently with a soft dry cloth. Keep away from perfumes, lotions, harsh cleaning chemicals, swimming pools and prolonged direct sunlight. When not wearing, store in a dry pouch or box.
                    </div>
                </div>

                <!-- Q17 -->
                <div class="faq-item" data-category="returns" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>17. Can I cancel my order?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Orders can be cancelled before dispatch by emailing <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600;">divingems@gmail.com</a> with your order number. Once handed over to the courier, an order cannot be cancelled; it must follow the standard return process upon delivery.
                    </div>
                </div>

                <!-- Q18 -->
                <div class="faq-item" data-category="care" style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03);">
                    <button type="button" class="faq-question-btn" style="width: 100%; text-align: left; padding: 22px 26px; background: transparent; border: none; font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #141414; display: flex; justify-content: space-between; align-items: center; cursor: pointer;">
                        <span>18. How can I reach customer support?</span>
                        <span class="faq-icon" style="font-size: 18px; color: #A67C37; font-weight: 400; transition: transform 0.25s;">+</span>
                    </button>
                    <div class="faq-answer" style="display: none; padding: 0 26px 22px 26px; color: #4A4641; font-size: 0.98rem; line-height: 1.75; border-top: 1px solid #F3EDE3;">
                        Email us at <a href="mailto:divingems@gmail.com" style="color: #A67C37; font-weight: 600; text-decoration: underline;">divingems@gmail.com</a>. We aim to reply within 1–2 business days, Monday to Saturday.
                    </div>
                </div>

            </div>

            <!-- Still Have Questions Banner -->
            <div style="margin-top: 50px; background: #141414; border: 1px solid #D4AF37; border-radius: 8px; padding: 36px 30px; text-align: center; color: #FFF;">
                <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.8rem; font-weight: 700; margin: 0 0 10px 0; color: #FFF;">
                    Have a Question Not Answered Here?
                </h3>
                <p style="color: #D6CEC1; font-size: 0.95rem; margin-bottom: 22px; max-width: 580px; margin-left: auto; margin-right: auto;">
                    We are always here to assist with product specifications, order tracking, and bespoke consultations.
                </p>
                <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                    <a href="{{ route('contact') }}" style="display: inline-block; padding: 12px 28px; background: #A67C37; color: #FFF; font-weight: 600; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; border-radius: 4px; text-decoration: none;">
                        Contact Us
                    </a>
                    <a href="mailto:divingems@gmail.com" style="display: inline-block; padding: 12px 28px; background: transparent; border: 1px solid #D4AF37; color: #D4AF37; font-weight: 600; font-size: 13px; letter-spacing: 1px; text-transform: uppercase; border-radius: 4px; text-decoration: none;">
                        Email Support
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Accordion and Filter Interactive Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Accordion toggle
            const items = document.querySelectorAll('.faq-item');
            items.forEach(item => {
                const btn = item.querySelector('.faq-question-btn');
                const ans = item.querySelector('.faq-answer');
                const icon = item.querySelector('.faq-icon');

                btn.addEventListener('click', function () {
                    const isOpen = ans.style.display === 'block';
                    
                    // Close all others optionally or allow multi-expand
                    if (isOpen) {
                        ans.style.display = 'none';
                        icon.textContent = '+';
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        ans.style.display = 'block';
                        icon.textContent = '−';
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });

            // Category filter
            const filterBtns = document.querySelectorAll('.faq-filter-btn');
            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    filterBtns.forEach(b => {
                        b.style.background = '#FFF';
                        b.style.color = '#333';
                        b.style.borderColor = '#D8CFC4';
                    });
                    btn.style.background = '#141414';
                    btn.style.color = '#FFF';
                    btn.style.borderColor = '#141414';

                    const filter = btn.dataset.filter;
                    items.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = 'block';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

@endsection
