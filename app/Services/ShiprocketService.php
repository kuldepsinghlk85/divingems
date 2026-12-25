<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Shipment;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ShiprocketService
{
    public const CACHE_TOKEN_KEY = 'shiprocket_api_jwt_token';

    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.shiprocket.base_url', 'https://apiv2.shiprocket.in/v1/external'), '/');
    }

    public function isEnabled(): bool
    {
        return (bool) StoreSetting::get('shiprocket_enabled', 1);
    }

    public function getMode(): string
    {
        $mode = StoreSetting::get('shiprocket_mode');
        if ($mode) {
            return $mode;
        }
        return $this->hasCredentials() ? 'live' : 'simulation';
    }

    public function isSimulationMode(): bool
    {
        return $this->getMode() === 'simulation';
    }

    public function getEmail(): ?string
    {
        return StoreSetting::get('shiprocket_email') ?: config('services.shiprocket.email');
    }

    public function getPassword(): ?string
    {
        $stored = StoreSetting::get('shiprocket_password');
        if (!empty($stored)) {
            try {
                return Crypt::decryptString($stored);
            } catch (\Throwable $e) {
                return $stored;
            }
        }
        return config('services.shiprocket.password');
    }

    public function hasCredentials(): bool
    {
        return !empty($this->getEmail()) && !empty($this->getPassword());
    }

    public function getDefaultPickupLocation(): string
    {
        return (string) (StoreSetting::get('shiprocket_pickup_location') ?: config('services.shiprocket.pickup_location', 'Primary'));
    }

    public function getDefaultPickupPincode(): string
    {
        return (string) (StoreSetting::get('shiprocket_pickup_pincode') ?: config('services.shiprocket.pickup_pincode', '226016'));
    }

    /**
     * Build an HTTP client with proper CA certificate verification across Windows/Linux environments.
     */
    protected function baseHttp(int $timeout = 30)
    {
        $client = Http::timeout($timeout)->acceptJson()->asJson();
        $envCa = getenv('CURL_CA_BUNDLE') ?: getenv('SSL_CERT_FILE');
        $caBundle = ($envCa && file_exists($envCa))
            ? $envCa
            : (ini_get('curl.cainfo') ?: ini_get('openssl.cafile'));

        if (empty($caBundle) || !file_exists($caBundle)) {
            foreach ([
                'C:/Program Files/Git/mingw64/etc/ssl/certs/ca-bundle.crt',
                'C:/Program Files/Git/usr/ssl/certs/ca-bundle.crt',
                'C:/xampp/apache/bin/curl-ca-bundle.crt',
                '/etc/ssl/certs/ca-certificates.crt',
            ] as $candidate) {
                if (file_exists($candidate)) {
                    $caBundle = $candidate;
                    break;
                }
            }
        }

        if (!empty($caBundle) && file_exists($caBundle)) {
            $client = $client->withOptions(['verify' => $caBundle]);
        }

        return $client;
    }

    /**
     * Authenticate with Shiprocket POST /auth/login and cache token for 9 days (10-day validity).
     */
    public function authenticate(bool $forceRefresh = false): array
    {
        if ($this->isSimulationMode()) {
            return [
                'success' => true,
                'token' => 'sr_sim_token_' . md5('divingems_sim'),
                'mode' => 'simulation',
                'message' => 'Connected in Simulation / Test Sandbox Mode.',
            ];
        }

        if (!$forceRefresh && Cache::has(self::CACHE_TOKEN_KEY)) {
            return [
                'success' => true,
                'token' => Cache::get(self::CACHE_TOKEN_KEY),
                'mode' => 'live',
            ];
        }

        $email = $this->getEmail();
        $password = $this->getPassword();

        if (empty($email) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Shiprocket API Email and Password are not configured. Please update Delivery Settings.',
            ];
        }

        try {
            $response = $this->baseHttp(20)
                ->post($this->baseUrl . '/auth/login', [
                    'email' => $email,
                    'password' => $password,
                ]);

            $data = $response->json() ?? [];

            if ($response->successful() && !empty($data['token'])) {
                Cache::put(self::CACHE_TOKEN_KEY, $data['token'], now()->addDays(9));
                return [
                    'success' => true,
                    'token' => $data['token'],
                    'data' => $data,
                    'mode' => 'live',
                    'message' => 'Authenticated with Shiprocket API v2 successfully.',
                ];
            }

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => $data['message'] ?? 'Shiprocket authentication failed (HTTP ' . $response->status() . ').',
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            Log::error('Shiprocket Auth Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Connection error while authenticating with Shiprocket: ' . $e->getMessage(),
            ];
        }
    }

    public function logout(): void
    {
        if (!$this->isSimulationMode() && Cache::has(self::CACHE_TOKEN_KEY)) {
            try {
                $this->baseHttp(10)
                    ->withToken(Cache::get(self::CACHE_TOKEN_KEY))
                    ->post($this->baseUrl . '/auth/logout');
            } catch (\Throwable $e) {
                // ignore
            }
        }
        Cache::forget(self::CACHE_TOKEN_KEY);
    }

    /**
     * Core authenticated HTTP request wrapper with 401 token refresh retry.
     */
    protected function request(string $method, string $endpoint, array $payload = [], bool $retryOn401 = true): array
    {
        $auth = $this->authenticate();
        if (!$auth['success']) {
            return $auth;
        }

        $token = $auth['token'];
        $url = $this->baseUrl . '/' . ltrim($endpoint, '/');

        try {
            $client = $this->baseHttp(30)->withToken($token);

            /** @var Response $response */
            $response = match (strtoupper($method)) {
                'GET' => $client->get($url, $payload),
                'POST' => $client->post($url, $payload),
                'PUT' => $client->put($url, $payload),
                'DELETE' => $client->delete($url, $payload),
                default => $client->get($url, $payload),
            };

            if ($response->status() === 401 && $retryOn401) {
                Cache::forget(self::CACHE_TOKEN_KEY);
                return $this->request($method, $endpoint, $payload, false);
            }

            $data = $response->json();
            if (!is_array($data)) {
                $data = ['raw' => $response->body()];
            }

            if ($response->successful()) {
                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $data,
                ];
            }

            $errMsg = $this->extractErrorMessage($data, $response->status());
            Log::warning("Shiprocket API Error [{$method} {$endpoint}]", [
                'status' => $response->status(),
                'message' => $errMsg,
                'response' => $data,
            ]);

            return [
                'success' => false,
                'status' => $response->status(),
                'message' => $errMsg,
                'data' => $data,
            ];
        } catch (\Throwable $e) {
            Log::error("Shiprocket HTTP Exception [{$method} {$endpoint}]: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Shiprocket API communication failed: ' . $e->getMessage(),
            ];
        }
    }

    protected function extractErrorMessage(array $data, int $status): string
    {
        if (!empty($data['errors']) && is_array($data['errors'])) {
            $flat = [];
            array_walk_recursive($data['errors'], function ($v) use (&$flat) {
                if (is_string($v)) {
                    $flat[] = $v;
                }
            });
            if (!empty($flat)) {
                return implode(' | ', array_slice($flat, 0, 4));
            }
        }
        if (!empty($data['message'])) {
            return (string) $data['message'];
        }
        return "Shiprocket API returned HTTP {$status}";
    }

    /**
     * GET /account/details/wallet-balance
     */
    public function getWalletBalance(): array
    {
        if ($this->isSimulationMode()) {
            return [
                'success' => true,
                'balance' => 12450.00,
                'mode' => 'simulation',
            ];
        }

        $res = $this->request('GET', '/account/details/wallet-balance');
        if (!$res['success']) {
            return $res;
        }

        return [
            'success' => true,
            'balance' => (float) ($res['data']['data']['balance_amount'] ?? 0),
            'data' => $res['data'],
            'mode' => 'live',
        ];
    }

    /**
     * GET /settings/company/pickup
     */
    public function getPickupLocations(): array
    {
        if ($this->isSimulationMode()) {
            return [
                'success' => true,
                'locations' => [
                    [
                        'id' => 1001,
                        'pickup_location' => $this->getDefaultPickupLocation(),
                        'name' => StoreSetting::get('store_name', 'DIVINGEMS Luxury Jewels'),
                        'address' => StoreSetting::get('store_address', '14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016'),
                        'city' => 'Lucknow',
                        'state' => 'Uttar Pradesh',
                        'country' => 'India',
                        'pin_code' => $this->getDefaultPickupPincode(),
                        'phone' => '9194269505',
                        'email' => StoreSetting::get('contact_email', 'divingems@gmail.com'),
                        'status' => 2,
                        'phone_verified' => 1,
                    ],
                ],
            ];
        }

        $res = $this->request('GET', '/settings/company/pickup');
        if (!$res['success']) {
            return $res;
        }

        return [
            'success' => true,
            'locations' => $res['data']['data']['shipping_address'] ?? [],
            'data' => $res['data'],
        ];
    }

    /**
     * POST /settings/company/addpickup
     */
    public function addPickupLocation(array $input): array
    {
        if ($this->isSimulationMode()) {
            StoreSetting::set('shiprocket_pickup_location', $input['pickup_location'], 'delivery');
            StoreSetting::set('shiprocket_pickup_pincode', $input['pin_code'], 'delivery');
            return [
                'success' => true,
                'message' => 'Pickup location added in simulation mode and set as default.',
                'data' => ['pickup_id' => rand(10000, 99999), 'address' => $input],
            ];
        }

        $payload = [
            'pickup_location' => $input['pickup_location'],
            'name' => $input['name'],
            'email' => $input['email'],
            'phone' => $this->sanitizePhone($input['phone']),
            'address' => $input['address'],
            'address_2' => $input['address_2'] ?? '',
            'city' => $input['city'],
            'state' => $input['state'],
            'country' => $input['country'] ?? 'India',
            'pin_code' => $input['pin_code'],
        ];

        $res = $this->request('POST', '/settings/company/addpickup', $payload);
        if ($res['success']) {
            $res['message'] = 'Pickup location created in Shiprocket successfully.';
        }
        return $res;
    }

    /**
     * GET /courier/serviceability/
     */
    public function checkServiceability(string $pickupPincode, string $deliveryPincode, float $weight = 0.5, bool $cod = false, array $extra = []): array
    {
        $pickupPincode = preg_replace('/[^0-9]/', '', $pickupPincode);
        $deliveryPincode = preg_replace('/[^0-9]/', '', $deliveryPincode);

        if ($this->isSimulationMode()) {
            $distanceFactor = abs((int) substr($pickupPincode, 0, 2) - (int) substr($deliveryPincode, 0, 2));
            $daysBase = $distanceFactor <= 5 ? 2 : ($distanceFactor <= 25 ? 3 : 5);
            $baseRate = 48 + ($weight > 0.5 ? ($weight - 0.5) * 40 : 0) + ($distanceFactor > 20 ? 18 : 0);

            $couriers = [
                [
                    'courier_company_id' => 43,
                    'courier_name' => 'Delhivery Air Express',
                    'rate' => round($baseRate + 24, 2),
                    'freight_charge' => round($baseRate + 24, 2),
                    'cod_charges' => $cod ? 30 : 0,
                    'estimated_delivery_days' => (string) max(1, $daysBase - 1),
                    'etd' => now()->addDays(max(1, $daysBase - 1))->format('M d, Y'),
                    'rating' => 4.7,
                    'delivery_performance' => 4.8,
                    'cod' => 1,
                    'is_surface' => false,
                ],
                [
                    'courier_company_id' => 51,
                    'courier_name' => 'Blue Dart Priority',
                    'rate' => round($baseRate + 42, 2),
                    'freight_charge' => round($baseRate + 42, 2),
                    'cod_charges' => $cod ? 35 : 0,
                    'estimated_delivery_days' => (string) max(1, $daysBase - 1),
                    'etd' => now()->addDays(max(1, $daysBase - 1))->format('M d, Y'),
                    'rating' => 4.9,
                    'delivery_performance' => 4.9,
                    'cod' => 1,
                    'is_surface' => false,
                ],
                [
                    'courier_company_id' => 25,
                    'courier_name' => 'Xpressbees Surface',
                    'rate' => round($baseRate, 2),
                    'freight_charge' => round($baseRate, 2),
                    'cod_charges' => $cod ? 25 : 0,
                    'estimated_delivery_days' => (string) ($daysBase + 1),
                    'etd' => now()->addDays($daysBase + 1)->format('M d, Y'),
                    'rating' => 4.3,
                    'delivery_performance' => 4.4,
                    'cod' => 1,
                    'is_surface' => true,
                ],
                [
                    'courier_company_id' => 10,
                    'courier_name' => 'DTDC Surface Insured',
                    'rate' => round($baseRate + 12, 2),
                    'freight_charge' => round($baseRate + 12, 2),
                    'cod_charges' => $cod ? 25 : 0,
                    'estimated_delivery_days' => (string) $daysBase,
                    'etd' => now()->addDays($daysBase)->format('M d, Y'),
                    'rating' => 4.5,
                    'delivery_performance' => 4.5,
                    'cod' => 1,
                    'is_surface' => true,
                ],
            ];

            return [
                'success' => true,
                'serviceable' => true,
                'couriers' => $couriers,
                'recommended' => $couriers[0],
                'cheapest' => $couriers[2],
                'mode' => 'simulation',
            ];
        }

        $query = array_filter([
            'pickup_postcode' => $pickupPincode,
            'delivery_postcode' => $deliveryPincode,
            'cod' => $cod ? 1 : 0,
            'weight' => max(0.1, $weight),
            'length' => $extra['length'] ?? null,
            'breadth' => $extra['breadth'] ?? null,
            'height' => $extra['height'] ?? null,
            'declared_value' => $extra['declared_value'] ?? null,
            'order_id' => $extra['shiprocket_order_id'] ?? null,
            'mode' => $extra['mode'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $res = $this->request('GET', '/courier/serviceability/', $query);
        if (!$res['success']) {
            return $res;
        }

        $companies = $res['data']['data']['available_courier_companies'] ?? [];
        $recommendedId = $res['data']['data']['recommended_courier_company_id'] ?? null;

        usort($companies, fn ($a, $b) => ($a['rate'] ?? 99999) <=> ($b['rate'] ?? 99999));

        $recommended = null;
        foreach ($companies as $c) {
            if ($recommendedId && (int) ($c['courier_company_id'] ?? 0) === (int) $recommendedId) {
                $recommended = $c;
                break;
            }
        }
        $recommended = $recommended ?: ($companies[0] ?? null);

        return [
            'success' => true,
            'serviceable' => count($companies) > 0,
            'couriers' => $companies,
            'recommended' => $recommended,
            'cheapest' => $companies[0] ?? null,
            'data' => $res['data'],
            'mode' => 'live',
        ];
    }

    /**
     * POST /orders/create/adhoc
     */
    public function createOrder(Order $order, array $options = []): array
    {
        $order->loadMissing('items.product');

        $weight = (float) ($options['weight'] ?? StoreSetting::get('shiprocket_default_weight', 0.5));
        $length = (float) ($options['length'] ?? StoreSetting::get('shiprocket_default_length', 15));
        $breadth = (float) ($options['breadth'] ?? StoreSetting::get('shiprocket_default_breadth', 12));
        $height = (float) ($options['height'] ?? StoreSetting::get('shiprocket_default_height', 8));
        $pickupLocation = $options['pickup_location'] ?? $this->getDefaultPickupLocation();

        $existingCount = $order->shipments()->where('type', 'forward')->count();
        $srRefOrderId = ltrim($order->order_number, '#') . ($existingCount > 0 ? '-' . ($existingCount + 1) : '');

        if ($this->isSimulationMode()) {
            $srOrderId = (string) rand(250000000, 299999999);
            $srShipmentId = (string) rand(240000000, 249999999);

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'type' => 'forward',
                'provider' => 'shiprocket',
                'shiprocket_order_id' => $srOrderId,
                'shiprocket_shipment_id' => $srShipmentId,
                'channel_id' => StoreSetting::get('shiprocket_channel_id'),
                'pickup_location' => $pickupLocation,
                'shipment_status' => 'NEW',
                'shipment_status_id' => 1,
                'weight' => $weight,
                'length' => $length,
                'breadth' => $breadth,
                'height' => $height,
                'last_api_payload' => [
                    'mode' => 'simulation',
                    'order_id' => $srOrderId,
                    'shipment_id' => $srShipmentId,
                    'status' => 'NEW',
                ],
                'last_synced_at' => now(),
            ]);

            $this->syncOrderFromShipment($shipment, 'Shiprocket order created (Simulation): SR#' . $srOrderId);

            return [
                'success' => true,
                'shipment' => $shipment,
                'message' => "Shiprocket order #{$srOrderId} created (Simulation Mode).",
            ];
        }

        $nameParts = preg_split('/\s+/', trim($order->customer_name), 2);
        $firstName = $nameParts[0] ?? 'Customer';
        $lastName = $nameParts[1] ?? '';

        $orderItems = [];
        foreach ($order->items as $idx => $item) {
            $orderItems[] = [
                'name' => Str::limit($item->product_name, 100, ''),
                'sku' => $item->product?->sku ?: ('DG-ITEM-' . ($item->product_id ?? ($idx + 1))),
                'units' => max(1, (int) $item->quantity),
                'selling_price' => (float) $item->price,
                'discount' => 0,
                'tax' => 0,
                'hsn' => '7113', // HSN for Jewellery / Gemstones
            ];
        }

        if (empty($orderItems)) {
            $orderItems[] = [
                'name' => 'DIVINGEMS Order ' . $order->order_number,
                'sku' => 'DG-ORDER-' . $order->id,
                'units' => 1,
                'selling_price' => (float) $order->subtotal,
            ];
        }

        $payload = [
            'order_id' => $srRefOrderId,
            'order_date' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i'),
            'pickup_location' => $pickupLocation,
            'comment' => Str::limit((string) ($order->notes ?: 'DIVINGEMS Insured Sacred Consignment'), 200, ''),
            'billing_customer_name' => $firstName,
            'billing_last_name' => $lastName,
            'billing_address' => Str::limit($order->shipping_address, 180, ''),
            'billing_address_2' => '',
            'billing_city' => $order->city ?: 'Lucknow',
            'billing_pincode' => preg_replace('/[^0-9]/', '', (string) $order->postal_code) ?: '226016',
            'billing_state' => $order->state ?: 'Uttar Pradesh',
            'billing_country' => $order->country ?: 'India',
            'billing_email' => $order->customer_email,
            'billing_phone' => $this->sanitizePhone($order->customer_phone),
            'shipping_is_billing' => true,
            'order_items' => $orderItems,
            'payment_method' => strtolower($order->payment_method) === 'cod' ? 'COD' : 'Prepaid',
            'shipping_charges' => (float) $order->shipping_amount,
            'giftwrap_charges' => 0,
            'transaction_charges' => 0,
            'total_discount' => (float) $order->discount_amount,
            'sub_total' => (float) $order->subtotal,
            'length' => $length,
            'breadth' => $breadth,
            'height' => $height,
            'weight' => $weight,
        ];

        $channelId = StoreSetting::get('shiprocket_channel_id');
        if (!empty($channelId)) {
            $payload['channel_id'] = $channelId;
        }

        $res = $this->request('POST', '/orders/create/adhoc', $payload);
        if (!$res['success']) {
            return $res;
        }

        $data = $res['data'];
        $shipment = Shipment::create([
            'order_id' => $order->id,
            'type' => 'forward',
            'provider' => 'shiprocket',
            'shiprocket_order_id' => (string) ($data['order_id'] ?? ''),
            'shiprocket_shipment_id' => (string) ($data['shipment_id'] ?? ''),
            'channel_id' => $channelId ?: null,
            'pickup_location' => $pickupLocation,
            'awb_code' => $data['awb_code'] ?? null,
            'courier_company_id' => $data['courier_company_id'] ?? null,
            'courier_name' => $data['courier_name'] ?? null,
            'shipment_status' => $data['status'] ?? 'NEW',
            'shipment_status_id' => $data['status_code'] ?? 1,
            'weight' => $weight,
            'length' => $length,
            'breadth' => $breadth,
            'height' => $height,
            'last_api_payload' => $data,
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, 'Pushed order to Shiprocket: SR#' . $shipment->shiprocket_order_id);

        return [
            'success' => true,
            'shipment' => $shipment,
            'data' => $data,
            'message' => 'Order created in Shiprocket successfully (ID: ' . $shipment->shiprocket_order_id . ').',
        ];
    }

    /**
     * POST /courier/assign/awb
     */
    public function assignAwb(Shipment $shipment, ?int $courierCompanyId = null, ?string $courierName = null, ?float $freightCharge = null): array
    {
        if (empty($shipment->shiprocket_shipment_id)) {
            return ['success' => false, 'message' => 'Missing Shiprocket Shipment ID.'];
        }

        if ($this->isSimulationMode()) {
            $awb = 'SR' . strtoupper(Str::random(3)) . rand(10000000, 99999999);
            $chosenCourier = $courierName ?: 'Delhivery Air Express';
            $chosenId = $courierCompanyId ?: 43;

            $shipment->update([
                'awb_code' => $awb,
                'courier_company_id' => $chosenId,
                'courier_name' => $chosenCourier,
                'shipment_status' => 'AWB ASSIGNED',
                'shipment_status_id' => 2,
                'shipping_charges' => $freightCharge ?? 72.00,
                'etd' => now()->addDays(3)->format('M d, Y'),
                'routing_code' => 'JAI/DEL/04',
                'track_url' => route('order.track', ['order_number' => $shipment->order->order_number]),
                'tracking_scans' => [
                    [
                        'date' => now()->format('Y-m-d H:i:s'),
                        'status' => 'AWB_ASSIGNED',
                        'activity' => "AWB {$awb} assigned to {$chosenCourier}",
                        'location' => 'Jaipur Fulfilment Atelier (Rajasthan)',
                        'sr-status-label' => 'AWB ASSIGNED',
                    ],
                ],
                'last_synced_at' => now(),
            ]);

            $this->syncOrderFromShipment($shipment, "AWB {$awb} assigned via {$chosenCourier}");

            return [
                'success' => true,
                'shipment' => $shipment->fresh(),
                'message' => "AWB {$awb} assigned via {$chosenCourier} (Simulation Mode).",
            ];
        }

        $payload = [
            'shipment_id' => $shipment->shiprocket_shipment_id,
        ];
        if ($courierCompanyId) {
            $payload['courier_id'] = $courierCompanyId;
        }
        if ($shipment->type === 'return') {
            $payload['is_return'] = 1;
        }

        $res = $this->request('POST', '/courier/assign/awb', $payload);
        if (!$res['success']) {
            return $res;
        }

        $awbStatus = $res['data']['awb_assign_status'] ?? 0;
        $awbData = $res['data']['response']['data'] ?? [];

        if ((int) $awbStatus !== 1 && empty($awbData['awb_code'])) {
            return [
                'success' => false,
                'message' => $awbData['awb_assign_error'] ?? ($res['data']['message'] ?? 'Shiprocket could not assign AWB for this courier.'),
                'data' => $res['data'],
            ];
        }

        $shipment->update([
            'awb_code' => $awbData['awb_code'] ?? $shipment->awb_code,
            'courier_company_id' => $awbData['courier_company_id'] ?? $courierCompanyId,
            'courier_name' => $awbData['courier_name'] ?? $courierName,
            'shipment_status' => 'AWB ASSIGNED',
            'shipment_status_id' => 2,
            'routing_code' => $awbData['routing_code'] ?? null,
            'pickup_scheduled_date' => !empty($awbData['pickup_scheduled_date']) ? Carbon::parse($awbData['pickup_scheduled_date']) : $shipment->pickup_scheduled_date,
            'track_url' => !empty($awbData['awb_code']) ? ('https://shiprocket.co/tracking/' . $awbData['awb_code']) : null,
            'last_api_payload' => $res['data'],
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, "Courier {$shipment->courier_name} & AWB {$shipment->awb_code} assigned.");

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'data' => $res['data'],
            'message' => 'AWB ' . $shipment->awb_code . ' assigned via ' . $shipment->courier_name . '.',
        ];
    }

    /**
     * POST /courier/generate/pickup
     */
    public function requestPickup(Shipment $shipment): array
    {
        if (empty($shipment->shiprocket_shipment_id)) {
            return ['success' => false, 'message' => 'Missing Shiprocket Shipment ID.'];
        }

        if ($this->isSimulationMode()) {
            $token = 'PKP-' . date('Ymd') . '-' . rand(1000, 9999);
            $scheduled = now()->addDay()->setTime(11, 0);
            $scans = $shipment->tracking_scans ?? [];
            array_unshift($scans, [
                'date' => now()->format('Y-m-d H:i:s'),
                'status' => 'PKP_SCHED',
                'activity' => 'Pickup Scheduled — Token: ' . $token,
                'location' => 'Jaipur Fulfilment Atelier (Rajasthan)',
                'sr-status-label' => 'PICKUP SCHEDULED',
            ]);

            $shipment->update([
                'shipment_status' => 'PICKUP SCHEDULED',
                'shipment_status_id' => 3,
                'pickup_scheduled_date' => $scheduled,
                'pickup_token_number' => $token,
                'tracking_scans' => $scans,
                'last_synced_at' => now(),
            ]);

            $this->syncOrderFromShipment($shipment, "Pickup scheduled for {$scheduled->format('M d, Y h:i A')} ({$token}).", 'packed');

            return [
                'success' => true,
                'shipment' => $shipment->fresh(),
                'message' => "Pickup scheduled successfully (Token: {$token}).",
            ];
        }

        $res = $this->request('POST', '/courier/generate/pickup', [
            'shipment_id' => [(int) $shipment->shiprocket_shipment_id],
        ]);

        if (!$res['success']) {
            return $res;
        }

        $respData = $res['data']['response'] ?? [];
        $shipment->update([
            'shipment_status' => 'PICKUP SCHEDULED',
            'shipment_status_id' => $respData['status'] ?? 3,
            'pickup_scheduled_date' => !empty($respData['pickup_scheduled_date']) ? Carbon::parse($respData['pickup_scheduled_date']) : now()->addDay(),
            'pickup_token_number' => $respData['pickup_token_number'] ?? null,
            'last_api_payload' => $res['data'],
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, 'Courier pickup scheduled. Token: ' . ($shipment->pickup_token_number ?? 'Confirmed'), 'packed');

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'data' => $res['data'],
            'message' => 'Courier pickup requested successfully.',
        ];
    }

    /**
     * POST /courier/generate/label
     */
    public function generateLabel(Shipment $shipment): array
    {
        if (empty($shipment->shiprocket_shipment_id)) {
            return ['success' => false, 'message' => 'Missing Shiprocket Shipment ID.'];
        }

        if ($this->isSimulationMode()) {
            $url = route('admin.orders.invoice', $shipment->order_id) . '?doc=shipping-label&awb=' . urlencode((string) $shipment->awb_code);
            $shipment->update(['label_url' => $url]);
            return [
                'success' => true,
                'label_url' => $url,
                'message' => 'Shipping label generated (Simulation preview).',
            ];
        }

        $res = $this->request('POST', '/courier/generate/label', [
            'shipment_id' => [(int) $shipment->shiprocket_shipment_id],
        ]);

        if (!$res['success']) {
            return $res;
        }

        $labelUrl = $res['data']['label_url'] ?? null;
        if ($labelUrl) {
            $shipment->update(['label_url' => $labelUrl]);
        }

        return [
            'success' => !empty($labelUrl),
            'label_url' => $labelUrl,
            'message' => $labelUrl ? 'Shipping label generated successfully.' : ($res['data']['response'] ?? 'Label URL not returned yet.'),
            'data' => $res['data'],
        ];
    }

    /**
     * POST /manifests/generate
     */
    public function generateManifest(Shipment $shipment): array
    {
        if (empty($shipment->shiprocket_shipment_id)) {
            return ['success' => false, 'message' => 'Missing Shiprocket Shipment ID.'];
        }

        if ($this->isSimulationMode()) {
            $url = route('admin.orders.invoice', $shipment->order_id) . '?doc=manifest&awb=' . urlencode((string) $shipment->awb_code);
            $shipment->update([
                'manifest_url' => $url,
                'shipment_status' => in_array($shipment->shipment_status, ['NEW', 'AWB ASSIGNED', 'PICKUP SCHEDULED']) ? 'MANIFEST GENERATED' : $shipment->shipment_status,
            ]);
            return [
                'success' => true,
                'manifest_url' => $url,
                'message' => 'Manifest generated (Simulation preview).',
            ];
        }

        $res = $this->request('POST', '/manifests/generate', [
            'shipment_id' => [(int) $shipment->shiprocket_shipment_id],
        ]);

        if (!$res['success']) {
            return $res;
        }

        $manifestUrl = $res['data']['manifest_url'] ?? null;
        if (!$manifestUrl && !empty($shipment->shiprocket_order_id)) {
            $printRes = $this->request('POST', '/manifests/print', [
                'order_ids' => [(int) $shipment->shiprocket_order_id],
            ]);
            $manifestUrl = $printRes['data']['manifest_url'] ?? null;
        }

        if ($manifestUrl) {
            $shipment->update(['manifest_url' => $manifestUrl]);
        }

        return [
            'success' => !empty($manifestUrl),
            'manifest_url' => $manifestUrl,
            'message' => $manifestUrl ? 'Manifest generated successfully.' : 'Manifest could not be generated (ensure pickup is scheduled).',
            'data' => $res['data'],
        ];
    }

    /**
     * POST /orders/print/invoice
     */
    public function generateInvoice(Shipment $shipment): array
    {
        if (empty($shipment->shiprocket_order_id)) {
            return ['success' => false, 'message' => 'Missing Shiprocket Order ID.'];
        }

        if ($this->isSimulationMode()) {
            $url = route('admin.orders.invoice', $shipment->order_id);
            $shipment->update(['invoice_url' => $url]);
            return [
                'success' => true,
                'invoice_url' => $url,
                'message' => 'Tax invoice ready.',
            ];
        }

        $res = $this->request('POST', '/orders/print/invoice', [
            'ids' => [(int) $shipment->shiprocket_order_id],
        ]);

        if (!$res['success']) {
            return $res;
        }

        $invoiceUrl = $res['data']['invoice_url'] ?? null;
        if ($invoiceUrl) {
            $shipment->update(['invoice_url' => $invoiceUrl]);
        }

        return [
            'success' => !empty($invoiceUrl),
            'invoice_url' => $invoiceUrl,
            'message' => $invoiceUrl ? 'Shiprocket tax invoice generated.' : 'Invoice URL unavailable.',
            'data' => $res['data'],
        ];
    }

    /**
     * GET /courier/track/shipment/{shipment_id} or /courier/track/awb/{awb}
     */
    public function syncTracking(Shipment $shipment): array
    {
        if ($this->isSimulationMode()) {
            return $this->advanceSimulatedTracking($shipment);
        }

        $endpoint = !empty($shipment->awb_code)
            ? '/courier/track/awb/' . urlencode($shipment->awb_code)
            : '/courier/track/shipment/' . urlencode((string) $shipment->shiprocket_shipment_id);

        $res = $this->request('GET', $endpoint);
        if (!$res['success']) {
            return $res;
        }

        $trackData = $res['data']['tracking_data'] ?? [];
        if (empty($trackData)) {
            return ['success' => false, 'message' => 'No tracking data returned by Shiprocket yet.'];
        }

        $trackRow = $trackData['shipment_track'][0] ?? [];
        $activities = $trackData['shipment_track_activities'] ?? [];

        $currentStatus = $trackRow['current_status'] ?? $shipment->shipment_status;
        $statusId = $trackData['shipment_status'] ?? $shipment->shipment_status_id;
        $etd = $trackRow['edd'] ?? $shipment->etd;
        $deliveredAt = !empty($trackRow['delivered_date']) ? Carbon::parse($trackRow['delivered_date']) : $shipment->delivered_at;

        $shipment->update([
            'shipment_status' => $currentStatus,
            'shipment_status_id' => $statusId,
            'courier_name' => $trackRow['courier_name'] ?? $shipment->courier_name,
            'etd' => $etd,
            'delivered_at' => $deliveredAt,
            'track_url' => $trackData['track_url'] ?? $shipment->track_url,
            'tracking_scans' => $activities,
            'last_api_payload' => $res['data'],
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, 'Synced live status from Shiprocket: ' . $currentStatus);

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'message' => 'Live tracking synced: ' . $currentStatus,
        ];
    }

    /**
     * Advance simulated tracking milestones for instant testing without live courier handover.
     */
    public function advanceSimulatedTracking(Shipment $shipment, ?string $targetStatus = null): array
    {
        $flow = [
            'NEW' => ['status' => 'AWB ASSIGNED', 'id' => 2, 'activity' => 'AWB assigned and manifest prepared', 'loc' => 'Jaipur Hub (Rajasthan)'],
            'AWB ASSIGNED' => ['status' => 'PICKUP SCHEDULED', 'id' => 3, 'activity' => 'Courier pickup scheduled', 'loc' => 'Jaipur Hub (Rajasthan)'],
            'PICKUP SCHEDULED' => ['status' => 'PICKED UP', 'id' => 42, 'activity' => 'Shipment picked up by courier partner', 'loc' => 'Jaipur_JohariBazar_PC (Rajasthan)'],
            'MANIFEST GENERATED' => ['status' => 'PICKED UP', 'id' => 42, 'activity' => 'Shipment picked up by courier partner', 'loc' => 'Jaipur_JohariBazar_PC (Rajasthan)'],
            'PICKED UP' => ['status' => 'IN TRANSIT', 'id' => 18, 'activity' => 'In Transit — Departed Origin Sorting Center', 'loc' => 'Jaipur_Gateway_GW (Rajasthan)'],
            'IN TRANSIT' => ['status' => 'OUT FOR DELIVERY', 'id' => 17, 'activity' => 'Out for Delivery with field executive', 'loc' => ($shipment->order->city ?? 'Destination') . ' Delivery Hub'],
            'OUT FOR DELIVERY' => ['status' => 'DELIVERED', 'id' => 7, 'activity' => 'Delivered safely with OTP verification', 'loc' => ($shipment->order->city ?? 'Customer Address')],
        ];

        $curr = strtoupper((string) $shipment->shipment_status);
        $next = $flow[$curr] ?? null;

        if ($targetStatus) {
            foreach ($flow as $step) {
                if (strtoupper($step['status']) === strtoupper($targetStatus)) {
                    $next = $step;
                    break;
                }
            }
        }

        if (!$next) {
            return [
                'success' => true,
                'shipment' => $shipment,
                'message' => 'Shipment is already in terminal status: ' . $shipment->shipment_status,
            ];
        }

        $scans = $shipment->tracking_scans ?? [];
        array_unshift($scans, [
            'date' => now()->format('Y-m-d H:i:s'),
            'status' => str_replace(' ', '_', $next['status']),
            'activity' => $next['activity'],
            'location' => $next['loc'],
            'sr-status' => (string) $next['id'],
            'sr-status-label' => $next['status'],
        ]);

        $shipment->update([
            'shipment_status' => $next['status'],
            'shipment_status_id' => $next['id'],
            'delivered_at' => $next['status'] === 'DELIVERED' ? now() : $shipment->delivered_at,
            'tracking_scans' => $scans,
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, 'Shipment update: ' . $next['activity']);

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'message' => 'Tracking updated to ' . $next['status'],
        ];
    }

    /**
     * POST /orders/cancel/shipment/awbs or POST /orders/cancel
     */
    public function cancelShipment(Shipment $shipment): array
    {
        if (!$this->isSimulationMode()) {
            if (!empty($shipment->awb_code)) {
                $res = $this->request('POST', '/orders/cancel/shipment/awbs', [
                    'awbs' => [$shipment->awb_code],
                ]);
            } elseif (!empty($shipment->shiprocket_order_id)) {
                $res = $this->request('POST', '/orders/cancel', [
                    'ids' => [(int) $shipment->shiprocket_order_id],
                ]);
            } else {
                return ['success' => false, 'message' => 'No Shiprocket Order ID or AWB found to cancel.'];
            }

            if (!$res['success']) {
                return $res;
            }
        }

        $scans = $shipment->tracking_scans ?? [];
        array_unshift($scans, [
            'date' => now()->format('Y-m-d H:i:s'),
            'status' => 'CANCELLED',
            'activity' => 'Shipment cancelled via DIVINGEMS Admin',
            'location' => 'Admin Portal',
            'sr-status-label' => 'CANCELLED',
        ]);

        $shipment->update([
            'shipment_status' => 'CANCELLED',
            'tracking_scans' => $scans,
            'last_synced_at' => now(),
        ]);

        $this->syncOrderFromShipment($shipment, 'Shiprocket shipment cancelled.');

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'message' => 'Shipment cancelled successfully.',
        ];
    }

    /**
     * GET /ndr/all
     */
    public function getNdrShipments(): array
    {
        if ($this->isSimulationMode()) {
            $ndrShipments = Shipment::with('order')
                ->whereIn('shipment_status', ['UNDELIVERED', 'NDR', 'OUT FOR DELIVERY'])
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($s) {
                    return [
                        'id' => $s->shiprocket_order_id,
                        'shipment_id' => $s->shiprocket_shipment_id,
                        'awb_code' => $s->awb_code,
                        'customer_name' => $s->order?->customer_name,
                        'customer_phone' => $s->order?->customer_phone,
                        'customer_city' => $s->order?->city,
                        'courier' => $s->courier_name,
                        'status' => $s->shipment_status,
                        'reason' => 'Customer requested future delivery / unreachable',
                        'attempts' => 1,
                    ];
                })->toArray();

            return [
                'success' => true,
                'items' => $ndrShipments,
                'mode' => 'simulation',
            ];
        }

        $res = $this->request('GET', '/ndr/all');
        if (!$res['success']) {
            return $res;
        }

        return [
            'success' => true,
            'items' => $res['data']['data'] ?? [],
            'mode' => 'live',
        ];
    }

    /**
     * POST /ndr/{awb}/action
     */
    public function actionNdr(string $awb, string $action, string $comments = ''): array
    {
        if ($this->isSimulationMode()) {
            $shipment = Shipment::where('awb_code', $awb)->first();
            if ($shipment) {
                $scans = $shipment->tracking_scans ?? [];
                array_unshift($scans, [
                    'date' => now()->format('Y-m-d H:i:s'),
                    'status' => 'NDR_ACTION',
                    'activity' => "NDR Action ({$action}): {$comments}",
                    'location' => 'Courier Hub',
                ]);
                $shipment->update([
                    'shipment_status' => $action === 'return' ? 'RTO' : 'OUT FOR DELIVERY',
                    'tracking_scans' => $scans,
                ]);
            }
            return ['success' => true, 'message' => "NDR action '{$action}' submitted (Simulation Mode)."];
        }

        $res = $this->request('POST', '/ndr/' . urlencode($awb) . '/action', [
            'action' => $action,
            'comments' => $comments,
        ]);

        if ($res['success']) {
            $res['message'] = $res['data']['status'] ?? 'NDR action updated in Shiprocket.';
        }
        return $res;
    }

    /**
     * POST /orders/create/return
     */
    public function createReturnOrder(Order $order, array $options = []): array
    {
        $order->loadMissing('items.product');

        $weight = (float) ($options['weight'] ?? 0.5);
        $length = (float) ($options['length'] ?? 15);
        $breadth = (float) ($options['breadth'] ?? 12);
        $height = (float) ($options['height'] ?? 8);

        if ($this->isSimulationMode()) {
            $srOrderId = (string) rand(350000000, 399999999);
            $srShipmentId = (string) rand(340000000, 349999999);

            $shipment = Shipment::create([
                'order_id' => $order->id,
                'type' => 'return',
                'provider' => 'shiprocket',
                'shiprocket_order_id' => $srOrderId,
                'shiprocket_shipment_id' => $srShipmentId,
                'pickup_location' => $this->getDefaultPickupLocation(),
                'shipment_status' => 'RETURN PENDING',
                'shipment_status_id' => 21,
                'weight' => $weight,
                'length' => $length,
                'breadth' => $breadth,
                'height' => $height,
                'last_synced_at' => now(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $order->order_status,
                'comment' => "Return pickup order created in Shiprocket (SR#{$srOrderId}).",
                'created_by' => auth()->user()->name ?? 'Shiprocket Admin',
            ]);

            return [
                'success' => true,
                'shipment' => $shipment,
                'message' => "Return pickup order #{$srOrderId} created (Simulation Mode).",
            ];
        }

        $nameParts = preg_split('/\s+/', trim($order->customer_name), 2);
        $items = [];
        foreach ($order->items as $idx => $item) {
            $items[] = [
                'sku' => $item->product?->sku ?: ('DG-RET-' . ($item->product_id ?? ($idx + 1))),
                'name' => Str::limit($item->product_name, 100, ''),
                'units' => max(1, (int) $item->quantity),
                'selling_price' => (float) $item->price,
                'discount' => 0,
                'qc_enable' => true,
                'hsn' => '7113',
            ];
        }

        $payload = [
            'order_id' => 'RET-' . ltrim($order->order_number, '#') . '-' . time(),
            'order_date' => now()->format('Y-m-d'),
            'pickup_customer_name' => $nameParts[0] ?? 'Customer',
            'pickup_last_name' => $nameParts[1] ?? '',
            'pickup_address' => Str::limit($order->shipping_address, 180, ''),
            'pickup_city' => $order->city ?: 'Lucknow',
            'pickup_state' => $order->state ?: 'Uttar Pradesh',
            'pickup_country' => $order->country ?: 'India',
            'pickup_pincode' => preg_replace('/[^0-9]/', '', (string) $order->postal_code) ?: '226016',
            'pickup_email' => $order->customer_email,
            'pickup_phone' => $this->sanitizePhone($order->customer_phone),
            'shipping_customer_name' => StoreSetting::get('store_name', 'DIVINGEMS'),
            'shipping_last_name' => 'Atelier',
            'shipping_address' => Str::limit(StoreSetting::get('store_address', '14/1138, Indira Nagar, Lucknow, Uttar Pradesh - 226016'), 180, ''),
            'shipping_city' => 'Lucknow',
            'shipping_state' => 'Uttar Pradesh',
            'shipping_country' => 'India',
            'shipping_pincode' => $this->getDefaultPickupPincode(),
            'shipping_email' => StoreSetting::get('contact_email', 'divingems@gmail.com'),
            'shipping_phone' => $this->sanitizePhone(StoreSetting::get('contact_phone', '9194269505')),
            'order_items' => $items,
            'payment_method' => 'PREPAID',
            'total_discount' => 0,
            'sub_total' => (float) $order->subtotal,
            'length' => $length,
            'breadth' => $breadth,
            'height' => $height,
            'weight' => $weight,
        ];

        $res = $this->request('POST', '/orders/create/return', $payload);
        if (!$res['success']) {
            return $res;
        }

        $data = $res['data'];
        $shipment = Shipment::create([
            'order_id' => $order->id,
            'type' => 'return',
            'provider' => 'shiprocket',
            'shiprocket_order_id' => (string) ($data['order_id'] ?? ''),
            'shiprocket_shipment_id' => (string) ($data['shipment_id'] ?? ''),
            'pickup_location' => $this->getDefaultPickupLocation(),
            'shipment_status' => $data['status'] ?? 'RETURN PENDING',
            'shipment_status_id' => $data['status_code'] ?? 21,
            'weight' => $weight,
            'length' => $length,
            'breadth' => $breadth,
            'height' => $height,
            'last_api_payload' => $data,
            'last_synced_at' => now(),
        ]);

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->order_status,
            'comment' => 'Return order created in Shiprocket (SR#' . $shipment->shiprocket_order_id . ').',
            'created_by' => auth()->user()->name ?? 'Shiprocket Admin',
        ]);

        return [
            'success' => true,
            'shipment' => $shipment,
            'message' => 'Return order created in Shiprocket (ID: ' . $shipment->shiprocket_order_id . ').',
        ];
    }

    /**
     * One-Click Full Flow: Create Order -> Serviceability/Assign AWB -> Request Pickup -> Label
     */
    public function quickShip(Order $order, array $options = []): array
    {
        $createRes = $this->createOrder($order, $options);
        if (!$createRes['success']) {
            return $createRes;
        }

        /** @var Shipment $shipment */
        $shipment = $createRes['shipment'];
        $courierId = !empty($options['courier_id']) ? (int) $options['courier_id'] : null;
        $courierName = $options['courier_name'] ?? null;

        $awbRes = $this->assignAwb($shipment, $courierId, $courierName);
        if (!$awbRes['success']) {
            return [
                'success' => true,
                'partial' => true,
                'shipment' => $shipment,
                'message' => 'Order created in Shiprocket, but AWB auto-assignment returned: ' . ($awbRes['message'] ?? 'Check courier manually.'),
            ];
        }

        $shipment = $awbRes['shipment'];
        $this->requestPickup($shipment);
        $this->generateLabel($shipment->fresh());

        return [
            'success' => true,
            'shipment' => $shipment->fresh(),
            'message' => "1-Click Dispatch Complete! AWB {$shipment->awb_code} assigned via {$shipment->courier_name} & pickup scheduled.",
        ];
    }

    /**
     * Sync parent Order status and delivery summary fields whenever a Shipment changes.
     */
    public function syncOrderFromShipment(Shipment $shipment, ?string $historyComment = null, ?string $overrideOrderStatus = null): void
    {
        $order = $shipment->order;
        if (!$order) {
            return;
        }

        if ($shipment->type === 'forward') {
            $order->shiprocket_order_id = $shipment->shiprocket_order_id ?: $order->shiprocket_order_id;
            $order->shiprocket_shipment_id = $shipment->shiprocket_shipment_id ?: $order->shiprocket_shipment_id;
            $order->courier_name = $shipment->courier_name ?: $order->courier_name;
            $order->awb_code = $shipment->awb_code ?: $order->awb_code;
            $order->tracking_reference = $shipment->awb_code ?: $order->tracking_reference;
            $order->estimated_delivery = $shipment->etd ?: $order->estimated_delivery;
            $order->delivery_status = $shipment->shipment_status;

            $mappedOrderStatus = $overrideOrderStatus ?: $this->mapShipmentStatusToOrderStatus((string) $shipment->shipment_status);
            if ($mappedOrderStatus && $order->order_status !== $mappedOrderStatus) {
                $order->order_status = $mappedOrderStatus;
            }
            $order->save();
        }

        if ($historyComment) {
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => $order->order_status,
                'comment' => $historyComment,
                'created_by' => auth()->check() ? (auth()->user()->name ?? 'Shiprocket Admin') : 'Shiprocket Sync',
            ]);
        }
    }

    public function mapShipmentStatusToOrderStatus(string $srStatus): ?string
    {
        $s = strtoupper(trim($srStatus));
        if (str_contains($s, 'DELIVERED') && !str_contains($s, 'UNDELIVERED') && !str_contains($s, 'RTO')) {
            return 'delivered';
        }
        if (str_contains($s, 'PICKED UP') || str_contains($s, 'SHIPPED') || str_contains($s, 'TRANSIT') || str_contains($s, 'OUT FOR DELIVERY')) {
            return 'shipped';
        }
        if (str_contains($s, 'CANCEL')) {
            return 'cancelled';
        }
        if (str_contains($s, 'AWB') || str_contains($s, 'PICKUP SCHEDULED') || str_contains($s, 'MANIFEST')) {
            return 'packed';
        }
        return null;
    }

    public function sanitizePhone(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if (strlen($digits) > 10) {
            $digits = substr($digits, -10);
        }
        return strlen($digits) === 10 ? $digits : '9194269505';
    }
}
