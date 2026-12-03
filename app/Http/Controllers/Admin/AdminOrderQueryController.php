<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\OrderQuery;
use App\Models\OrderQueryMessage;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;

class AdminOrderQueryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $query = OrderQuery::with(['order.forwardShipment', 'user', 'messages']);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhere('awb_code', 'like', "%{$search}%");
                  });
            });
        }

        $queries = $query->orderByRaw("CASE WHEN status = 'open' THEN 1 WHEN status = 'in_progress' THEN 2 WHEN status = 'resolved' THEN 3 ELSE 4 END")
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => OrderQuery::count(),
            'open' => OrderQuery::where('status', 'open')->count(),
            'in_progress' => OrderQuery::where('status', 'in_progress')->count(),
            'resolved' => OrderQuery::where('status', 'resolved')->count(),
        ];

        return view('admin.order_queries.index', compact('queries', 'counts'));
    }

    public function show(int $id)
    {
        $queryTicket = OrderQuery::with(['order.items', 'order.forwardShipment', 'order.statusHistories', 'user', 'messages'])
            ->findOrFail($id);

        return view('admin.order_queries.show', compact('queryTicket'));
    }

    public function reply(Request $request, int $id)
    {
        $queryTicket = OrderQuery::with('order')->findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,closed',
            'reply_message' => 'nullable|string|max:2000',
        ]);

        $adminName = auth()->user()->name ?? 'DIVINGEMS Concierge';

        if (!empty(trim((string) $data['reply_message']))) {
            OrderQueryMessage::create([
                'order_query_id' => $queryTicket->id,
                'sender_type' => 'admin',
                'sender_name' => $adminName,
                'message' => trim($data['reply_message']),
            ]);

            $queryTicket->admin_reply = trim($data['reply_message']);
            $queryTicket->replied_at = now();
            $queryTicket->replied_by = $adminName;

            if ($queryTicket->order) {
                OrderStatusHistory::create([
                    'order_id' => $queryTicket->order_id,
                    'status' => $queryTicket->order->order_status,
                    'comment' => "Support Reply ({$queryTicket->ticket_number}): " . \Illuminate\Support\Str::limit(trim($data['reply_message']), 140),
                    'created_by' => $adminName,
                ]);
            }
        }

        $queryTicket->status = $data['status'];
        $queryTicket->save();

        ActivityLog::log("Updated Order Query {$queryTicket->ticket_number} ({$data['status']})", 'OrderQuery', $queryTicket->id);

        return back()->with('success', "Order query {$queryTicket->ticket_number} updated.");
    }
}
