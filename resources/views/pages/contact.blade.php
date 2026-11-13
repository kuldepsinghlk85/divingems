@extends('layouts.app')

@section('title', 'Contact Us — We are here to help — DIVINGEMS')
@section('meta_description', 'Get in touch with the DIVINGEMS team for product enquiries, sizing questions, order updates, returns, or bespoke consultations.')

@section('content')

    <!-- Hero Header -->
    <section style="background: #141414; color: #FFF; padding: 60px 0 50px 0; border-bottom: 1px solid rgba(212, 175, 55, 0.3);">
        <div class="container-narrow text-center" style="max-width: 820px; margin: 0 auto; padding: 0 20px;">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #D4AF37; margin-bottom: 12px;">
                CUSTOMER SUPPORT & CONSULTATIONS
            </div>
            <h1 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 3rem; font-weight: 700; line-height: 1.15; color: #FFF; margin: 0 0 16px 0;">
                We are here to help.
            </h1>
            <div style="display: flex; align-items: center; justify-content: center; gap: 16px; color: #D4AF37; margin: 16px 0 20px 0;">
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
                <span>✦</span>
                <span style="height: 1px; width: 60px; background: #D4AF37;"></span>
            </div>
            <p style="font-size: 1.05rem; color: #D6CEC1; line-height: 1.7; margin: 0 auto; max-width: 680px;">
                Whether you have a question about a product, want to know more about materials and sizing, need help with an existing order or wish to enquire about returns, please reach out to us. We aim to reply to all enquiries within 1–2 business days.
            </p>
        </div>
    </section>

    <!-- Main Section: Form & Info -->
    <section style="background: #FAF7F2; padding: 60px 0 80px 0;">
        <div class="container-narrow" style="max-width: 1040px; margin: 0 auto; padding: 0 20px;">
            
            @if(session('success'))
                <div style="background: #E8F5E9; border: 1px solid #C8E6C9; color: #2E7D32; padding: 18px 24px; border-radius: 6px; margin-bottom: 30px; display: flex; align-items: center; gap: 12px;">
                    <span style="font-size: 20px;">✓</span>
                    <div>
                        <strong>Message Received:</strong> {{ session('success') }}
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div style="background: #FFEBEE; border: 1px solid #FFCDD2; color: #C62828; padding: 18px 24px; border-radius: 6px; margin-bottom: 30px;">
                    <strong>Please check the following errors:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 40px; align-items: start;">
                
                <!-- Contact Form Card -->
                <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 36px 32px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #8A6418; margin-bottom: 8px;">
                        SEND A MESSAGE
                    </div>
                    <h2 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.9rem; font-weight: 700; color: #141414; margin: 0 0 20px 0;">
                        Online Enquiry
                    </h2>

                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <!-- Honeypot anti-spam -->
                        <input type="text" name="website_hp" style="display: none;" tabindex="-1" autocomplete="off">

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                    Full Name <span style="color: #A67C37;">*</span>
                                </label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       style="width: 100%; padding: 11px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box;"
                                       placeholder="e.g. Ramesh Sharma">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                    Email Address <span style="color: #A67C37;">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       style="width: 100%; padding: 11px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box;"
                                       placeholder="name@example.com">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                    Phone Number (Optional)
                                </label>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                       style="width: 100%; padding: 11px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box;"
                                       placeholder="+91 98765 43210">
                            </div>
                            <div>
                                <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                    Order Number (Optional)
                                </label>
                                <input type="text" name="order_number" value="{{ old('order_number') }}"
                                       style="width: 100%; padding: 11px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box;"
                                       placeholder="e.g. ORD-10023">
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                Subject / Reason for Contact <span style="color: #A67C37;">*</span>
                            </label>
                            <select name="subject" required
                                    style="width: 100%; padding: 11px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box; cursor: pointer;">
                                <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select Reason</option>
                                <option value="Product Enquiry" {{ old('subject') == 'Product Enquiry' ? 'selected' : '' }}>Product Enquiry</option>
                                <option value="Order Status" {{ old('subject') == 'Order Status' ? 'selected' : '' }}>Order Status</option>
                                <option value="Return / Exchange" {{ old('subject') == 'Return / Exchange' ? 'selected' : '' }}>Return / Exchange</option>
                                <option value="Customisation / Bespoke" {{ old('subject') == 'Customisation / Bespoke' ? 'selected' : '' }}>Customisation / Bespoke Request</option>
                                <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 24px;">
                            <label style="display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #141414; margin-bottom: 6px;">
                                Message <span style="color: #A67C37;">*</span>
                            </label>
                            <textarea name="message" rows="5" required
                                      style="width: 100%; padding: 12px 14px; border: 1px solid #D8CFC4; border-radius: 4px; font-size: 14px; background: #FAF7F2; box-sizing: border-box; resize: vertical;"
                                      placeholder="Please write your questions, specifications or order notes here...">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                                style="background: #141414; color: #D4AF37; border: 1px solid #D4AF37; padding: 14px 34px; font-weight: 700; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; border-radius: 4px; cursor: pointer; transition: all 0.25s;">
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Business & Contact Details Sidebar -->
                <div>
                    
                    <!-- Direct Contact Card -->
                    <div style="background: #FFF; border: 1px solid #EAE0CE; border-radius: 6px; padding: 30px 26px; margin-bottom: 24px; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                        <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #8A6418; margin-bottom: 8px;">
                            GET IN TOUCH
                        </div>
                        <h3 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.5rem; font-weight: 700; color: #141414; margin: 0 0 16px 0;">
                            Customer Support
                        </h3>

                        <div style="margin-bottom: 18px;">
                            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #736B63; margin-bottom: 4px;">Direct Email</div>
                            <a href="mailto:divingems@gmail.com" style="font-size: 1.05rem; font-weight: 700; color: #A67C37; text-decoration: none;">
                                divingems@gmail.com
                            </a>
                            <div style="font-size: 0.85rem; color: #736B63; margin-top: 4px;">
                                For product enquiries, order tracking, returns and general support.
                            </div>
                        </div>

                        <div style="margin-bottom: 18px;">
                            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #736B63; margin-bottom: 4px;">Official Website</div>
                            <div style="font-size: 0.95rem; color: #141414; font-weight: 600;">
                                www.divingems.com
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; color: #736B63; margin-bottom: 4px;">Business Hours</div>
                            <div style="font-size: 0.92rem; color: #141414; line-height: 1.6;">
                                Monday to Saturday: 10:00 AM – 6:00 PM IST<br>
                                <span style="color: #736B63;">Sunday & Public Holidays: Closed</span>
                            </div>
                        </div>
                    </div>

                    <!-- Business Registration Card -->
                    <div style="background: #141414; color: #FFF; border: 1px solid #D4AF37; border-radius: 6px; padding: 26px 24px;">
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #D4AF37; margin-bottom: 8px;">
                            OFFICIAL ENTITY
                        </div>
                        <h4 style="font-family: 'Cormorant Garamond', Georgia, serif; font-size: 1.35rem; font-weight: 700; color: #FFF; margin: 0 0 12px 0;">
                            DIVINGEMS
                        </h4>
                        <p style="font-size: 0.88rem; color: #D6CEC1; line-height: 1.6; margin-bottom: 12px;">
                            DIVINGEMS is a proprietorship operating <a href="https://www.divingems.com" style="color: #D4AF37;">www.divingems.com</a>.
                        </p>
                        <div style="font-size: 0.88rem; color: #D6CEC1; line-height: 1.7; border-top: 1px solid rgba(212, 175, 55, 0.25); padding-top: 12px;">
                            <div><strong>Registration No:</strong> <code style="color: #D4AF37; font-weight: 600;">09AUDPK6610P2Z7</code></div>
                            <div style="margin-top: 6px;"><strong>Operational Territory:</strong> India (Domestic & Certified Dispatch)</div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection
