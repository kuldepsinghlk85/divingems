<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhere('customer_name', 'like', "%{$s}%")
                  ->orWhere('customer_email', 'like', "%{$s}%");
            });
        }

        $orders = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(int $id)
    {
        $order = Order::with(['items.product', 'statusHistories', 'user'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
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
