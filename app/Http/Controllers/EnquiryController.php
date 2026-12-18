<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'size' => 'nullable|string|max:50',
            'quantity' => 'nullable|integer|min:1|max:20',
            'message' => 'nullable|string|max:1000',
            'website_hp' => 'nullable|max:0', // honeypot
        ]);

        $product = Product::findOrFail($request->product_id);

        $nextSeq = ((int) (Enquiry::max('id') ?? 0)) + 101;
        $enquiryNumber = 'ENQ-' . $nextSeq;
        while (Enquiry::where('enquiry_number', $enquiryNumber)->exists()) {
            $nextSeq++;
            $enquiryNumber = 'ENQ-' . $nextSeq;
        }

        $enquiry = Enquiry::create([
            'enquiry_number' => $enquiryNumber,
            'product_id' => $product->id,
            'variant_id' => $request->filled('variant_id') ? $request->variant_id : null,
            'product_name' => $product->name,
            'size' => $request->size ?: 'Standard',
            'quantity' => $request->quantity ?: 1,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message ?: 'Customer requested pricing and availability details.',
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        Notification::create([
            'title' => 'New Product Enquiry',
            'message' => "Enquiry {$enquiryNumber} received for {$product->name} from {$request->name}.",
            'type' => 'enquiry',
            'link' => '/admin/enquiries',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Thank you, {$request->name}. Your enquiry #{$enquiryNumber} has been received. Our gemstone specialist will be in touch promptly.",
                'enquiry_number' => $enquiryNumber,
            ]);
        }

        return back()->with('success', "Thank you. Your enquiry #{$enquiryNumber} has been submitted. We will contact you shortly.");
    }
}
