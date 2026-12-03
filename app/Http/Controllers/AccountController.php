<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderQuery;
use App\Models\OrderQueryMessage;
use App\Models\UserAddress;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    protected function userOrdersQuery()
    {
        $user = Auth::user();
        $digits = preg_replace('/[^0-9]/', '', (string) $user->phone);
        $last10 = strlen($digits) >= 10 ? substr($digits, -10) : null;

        return Order::with(['items', 'forwardShipment', 'statusHistories', 'queries.messages'])
            ->where(function ($q) use ($user, $last10) {
                $q->where('user_id', $user->id);
                if ($user->email) {
                    $q->orWhere('customer_email', $user->email);
                }
                if ($last10) {
                    $q->orWhere('customer_phone', 'like', "%{$last10}");
                }
            });
    }

    public function dashboard()
    {
        $user = Auth::user()->load('addresses');
        $orders = $this->userOrdersQuery()->orderBy('id', 'desc')->get();
        $queries = OrderQuery::with('order')
            ->where(function ($q) use ($user, $orders) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('order_id', $orders->pluck('id'));
            })
            ->orderBy('id', 'desc')
            ->get();

        $stats = [
            'total_orders' => $orders->count(),
            'active_orders' => $orders->whereNotIn('order_status', ['delivered', 'cancelled'])->count(),
            'delivered_orders' => $orders->where('order_status', 'delivered')->count(),
            'total_spent' => $orders->where('order_status', '!=', 'cancelled')->sum('total'),
            'open_queries' => $queries->whereIn('status', ['open', 'in_progress'])->count(),
        ];

        $recentOrders = $orders->take(5);
        $recentQueries = $queries->take(4);

        return view('account.dashboard', compact('user', 'stats', 'recentOrders', 'recentQueries'));
    }

    public function orders()
    {
        $user = Auth::user();
        $orders = $this->userOrdersQuery()->orderBy('id', 'desc')->paginate(10);

        return view('account.orders', compact('user', 'orders'));
    }

    public function orderDetail(Request $request, int $id, ShiprocketService $shiprocket)
    {
        $order = $this->userOrdersQuery()->findOrFail($id);
        $shipment = $order->forwardShipment;

        if ($shipment && $request->boolean('refresh') && !$shiprocket->isSimulationMode()) {
            $shiprocket->syncTracking($shipment);
            $order->refresh();
            $shipment = $shipment->fresh();
        }

        return view('account.order-detail', compact('order', 'shipment'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('phone'));
        $normalizedPhone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;
        if ($normalizedPhone !== '') {
            $request->merge(['phone' => $normalizedPhone]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $user->id,
            'email' => 'nullable|email|max:150|unique:users,email,' . $user->id,
            'alt_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'birth_time' => 'nullable|string|max:30',
            'birth_place' => 'nullable|string|max:120',
            'zodiac_sign' => 'nullable|string|max:50',
        ]);

        $user->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'alt_phone' => $data['alt_phone'] ?? null,
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'birth_time' => $data['birth_time'] ?? null,
            'birth_place' => $data['birth_place'] ?? null,
            'zodiac_sign' => $data['zodiac_sign'] ?? null,
        ]);

        return back()->with('success', 'Your full profile details have been saved.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Your current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Your password has been updated securely.');
    }

    /**
     * Multiple Saved Addresses Management
     */
    public function storeAddress(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'label' => 'required|string|max:50',
            'recipient_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'address_line1' => 'required|string|max:300',
            'address_line2' => 'nullable|string|max:200',
            'landmark' => 'nullable|string|max:150',
            'city' => 'required|string|max:80',
            'state' => 'required|string|max:80',
            'postal_code' => 'required|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        $isDefault = $request->boolean('is_default') || !$user->addresses()->exists();
        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        UserAddress::create([
            'user_id' => $user->id,
            'label' => $data['label'],
            'recipient_name' => $data['recipient_name'],
            'phone' => $data['phone'],
            'address_line1' => $data['address_line1'],
            'address_line2' => $data['address_line2'] ?? null,
            'landmark' => $data['landmark'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],
            'country' => 'India',
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'New delivery address saved to your account.');
    }

    public function setDefaultAddress(int $id)
    {
        $user = Auth::user();
        $addr = $user->addresses()->findOrFail($id);
        $user->addresses()->update(['is_default' => false]);
        $addr->update(['is_default' => true]);

        return back()->with('success', 'Default delivery address updated.');
    }

    public function deleteAddress(int $id)
    {
        $user = Auth::user();
        $addr = $user->addresses()->findOrFail($id);
        $wasDefault = $addr->is_default;
        $addr->delete();

        if ($wasDefault) {
            $next = $user->addresses()->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Saved address removed.');
    }

    /**
     * Customer Order Queries & Tracking
     */
    public function queries()
    {
        $user = Auth::user();
        $orders = $this->userOrdersQuery()->orderBy('id', 'desc')->get();

        $queries = OrderQuery::with(['order', 'messages'])
            ->where(function ($q) use ($user, $orders) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('order_id', $orders->pluck('id'));
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('account.queries', compact('user', 'orders', 'queries'));
    }

    public function storeOrderQuery(Request $request, int $orderId)
    {
        $user = Auth::user();
        $order = $this->userOrdersQuery()->findOrFail($orderId);

        $data = $request->validate([
            'category' => 'required|string|max:50',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        $ticketNo = '#OQ-' . (1000 + OrderQuery::count() + 1);

        $queryTicket = OrderQuery::create([
            'ticket_number' => $ticketNo,
            'order_id' => $order->id,
            'user_id' => $user->id,
            'customer_name' => $user->name ?: $order->customer_name,
            'customer_email' => $user->email ?: $order->customer_email,
            'customer_phone' => $user->phone ?: $order->customer_phone,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        OrderQueryMessage::create([
            'order_query_id' => $queryTicket->id,
            'sender_type' => 'customer',
            'sender_name' => $user->name ?: $order->customer_name,
            'message' => $data['message'],
        ]);

        return back()->with('success', "Order query {$ticketNo} submitted! Our concierge team will respond shortly.");
    }

    public function replyOrderQuery(Request $request, int $queryId)
    {
        $user = Auth::user();
        $orders = $this->userOrdersQuery()->pluck('id');

        $queryTicket = OrderQuery::where(function ($q) use ($user, $orders) {
            $q->where('user_id', $user->id)->orWhereIn('order_id', $orders);
        })->findOrFail($queryId);

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        OrderQueryMessage::create([
            'order_query_id' => $queryTicket->id,
            'sender_type' => 'customer',
            'sender_name' => $user->name ?: $queryTicket->customer_name,
            'message' => $request->message,
        ]);

        if ($queryTicket->status === 'resolved' || $queryTicket->status === 'closed') {
            $queryTicket->update(['status' => 'open']);
        }

        return back()->with('success', 'Follow-up reply added to ticket ' . $queryTicket->ticket_number . '.');
    }
}
