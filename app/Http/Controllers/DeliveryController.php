<?php

namespace App\Http\Controllers;

use App\Models\DeliveryWebhookLog;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Shipment;
use App\Models\StoreSetting;
use App\Services\ShiprocketService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function __construct(protected ShiprocketService $shiprocket)
    {
    }

    /**
     * Public AJAX: Check Delivery Pincode Serviceability & Estimated Arrival
     */
    public function checkPincode(Request $request)
    {
        $request->validate([
            'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
            'cod' => 'nullable|boolean',
            'weight' => 'nullable|numeric|min:0.1|max:50',
        ]);

        $pickup = $this->shiprocket->getDefaultPickupPincode();
        $delivery = $request->pincode;
        $weight = (float) ($request->weight ?? StoreSetting::get('shiprocket_default_weight', 0.5));
        $cod = (bool) $request->boolean('cod', false);

        if (!$this->shiprocket->isEnabled()) {
            return response()->json([
                'success' => true,
                'serviceable' => true,
                'etd' => now()->addDays(6)->format('M d, Y'),
                'estimated_days' => '5-7',
                'courier_name' => 'Insured Express Courier',
                'cod_available' => true,
                'mode' => 'standard',
                'message' => 'Insured delivery available to PIN ' . $delivery . ' within 5-7 business days.',
            ]);
        }

        $res = $this->shiprocket->checkServiceability($pickup, $delivery, $weight, $cod);

        if (!$res['success'] || empty($res['serviceable'])) {
            return response()->json([
                'success' => false,
                'serviceable' => false,
                'message' => $res['message'] ?? 'Sorry, courier delivery is currently unavailable for PIN ' . $delivery . '.',
            ], 422);
        }

        $rec = $res['recommended'] ?? $res['couriers'][0];

        return response()->json([
            'success' => true,
            'serviceable' => true,
            'courier_name' => $rec['courier_name'] ?? 'Express Partner',
            'estimated_days' => $rec['estimated_delivery_days'] ?? '3-4',
            'etd' => $rec['etd'] ?? now()->addDays(3)->format('M d, Y'),
            'freight_charge' => (float) ($rec['rate'] ?? $rec['freight_charge'] ?? 0),
            'cod_available' => (bool) ($rec['cod'] ?? true),
            'couriers_count' => count($res['couriers'] ?? []),
            'mode' => $res['mode'] ?? 'live',
            'message' => 'Deliverable by ' . ($rec['etd'] ?? ($rec['estimated_delivery_days'] . ' days')) . ' via ' . ($rec['courier_name'] ?? 'Shiprocket Partner'),
        ]);
    }

    /**
     * Logistics Webhook Endpoint (URL intentionally excludes shiprocket/sr/kr keywords per docs)
     * POST /webhooks/logistics/status
     */
    public function webhook(Request $request)
    {
        $configuredToken = (string) StoreSetting::get('shiprocket_webhook_token', '');
        $incomingToken = (string) $request->header('x-api-key', '');

        if ($configuredToken !== '' && !hash_equals($configuredToken, $incomingToken)) {
            DeliveryWebhookLog::create([
                'event_type' => 'auth_rejected',
                'awb_code' => $request->input('awb'),
                'shiprocket_order_id' => $request->input('sr_order_id'),
                'status' => $request->input('current_status'),
                'payload' => $request->all(),
                'processed' => false,
                'error_message' => 'Invalid x-api-key header',
            ]);

            return response()->json(['status' => 'unauthorized'], 401);
        }

        $payload = $request->all();
        $awb = $payload['awb'] ?? null;
        $srOrderId = $payload['sr_order_id'] ?? null;
        $refOrderId = $payload['order_id'] ?? null;
        $currentStatus = $payload['current_status'] ?? ($payload['shipment_status'] ?? null);

        $log = DeliveryWebhookLog::create([
            'event_type' => 'tracking_update',
            'awb_code' => $awb,
            'shiprocket_order_id' => $srOrderId ? (string) $srOrderId : null,
            'status' => $currentStatus,
            'payload' => $payload,
            'processed' => false,
        ]);

        try {
            $shipment = null;
            if ($awb) {
                $shipment = Shipment::where('awb_code', $awb)->latest()->first();
            }
            if (!$shipment && $srOrderId) {
                $shipment = Shipment::where('shiprocket_order_id', (string) $srOrderId)->latest()->first();
            }
            if (!$shipment && $refOrderId) {
                $cleanOrderNo = '#' . ltrim((string) $refOrderId, '#');
                $order = Order::where('order_number', $cleanOrderNo)->orWhere('order_number', (string) $refOrderId)->first();
                if ($order) {
                    $shipment = $order->latestShipment;
                }
            }

            if ($shipment) {
                $updates = [
                    'shipment_status' => $currentStatus ?: $shipment->shipment_status,
                    'shipment_status_id' => $payload['current_status_id'] ?? ($payload['shipment_status_id'] ?? $shipment->shipment_status_id),
                    'courier_name' => $payload['courier_name'] ?? $shipment->courier_name,
                    'etd' => $payload['etd'] ?? $shipment->etd,
                    'last_api_payload' => $payload,
                    'last_synced_at' => now(),
                ];

                if (!empty($payload['scans']) && is_array($payload['scans'])) {
                    $updates['tracking_scans'] = array_reverse($payload['scans']);
                }
                if (strtoupper((string) $currentStatus) === 'DELIVERED') {
                    $updates['delivered_at'] = now();
                }

                $shipment->update($updates);
                $this->shiprocket->syncOrderFromShipment(
                    $shipment->fresh(),
                    'Webhook update: ' . ($currentStatus ?: 'Status refreshed') . ($awb ? " (AWB: {$awb})" : '')
                );

                $log->update(['processed' => true]);
            } else {
                $log->update([
                    'processed' => false,
                    'error_message' => 'No matching shipment found in local database.',
                ]);
            }
        } catch (\Throwable $e) {
            $log->update([
                'processed' => false,
                'error_message' => $e->getMessage(),
            ]);
        }

        // Shiprocket requires HTTP 200 response
        return response()->json(['success' => true, 'message' => 'Webhook received'], 200);
    }
}
