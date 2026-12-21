<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Notification;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function returns()
    {
        return view('pages.returns');
    }

    public function shipping()
    {
        return view('pages.shipping');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function disclaimer()
    {
        return view('pages.disclaimer');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'order_number' => 'nullable|string|max:50',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:2000',
            'website_hp' => 'nullable|max:0', // Honeypot anti-spam
        ]);

        $enquiryNumber = 'ENQ-' . (100 + Enquiry::count() + 1);

        $msgBody = "Subject: {$request->subject}\n";
        if ($request->order_number) {
            $msgBody .= "Order Number: {$request->order_number}\n";
        }
        $msgBody .= "Message: {$request->message}";

        $enquiry = Enquiry::create([
            'enquiry_number' => $enquiryNumber,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'product_name' => $request->subject,
            'message' => $msgBody,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        Notification::create([
            'title' => 'New Customer Inquiry',
            'message' => "Message received from {$request->name} regarding: {$request->subject}",
            'type' => 'enquiry',
            'link' => '/admin/enquiries/' . $enquiry->id,
        ]);

        return back()->with('success', "Thank you, {$request->name}. Your message (#{$enquiryNumber}) has been received. Our team will review your enquiry and respond to {$request->email} promptly.");
    }
}
