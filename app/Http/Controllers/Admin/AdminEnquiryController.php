<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\StoreSetting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::with(['product', 'variant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function ($q) use ($s) {
                $q->where('enquiry_number', 'like', "%{$s}%")
                  ->orWhere('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('product_name', 'like', "%{$s}%");
            });
        }

        $enquiries = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        $counts = [
            'all' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'in_progress' => Enquiry::where('status', 'in_progress')->count(),
            'quoted' => Enquiry::where('status', 'quoted')->count(),
            'closed' => Enquiry::where('status', 'closed')->count(),
        ];

        return view('admin.enquiries.index', compact('enquiries', 'counts'));
    }

    public function show(int $id)
    {
        $enquiry = Enquiry::with(['product.images', 'variant'])->findOrFail($id);
        $meta = $this->getEnquiryMeta($enquiry->id);
        return view('admin.enquiries.show', compact('enquiry', 'meta'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,quoted,closed',
            'admin_notes' => 'nullable|string|max:2000',
            'quoted_price' => 'nullable|numeric|min:0',
            'delivery_estimate' => 'nullable|string|max:100',
            'follow_up_date' => 'nullable|date',
        ]);

        $enquiry = Enquiry::findOrFail($id);
        $oldStatus = $enquiry->status;

        $enquiry->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        $meta = $this->getEnquiryMeta($enquiry->id);
        $meta['quoted_price'] = $request->filled('quoted_price') ? (float) $request->quoted_price : ($meta['quoted_price'] ?? null);
        $meta['delivery_estimate'] = $request->input('delivery_estimate', $meta['delivery_estimate'] ?? '5-7 business days');
        $meta['follow_up_date'] = $request->input('follow_up_date', $meta['follow_up_date'] ?? null);

        $history = $meta['history'] ?? [];
        $entryText = 'Status: ' . ucfirst(str_replace('_', ' ', $oldStatus)) . ' → ' . ucfirst(str_replace('_', ' ', $request->status));
        if ($request->filled('quoted_price')) {
            $entryText .= ' | Quoted: ₹' . number_format((float) $request->quoted_price, 0);
        }
        if ($request->filled('admin_notes')) {
            $entryText .= ' | Note: ' . mb_substr((string) $request->admin_notes, 0, 120);
        }
        array_unshift($history, [
            'text' => $entryText,
            'by' => auth()->user()->name ?? 'Admin',
            'at' => now()->format('d M Y, h:i A'),
        ]);
        $meta['history'] = array_slice($history, 0, 20);

        StoreSetting::set("enquiry_meta_{$enquiry->id}", json_encode($meta));

        ActivityLog::log("Processed enquiry {$enquiry->enquiry_number} ({$request->status})", 'Enquiry', $enquiry->id);

        return back()->with('success', "Enquiry {$enquiry->enquiry_number} updated successfully.");
    }

    public function convertToOrder(Request $request, int $id)
    {
        $request->validate([
            'order_price' => 'required|numeric|min:1',
            'shipping_address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:80',
            'state' => 'nullable|string|max:80',
            'postal_code' => 'nullable|string|max:12',
        ]);

        $enquiry = Enquiry::with('product')->findOrFail($id);
        $unitPrice = (float) $request->order_price;
        $qty = max(1, (int) $enquiry->quantity);
        $subtotal = $unitPrice * $qty;

        $order = DB::transaction(function () use ($enquiry, $request, $unitPrice, $qty, $subtotal) {
            $orderNumber = '#DG-' . (1000 + Order::count() + 1);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $enquiry->name,
                'customer_email' => $enquiry->email,
                'customer_phone' => $enquiry->phone ?: 'N/A',
                'shipping_address' => $request->input('shipping_address') ?: 'Address to be confirmed with client',
                'city' => $request->input('city') ?: 'Lucknow',
                'state' => $request->input('state') ?: 'Uttar Pradesh',
                'postal_code' => $request->input('postal_code') ?: '226016',
                'country' => 'India',
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_amount' => 0,
                'total' => $subtotal,
                'currency' => 'INR',
                'payment_method' => 'bank_transfer',
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'tracking_reference' => 'DIVI-' . rand(100000, 999999),
                'notes' => "Converted from Enquiry {$enquiry->enquiry_number}. " . ($enquiry->message ?: ''),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $enquiry->product_id,
                'product_name' => $enquiry->product_name,
                'variant_name' => $enquiry->size ?: 'Standard',
                'price' => $unitPrice,
                'quantity' => $qty,
                'subtotal' => $subtotal,
                'specifications_snapshot' => $enquiry->product ? $enquiry->product->specifications->pluck('spec_value', 'spec_key')->toArray() : [],
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'processing',
                'comment' => "Order created from Product Enquiry {$enquiry->enquiry_number}",
                'created_by' => auth()->user()->name ?? 'Admin',
            ]);

            $enquiry->update(['status' => 'closed']);

            $meta = $this->getEnquiryMeta($enquiry->id);
            $meta['quoted_price'] = $unitPrice;
            $meta['converted_order_id'] = $order->id;
            $meta['converted_order_number'] = $orderNumber;
            $history = $meta['history'] ?? [];
            array_unshift($history, [
                'text' => "Converted to Order {$orderNumber} (₹" . number_format($subtotal, 0) . ")",
                'by' => auth()->user()->name ?? 'Admin',
                'at' => now()->format('d M Y, h:i A'),
            ]);
            $meta['history'] = array_slice($history, 0, 20);
            StoreSetting::set("enquiry_meta_{$enquiry->id}", json_encode($meta));

            return $order;
        });

        ActivityLog::log("Converted enquiry {$enquiry->enquiry_number} to order {$order->order_number}", 'Order', $order->id);

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Enquiry {$enquiry->enquiry_number} converted into Order {$order->order_number}!");
    }

    public function destroy(int $id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $num = $enquiry->enquiry_number;
        $enquiry->delete();
        StoreSetting::where('setting_key', "enquiry_meta_{$id}")->delete();

        ActivityLog::log("Deleted enquiry {$num}", 'Enquiry');

        return redirect()->route('admin.enquiries.index')->with('success', "Enquiry {$num} deleted.");
    }

    protected function getEnquiryMeta(int $id): array
    {
        $raw = StoreSetting::get("enquiry_meta_{$id}", '{}');
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
