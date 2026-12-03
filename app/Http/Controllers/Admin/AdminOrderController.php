<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ActivityLog;
use App\Models\StoreSetting;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items', 'latestShipment', 'queries']);

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('tracking_status')) {
            $ts = $request->tracking_status;
            if ($ts === 'has_query') {
                $query->whereHas('queries', fn ($q) => $q->whereIn('status', ['open', 'in_progress']));
            } elseif ($ts === 'unassigned') {
                $query->whereNull('awb_code');
            } elseif ($ts === 'in_transit') {
                $query->whereIn('delivery_status', ['AWB ASSIGNED', 'PICKUP SCHEDULED', 'MANIFEST GENERATED', 'PICKED UP', 'SHIPPED', 'IN TRANSIT', 'OUT FOR DELIVERY']);
            } elseif ($ts === 'delivered') {
                $query->where(fn ($q) => $q->where('delivery_status', 'DELIVERED')->orWhere('order_status', 'delivered'));
            }
        }

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_email', 'like', "%{$s}%")
                  ->orWhere('customer_phone', 'like', "%{$s}%")
                  ->orWhere('awb_code', 'like', "%{$s}%");
            });
        }

        $orders = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(int $id, ShiprocketService $shiprocket)
    {
        $order = Order::with(['items.product', 'statusHistories', 'user', 'shipments', 'queries.messages'])->findOrFail($id);
        $srDefaults = [
            'mode' => $shiprocket->getMode(),
            'pickup_location' => $shiprocket->getDefaultPickupLocation(),
            'pickup_pincode' => $shiprocket->getDefaultPickupPincode(),
            'weight' => StoreSetting::get('shiprocket_default_weight', '0.5'),
            'length' => StoreSetting::get('shiprocket_default_length', '15'),
            'breadth' => StoreSetting::get('shiprocket_default_breadth', '12'),
            'height' => StoreSetting::get('shiprocket_default_height', '8'),
        ];
        return view('admin.orders.show', compact('order', 'srDefaults'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,enquiry,shipped,delivered,cancelled',
            'comment' => 'nullable|string|max:255',
            'tracking_reference' => 'nullable|string|max:100',
        ]);

        $order = Order::findOrFail($id);
        $order->order_status = $request->order_status;
        if ($request->filled('tracking_reference')) {
            $order->tracking_reference = $request->tracking_reference;
        }
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $request->order_status,
            'comment' => $request->comment ?: ('Status changed to ' . ucfirst($request->order_status)),
            'created_by' => auth()->user()->name ?? 'Store Admin',
        ]);

        ActivityLog::log("Updated status of {$order->order_number} to {$request->order_status}", 'Order', $order->id);

        return back()->with('success', 'Order status updated successfully.');
    }

    public function invoice(int $id)
    {
        $order = Order::with(['items.product'])->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }
}
