<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderQuery;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminClientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $query = User::withCount(['addresses', 'orderQueries'])
            ->where('is_admin', false);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('zodiac_sign', 'like', "%{$search}%");
            });
        }

        $clients = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // Attach live order count + open query count per client (including email/phone matched guest orders)
        foreach ($clients as $client) {
            $digits = preg_replace('/[^0-9]/', '', (string) $client->phone);
            $last10 = strlen($digits) >= 10 ? substr($digits, -10) : null;

            $orders = Order::where(function ($q) use ($client, $last10) {
                $q->where('user_id', $client->id);
                if ($client->email) {
                    $q->orWhere('customer_email', $client->email);
                }
                if ($last10) {
                    $q->orWhere('customer_phone', 'like', "%{$last10}");
                }
            })->get(['id', 'total', 'order_status', 'delivery_status']);

            $client->computed_orders_count = $orders->count();
            $client->computed_total_spent = $orders->where('order_status', '!=', 'cancelled')->sum('total');
            $client->latest_order = $orders->sortByDesc('id')->first();
        }

        $stats = [
            'total_clients' => User::where('is_admin', false)->count(),
            'with_addresses' => User::where('is_admin', false)->whereHas('addresses')->count(),
            'today_registered' => User::where('is_admin', false)->whereDate('created_at', today())->count(),
            'open_queries' => OrderQuery::whereIn('status', ['open', 'in_progress'])->count(),
        ];

        return view('admin.clients.index', compact('clients', 'stats'));
    }

    public function store(Request $request)
    {
        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('phone'));
        $normalizedPhone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;
        $request->merge(['normalized_phone' => $normalizedPhone]);

        $data = $request->validate([
            'normalized_phone' => ['required', 'digits:10', 'unique:users,phone'],
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150|unique:users,email',
            'password' => 'nullable|string|min:6',
            'zodiac_sign' => 'nullable|string|max:50',
            'address_line1' => 'nullable|string|max:300',
            'city' => 'nullable|string|max:80',
            'state' => 'nullable|string|max:80',
            'postal_code' => 'nullable|string|max:20',
        ], [
            'normalized_phone.digits' => 'Please enter a valid 10-digit mobile number.',
            'normalized_phone.unique' => 'A client with this mobile number already exists.',
        ]);

        $plainPass = !empty($data['password']) ? $data['password'] : ('DG' . substr($normalizedPhone, -4) . '@123');

        $client = User::create([
            'name' => !empty($data['name']) ? trim($data['name']) : 'DIVINGEMS Patron',
            'phone' => $normalizedPhone,
            'email' => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'password' => Hash::make($plainPass),
            'zodiac_sign' => $data['zodiac_sign'] ?? null,
            'role' => 'customer',
            'is_admin' => false,
        ]);

        if (!empty($data['address_line1']) && !empty($data['postal_code'])) {
            UserAddress::create([
                'user_id' => $client->id,
                'label' => 'Home',
                'recipient_name' => $client->name,
                'phone' => $client->phone,
                'address_line1' => $data['address_line1'],
                'city' => $data['city'] ?? 'Jaipur',
                'state' => $data['state'] ?? 'Rajasthan',
                'postal_code' => $data['postal_code'],
                'country' => 'India',
                'is_default' => true,
            ]);
        }

        // Link existing orders matching phone/email
        Order::whereNull('user_id')
            ->where(function ($q) use ($client, $normalizedPhone) {
                if ($client->email) {
                    $q->orWhere('customer_email', $client->email);
                }
                $q->orWhere('customer_phone', 'like', "%{$normalizedPhone}");
            })
            ->update(['user_id' => $client->id]);

        ActivityLog::log("Registered client {$client->name} ({$client->phone})", 'User', $client->id);

        return redirect()->route('admin.clients.show', $client->id)
            ->with('success', "Client registered successfully! Initial password: {$plainPass}");
    }

    public function show(int $id)
    {
        $client = User::with('addresses')->findOrFail($id);

        $digits = preg_replace('/[^0-9]/', '', (string) $client->phone);
        $last10 = strlen($digits) >= 10 ? substr($digits, -10) : null;

        $orders = Order::with(['items', 'forwardShipment', 'queries'])
            ->where(function ($q) use ($client, $last10) {
                $q->where('user_id', $client->id);
                if ($client->email) {
                    $q->orWhere('customer_email', $client->email);
                }
                if ($last10) {
                    $q->orWhere('customer_phone', 'like', "%{$last10}");
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        $queries = OrderQuery::with(['order', 'messages'])
            ->where(function ($q) use ($client, $orders) {
                $q->where('user_id', $client->id)
                  ->orWhereIn('order_id', $orders->pluck('id'));
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.clients.show', compact('client', 'orders', 'queries'));
    }

    public function update(Request $request, int $id)
    {
        $client = User::findOrFail($id);

        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('phone'));
        $normalizedPhone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;
        if ($normalizedPhone !== '') {
            $request->merge(['phone' => $normalizedPhone]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:users,phone,' . $client->id,
            'email' => 'nullable|email|max:150|unique:users,email,' . $client->id,
            'alt_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'birth_time' => 'nullable|string|max:30',
            'birth_place' => 'nullable|string|max:120',
            'zodiac_sign' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
            'new_password' => 'nullable|string|min:6',
        ]);

        $updates = [
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'alt_phone' => $data['alt_phone'] ?? null,
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'birth_time' => $data['birth_time'] ?? null,
            'birth_place' => $data['birth_place'] ?? null,
            'zodiac_sign' => $data['zodiac_sign'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];

        if (!empty($data['new_password'])) {
            $updates['password'] = Hash::make($data['new_password']);
        }

        $client->update($updates);

        ActivityLog::log("Updated client profile: {$client->name}", 'User', $client->id);

        return back()->with('success', 'Client profile updated successfully.');
    }

    public function storeAddress(Request $request, int $id)
    {
        $client = User::findOrFail($id);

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

        $isDefault = $request->boolean('is_default') || !$client->addresses()->exists();
        if ($isDefault) {
            $client->addresses()->update(['is_default' => false]);
        }

        UserAddress::create([
            'user_id' => $client->id,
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

        return back()->with('success', 'Saved address added for client.');
    }
}
