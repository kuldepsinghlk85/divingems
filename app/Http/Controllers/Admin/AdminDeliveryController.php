<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DeliveryWebhookLog;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\StoreSetting;
use App\Services\ShiprocketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class AdminDeliveryController extends Controller
{
    public function __construct(protected ShiprocketService $shiprocket)
    {
    }

    /**
     * Delivery & Shiprocket Control Center
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $search = $request->query('q');

        $shipmentsQuery = Shipment::with('order');

        if ($statusFilter === 'pending_awb') {
            $shipmentsQuery->whereNull('awb_code')->where('shipment_status', '!=', 'CANCELLED');
        } elseif ($statusFilter === 'in_transit') {
            $shipmentsQuery->whereIn('shipment_status', ['PICKED UP', 'SHIPPED', 'IN TRANSIT', 'OUT FOR DELIVERY', 'AWB ASSIGNED', 'PICKUP SCHEDULED', 'MANIFEST GENERATED']);
        } elseif ($statusFilter === 'delivered') {
            $shipmentsQuery->where('shipment_status', 'DELIVERED');
        } elseif ($statusFilter === 'cancelled') {
            $shipmentsQuery->whereIn('shipment_status', ['CANCELLED', 'CANCELED', 'RTO', 'RTO DELIVERED']);
        } elseif ($statusFilter === 'returns') {
            $shipmentsQuery->where('type', 'return');
        }

        if ($search) {
            $shipmentsQuery->where(function ($q) use ($search) {
                $q->where('awb_code', 'like', "%{$search}%")
                  ->orWhere('shiprocket_order_id', 'like', "%{$search}%")
                  ->orWhere('courier_name', 'like', "%{$search}%")
                  ->orWhereHas('order', function ($oq) use ($search) {
                      $oq->where('order_number', 'like', "%{$search}%")
                         ->orWhere('customer_name', 'like', "%{$search}%")
                         ->orWhere('customer_phone', 'like', "%{$search}%");
                  });
            });
        }

        $shipments = $shipmentsQuery->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // Orders that don't have any forward shipment yet and are not cancelled/delivered
        $unshippedOrders = Order::with('items')
            ->whereDoesntHave('shipments', fn ($q) => $q->where('type', 'forward')->where('shipment_status', '!=', 'CANCELLED'))
            ->whereNotIn('order_status', ['cancelled', 'delivered'])
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        $stats = [
            'total_shipments' => Shipment::count(),
            'ready_to_ship' => Order::whereDoesntHave('shipments')->whereNotIn('order_status', ['cancelled', 'delivered'])->count(),
            'in_transit' => Shipment::whereIn('shipment_status', ['AWB ASSIGNED', 'PICKUP SCHEDULED', 'MANIFEST GENERATED', 'PICKED UP', 'SHIPPED', 'IN TRANSIT', 'OUT FOR DELIVERY'])->count(),
            'delivered' => Shipment::where('shipment_status', 'DELIVERED')->count(),
            'returns_ndr' => Shipment::where(fn ($q) => $q->where('type', 'return')->orWhereIn('shipment_status', ['UNDELIVERED', 'NDR', 'RTO']))->count(),
        ];

        $walletRes = $this->shiprocket->isEnabled() ? $this->shiprocket->getWalletBalance() : ['success' => false];
        $walletBalance = $walletRes['success'] ? ($walletRes['balance'] ?? null) : null;

        return view('admin.delivery.index', [
            'shipments' => $shipments,
            'unshippedOrders' => $unshippedOrders,
            'stats' => $stats,
            'walletBalance' => $walletBalance,
            'mode' => $this->shiprocket->getMode(),
            'hasCredentials' => $this->shiprocket->hasCredentials(),
            'defaultPickup' => $this->shiprocket->getDefaultPickupLocation(),
        ]);
    }

    /**
     * Shiprocket Settings, Pickup Warehouses, Webhook & Rate Calculator
     */
    public function settings()
    {
        $settings = StoreSetting::all()->pluck('setting_value', 'setting_key');

        // Auto-generate webhook token once if missing
        if (empty($settings['shiprocket_webhook_token'])) {
            $token = 'dg_wh_' . Str::random(24);
            StoreSetting::set('shiprocket_webhook_token', $token, 'delivery');
            $settings['shiprocket_webhook_token'] = $token;
        }

        $pickupLocations = [];
        $pickupError = null;
        $walletBalance = null;

        if ($this->shiprocket->isSimulationMode() || $this->shiprocket->hasCredentials()) {
            $pickupRes = $this->shiprocket->getPickupLocations();
            if ($pickupRes['success']) {
                $pickupLocations = $pickupRes['locations'] ?? [];
            } else {
                $pickupError = $pickupRes['message'] ?? null;
            }

            $walletRes = $this->shiprocket->getWalletBalance();
            if ($walletRes['success']) {
                $walletBalance = $walletRes['balance'] ?? null;
            }
        }

        $webhookLogs = DeliveryWebhookLog::orderBy('id', 'desc')->take(15)->get();

        return view('admin.delivery.settings', [
            'settings' => $settings,
            'pickupLocations' => $pickupLocations,
            'pickupError' => $pickupError,
            'walletBalance' => $walletBalance,
            'webhookLogs' => $webhookLogs,
            'mode' => $this->shiprocket->getMode(),
            'hasCredentials' => $this->shiprocket->hasCredentials(),
            'webhookUrl' => url('/webhooks/logistics/status'),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'shiprocket_mode' => 'required|in:live,simulation',
            'shiprocket_email' => 'nullable|email|max:150',
            'shiprocket_password' => 'nullable|string|max:255',
            'shiprocket_pickup_location' => 'required|string|max:120',
            'shiprocket_pickup_pincode' => 'required|string|max:10',
            'shiprocket_channel_id' => 'nullable|string|max:64',
            'shiprocket_webhook_token' => 'nullable|string|max:120',
            'shiprocket_default_weight' => 'required|numeric|min:0.05|max:100',
            'shiprocket_default_length' => 'required|numeric|min:1|max:200',
            'shiprocket_default_breadth' => 'required|numeric|min:1|max:200',
            'shiprocket_default_height' => 'required|numeric|min:1|max:200',
            'shipping_flat_rate' => 'nullable|numeric|min:0',
            'free_shipping_threshold' => 'nullable|numeric|min:0',
        ]);

        StoreSetting::set('shiprocket_enabled', $request->boolean('shiprocket_enabled') ? 1 : 0, 'delivery');
        StoreSetting::set('shiprocket_mode', $request->shiprocket_mode, 'delivery');
        StoreSetting::set('shiprocket_email', $request->shiprocket_email, 'delivery');

        if ($request->filled('shiprocket_password')) {
            StoreSetting::set('shiprocket_password', Crypt::encryptString($request->shiprocket_password), 'delivery');
            $this->shiprocket->logout(); // force re-auth with new password
        }

        StoreSetting::set('shiprocket_pickup_location', $request->shiprocket_pickup_location, 'delivery');
        StoreSetting::set('shiprocket_pickup_pincode', $request->shiprocket_pickup_pincode, 'delivery');
        StoreSetting::set('shiprocket_channel_id', $request->shiprocket_channel_id, 'delivery');
        StoreSetting::set('shiprocket_webhook_token', $request->shiprocket_webhook_token, 'delivery');
        StoreSetting::set('shiprocket_auto_push', $request->boolean('shiprocket_auto_push') ? 1 : 0, 'delivery');
        StoreSetting::set('shiprocket_auto_assign_awb', $request->boolean('shiprocket_auto_assign_awb') ? 1 : 0, 'delivery');
        StoreSetting::set('shiprocket_default_weight', $request->shiprocket_default_weight, 'delivery');
        StoreSetting::set('shiprocket_default_length', $request->shiprocket_default_length, 'delivery');
        StoreSetting::set('shiprocket_default_breadth', $request->shiprocket_default_breadth, 'delivery');
        StoreSetting::set('shiprocket_default_height', $request->shiprocket_default_height, 'delivery');

        if ($request->filled('shipping_flat_rate')) {
            StoreSetting::set('shipping_flat_rate', $request->shipping_flat_rate, 'general');
        }
        if ($request->filled('free_shipping_threshold')) {
            StoreSetting::set('free_shipping_threshold', $request->free_shipping_threshold, 'general');
        }

        ActivityLog::log('Updated Shiprocket delivery settings (' . strtoupper($request->shiprocket_mode) . ')', 'StoreSetting');

        return back()->with('success', 'Shiprocket Delivery settings saved successfully.');
    }

    public function testConnection()
    {
        $auth = $this->shiprocket->authenticate(true);
        if (!$auth['success']) {
            return response()->json($auth, 422);
        }

        $wallet = $this->shiprocket->getWalletBalance();
        $pickups = $this->shiprocket->getPickupLocations();

        return response()->json([
            'success' => true,
            'mode' => $auth['mode'] ?? 'live',
            'message' => $auth['message'] ?? 'Shiprocket API connected successfully!',
            'wallet_balance' => $wallet['balance'] ?? null,
            'pickup_count' => count($pickups['locations'] ?? []),
            'locations' => $pickups['locations'] ?? [],
        ]);
    }

    public function addPickupLocation(Request $request)
    {
        $data = $request->validate([
            'pickup_location' => 'required|string|max:100',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:200',
            'address_2' => 'nullable|string|max:200',
            'city' => 'required|string|max:80',
            'state' => 'required|string|max:80',
            'country' => 'nullable|string|max:80',
            'pin_code' => 'required|string|max:10',
        ]);

        $res = $this->shiprocket->addPickupLocation($data);
        if (!$res['success']) {
            return back()->with('error', 'Failed to add pickup location: ' . ($res['message'] ?? 'Unknown error'));
        }

        if ($request->boolean('set_as_default')) {
            StoreSetting::set('shiprocket_pickup_location', $data['pickup_location'], 'delivery');
            StoreSetting::set('shiprocket_pickup_pincode', $data['pin_code'], 'delivery');
        }

        ActivityLog::log('Added Shiprocket pickup warehouse: ' . $data['pickup_location'], 'StoreSetting');

        return back()->with('success', $res['message'] ?? 'Pickup warehouse added to Shiprocket.');
    }

    /**
     * AJAX: Check Courier Serviceability & Rates
     */
    public function checkRates(Request $request)
    {
        $request->validate([
            'pickup_postcode' => 'nullable|string|max:10',
            'delivery_postcode' => 'required|string|max:10',
            'weight' => 'nullable|numeric|min:0.05|max:100',
            'cod' => 'nullable|boolean',
            'shiprocket_order_id' => 'nullable|string',
            'declared_value' => 'nullable|numeric',
        ]);

        $pickup = $request->pickup_postcode ?: $this->shiprocket->getDefaultPickupPincode();
        $res = $this->shiprocket->checkServiceability(
            $pickup,
            $request->delivery_postcode,
            (float) ($request->weight ?? StoreSetting::get('shiprocket_default_weight', 0.5)),
            $request->boolean('cod'),
            [
                'shiprocket_order_id' => $request->shiprocket_order_id,
                'declared_value' => $request->declared_value,
                'length' => $request->length,
                'breadth' => $request->breadth,
                'height' => $request->height,
            ]
        );

        return response()->json($res, $res['success'] ? 200 : 422);
    }

    /**
     * Push Order to Shiprocket (Step 1 or 1-Click Quick Ship)
     */
    public function pushOrder(Request $request, int $orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);

        $options = $request->validate([
            'weight' => 'nullable|numeric|min:0.05|max:100',
            'length' => 'nullable|numeric|min:1|max:200',
            'breadth' => 'nullable|numeric|min:1|max:200',
            'height' => 'nullable|numeric|min:1|max:200',
            'pickup_location' => 'nullable|string|max:120',
            'courier_id' => 'nullable|integer',
            'courier_name' => 'nullable|string|max:120',
            'quick_ship' => 'nullable|boolean',
        ]);

        $res = $request->boolean('quick_ship')
            ? $this->shiprocket->quickShip($order, $options)
            : $this->shiprocket->createOrder($order, $options);

        if (!$res['success']) {
            return back()->with('error', 'Shiprocket Error: ' . ($res['message'] ?? 'Could not create order.'));
        }

        ActivityLog::log('Shiprocket dispatch initiated for ' . $order->order_number, 'Order', $order->id);

        return back()->with('success', $res['message']);
    }

    public function assignAwb(Request $request, int $shipmentId)
    {
        $shipment = Shipment::with('order')->findOrFail($shipmentId);
        $res = $this->shiprocket->assignAwb(
            $shipment,
            $request->filled('courier_company_id') ? (int) $request->courier_company_id : null,
            $request->input('courier_name'),
            $request->filled('freight_charge') ? (float) $request->freight_charge : null
        );

        if (!$res['success']) {
            return back()->with('error', 'AWB Assignment Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        ActivityLog::log("Assigned AWB {$res['shipment']->awb_code} to Order {$shipment->order?->order_number}", 'Shipment', $shipment->id);

        return back()->with('success', $res['message']);
    }

    public function requestPickup(int $shipmentId)
    {
        $shipment = Shipment::with('order')->findOrFail($shipmentId);
        $res = $this->shiprocket->requestPickup($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Pickup Request Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        ActivityLog::log("Scheduled Shiprocket pickup for {$shipment->order?->order_number}", 'Shipment', $shipment->id);

        return back()->with('success', $res['message']);
    }

    public function generateLabel(int $shipmentId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $res = $this->shiprocket->generateLabel($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Label Generation Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        return back()->with('success', $res['message']);
    }

    public function generateManifest(int $shipmentId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $res = $this->shiprocket->generateManifest($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Manifest Generation Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        return back()->with('success', $res['message']);
    }

    public function generateInvoice(int $shipmentId)
    {
        $shipment = Shipment::findOrFail($shipmentId);
        $res = $this->shiprocket->generateInvoice($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Shiprocket Invoice Error: ' . ($res['message'] ?? 'Unknown error'));
        }

        return back()->with('success', $res['message']);
    }

    public function syncTracking(int $shipmentId)
    {
        $shipment = Shipment::with('order')->findOrFail($shipmentId);
        $res = $this->shiprocket->syncTracking($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Tracking Sync Error: ' . ($res['message'] ?? 'Unknown error'));
        }

        return back()->with('success', $res['message']);
    }

    public function cancelShipment(int $shipmentId)
    {
        $shipment = Shipment::with('order')->findOrFail($shipmentId);
        $res = $this->shiprocket->cancelShipment($shipment);

        if (!$res['success']) {
            return back()->with('error', 'Cancel Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        ActivityLog::log("Cancelled Shiprocket shipment #{$shipment->shiprocket_shipment_id}", 'Shipment', $shipment->id);

        return back()->with('success', $res['message']);
    }

    public function createReturn(Request $request, int $orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        $res = $this->shiprocket->createReturnOrder($order, $request->only(['weight', 'length', 'breadth', 'height']));

        if (!$res['success']) {
            return back()->with('error', 'Return Order Failed: ' . ($res['message'] ?? 'Unknown error'));
        }

        ActivityLog::log("Created Shiprocket return order for {$order->order_number}", 'Order', $order->id);

        return back()->with('success', $res['message']);
    }

    public function ndr()
    {
        $ndrRes = $this->shiprocket->getNdrShipments();
        $ndrItems = $ndrRes['success'] ? ($ndrRes['items'] ?? []) : [];
        $ndrError = !$ndrRes['success'] ? ($ndrRes['message'] ?? null) : null;

        $returns = Shipment::with('order')
            ->where('type', 'return')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.delivery.ndr', [
            'ndrItems' => $ndrItems,
            'ndrError' => $ndrError,
            'returns' => $returns,
            'mode' => $this->shiprocket->getMode(),
        ]);
    }

    public function actionNdr(Request $request)
    {
        $request->validate([
            'awb' => 'required|string|max:100',
            'action' => 'required|in:re-attempt,return',
            'comments' => 'nullable|string|max:255',
        ]);

        $res = $this->shiprocket->actionNdr($request->awb, $request->action, (string) $request->comments);

        if (!$res['success']) {
            return back()->with('error', $res['message'] ?? 'NDR action failed.');
        }

        ActivityLog::log("NDR action ({$request->action}) for AWB {$request->awb}", 'Shipment');

        return back()->with('success', $res['message'] ?? 'NDR action updated.');
    }
}
