<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminInvoiceDesignerController extends Controller
{
    public function index()
    {
        $settings = [
            'company_name' => StoreSetting::get('invoice_company_name', 'DIVINGEMS'),
            'invoice_title' => StoreSetting::get('invoice_title', 'TAX INVOICE'),
            'tagline' => StoreSetting::get('invoice_tagline', 'Crystals, gemstones and spiritual essentials, chosen with care.'),
            'company_address' => StoreSetting::get('invoice_company_address', 'DIVINGEMS Jewels & Sacred Artefacts, Uttar Pradesh - 225414, India'),
            'gstin' => StoreSetting::get('invoice_gstin', '09AUDPK6610P2Z7'),
            'cin' => StoreSetting::get('invoice_cin', 'U01110UP2024PTC1234'),
            'show_logo' => (bool) StoreSetting::get('invoice_show_logo', 1),
            'logo_position' => StoreSetting::get('invoice_logo_position', 'left'),
            'logo_url' => StoreSetting::get('invoice_logo_url', 'images/logo.png'),
            'promo_banner_enabled' => (bool) StoreSetting::get('invoice_promo_banner_enabled', 1),
            'promo_title' => StoreSetting::get('invoice_promo_title', 'Special Offer & Authentic Gemstone Promise'),
            'promo_text' => StoreSetting::get('invoice_promo_text', 'Get an extra 10% discount on your next order! Use Coupon Code: DIVI10. 100% pure, unadulterated gemstones and authentic malas delivered with care.'),
            'promo_code' => StoreSetting::get('invoice_promo_code', 'DIVI10'),
            'promo_image' => StoreSetting::get('invoice_promo_image', 'images/products/scorpio-bracelet.png'),
            'accent_color' => StoreSetting::get('invoice_accent_color', '#141414'),
            'footer_terms' => StoreSetting::get('invoice_footer_terms', 'Thank you for shopping with DIVINGEMS. At your doorstep with divine authenticity and sacred purity. Support: +91 80901 16226 | divingems@gmail.com | www.divingems.com. This is a computer-generated invoice and does not require a physical signature.'),
        ];

        $sampleOrder = Order::with('items')->first();

        return view('admin.invoice_designer.index', compact('settings', 'sampleOrder'));
    }

    public function update(Request $request)
    {
        $fields = [
            'invoice_company_name' => $request->input('company_name', 'DIVINGEMS'),
            'invoice_title' => $request->input('invoice_title', 'TAX INVOICE'),
            'invoice_tagline' => $request->input('tagline'),
            'invoice_company_address' => $request->input('company_address'),
            'invoice_gstin' => $request->input('gstin'),
            'invoice_cin' => $request->input('cin'),
            'invoice_show_logo' => $request->has('show_logo') ? '1' : '0',
            'invoice_logo_position' => $request->input('logo_position', 'left'),
            'invoice_logo_url' => $request->input('logo_url'),
            'invoice_promo_banner_enabled' => $request->has('promo_banner_enabled') ? '1' : '0',
            'invoice_promo_title' => $request->input('promo_title'),
            'invoice_promo_text' => $request->input('promo_text'),
            'invoice_promo_code' => $request->input('promo_code'),
            'invoice_promo_image' => $request->input('promo_image'),
            'invoice_accent_color' => $request->input('accent_color', '#141414'),
            'invoice_footer_terms' => $request->input('footer_terms'),
        ];

        foreach ($fields as $key => $val) {
            StoreSetting::set($key, $val ?? '');
        }

        ActivityLog::log('Updated receipt & invoice designer template');

        return back()->with('success', 'Invoice template settings saved successfully.');
    }

    public function reset()
    {
        $defaults = [
            'invoice_company_name' => 'DIVINGEMS',
            'invoice_title' => 'TAX INVOICE',
            'invoice_tagline' => 'Crystals, gemstones and spiritual essentials, chosen with care.',
            'invoice_company_address' => 'DIVINGEMS Jewels & Sacred Artefacts, Uttar Pradesh - 225414, India',
            'invoice_gstin' => '09AUDPK6610P2Z7',
            'invoice_cin' => 'U01110UP2024PTC1234',
            'invoice_show_logo' => '1',
            'invoice_logo_position' => 'left',
            'invoice_logo_url' => 'images/logo.png',
            'invoice_promo_banner_enabled' => '1',
            'invoice_promo_title' => 'Special Offer & Authentic Gemstone Promise',
            'invoice_promo_text' => 'Get an extra 10% discount on your next order! Use Coupon Code: DIVI10. 100% pure, unadulterated gemstones and authentic malas delivered with care.',
            'invoice_promo_code' => 'DIVI10',
            'invoice_promo_image' => 'images/products/scorpio-bracelet.png',
            'invoice_accent_color' => '#141414',
            'invoice_footer_terms' => 'Thank you for shopping with DIVINGEMS. At your doorstep with divine authenticity and sacred purity. Support: +91 80901 16226 | divingems@gmail.com | www.divingems.com. This is a computer-generated invoice and does not require a physical signature.',
        ];

        foreach ($defaults as $key => $val) {
            StoreSetting::set($key, $val);
        }

        ActivityLog::log('Reset invoice designer template to defaults');

        return back()->with('success', 'Invoice template reset to system defaults.');
    }
}
