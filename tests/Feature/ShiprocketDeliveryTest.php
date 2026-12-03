<?php

namespace Tests\Feature;

use App\Models\DeliveryWebhookLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShiprocketDeliveryTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdminUser(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin@divingems.test',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }

    protected function createSampleOrder(): Order
    {
        $order = Order::create([
            'order_number' => '#DG-9001',
            'customer_name' => 'Aarav Sharma',
            'customer_email' => 'aarav@example.com',
            'customer_phone' => '9876543210',
            'shipping_address' => '123 Johari Bazar',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'postal_code' => '302001',
            'country' => 'India',
            'subtotal' => 2500.00,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total' => 2500.00,
            'currency' => 'INR',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Natural Amethyst Bracelet',
            'variant_name' => '18 cm',
            'price' => 2500.00,
            'quantity' => 1,
            'subtotal' => 2500.00,
        ]);

        return $order;
    }

    public function test_public_pincode_check_works_in_simulation_mode(): void
    {
        StoreSetting::set('shiprocket_enabled', 1, 'delivery');
        StoreSetting::set('shiprocket_mode', 'simulation', 'delivery');

        $response = $this->postJson(route('delivery.check_pincode'), [
            'pincode' => '110001',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'serviceable' => true,
            ])
            ->assertJsonStructure([
                'courier_name',
                'estimated_days',
                'etd',
                'freight_charge',
            ]);
    }

    public function test_admin_can_view_delivery_pages_and_complete_full_shipment_lifecycle(): void
    {
        $admin = $this->createAdminUser();
        $order = $this->createSampleOrder();
        StoreSetting::set('shiprocket_mode', 'simulation', 'delivery');

        $this->actingAs($admin)
            ->get(route('admin.delivery.index'))
            ->assertStatus(200)
            ->assertSee('Delivery & Shiprocket Control Center', false)
            ->assertSee('#DG-9001');

        $this->actingAs($admin)
            ->get(route('admin.delivery.settings'))
            ->assertStatus(200)
            ->assertSee('Shiprocket API Authentication');

        $this->actingAs($admin)
            ->get(route('admin.delivery.ndr'))
            ->assertStatus(200);

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order->id))
            ->assertStatus(200)
            ->assertSee('Shiprocket Delivery & Courier Fulfillment', false);

        // 1. Push order & Quick Ship
        $this->actingAs($admin)
            ->post(route('admin.delivery.push', $order->id), [
                'quick_ship' => 1,
                'weight' => 0.5,
            ])
            ->assertRedirect();

        $shipment = Shipment::where('order_id', $order->id)->first();
        $this->assertNotNull($shipment);
        $this->assertNotEmpty($shipment->shiprocket_order_id);
        $this->assertNotEmpty($shipment->awb_code);
        $this->assertNotEmpty($shipment->label_url);

        $order->refresh();
        $this->assertEquals($shipment->awb_code, $order->awb_code);

        // 2. Generate Manifest & Invoice
        $this->actingAs($admin)->post(route('admin.delivery.manifest', $shipment->id))->assertRedirect();
        $this->actingAs($admin)->post(route('admin.delivery.invoice', $shipment->id))->assertRedirect();
        $shipment->refresh();
        $this->assertNotEmpty($shipment->manifest_url);
        $this->assertNotEmpty($shipment->invoice_url);

        // 3. Sync Tracking -> advance status
        $this->actingAs($admin)->post(route('admin.delivery.track', $shipment->id))->assertRedirect();
        $shipment->refresh();
        $this->assertNotEmpty($shipment->tracking_scans);

        // 4. Customer Track Page via AWB & Order Number
        $this->get(route('order.track', ['order_number' => $shipment->awb_code]))
            ->assertStatus(200)
            ->assertSee('#DG-9001')
            ->assertSee($shipment->awb_code);

        // 5. Cancel shipment
        $this->actingAs($admin)->post(route('admin.delivery.cancel', $shipment->id))->assertRedirect();
        $shipment->refresh();
        $this->assertEquals('CANCELLED', $shipment->shipment_status);
    }

    public function test_live_shiprocket_api_calls_match_official_endpoints(): void
    {
        $admin = $this->createAdminUser();
        $order = $this->createSampleOrder();

        StoreSetting::set('shiprocket_mode', 'live', 'delivery');
        StoreSetting::set('shiprocket_email', 'api@divingems.com', 'delivery');
        StoreSetting::set('shiprocket_password', encrypt('secret123'), 'delivery');
        StoreSetting::set('shiprocket_pickup_location', 'Primary', 'delivery');
        StoreSetting::set('shiprocket_pickup_pincode', '302001', 'delivery');

        Http::fake([
            'https://apiv2.shiprocket.in/v1/external/auth/login' => Http::response(['token' => 'fake_jwt_token_123'], 200),
            'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc' => Http::response([
                'order_id' => 99887766,
                'shipment_id' => 55443322,
                'status' => 'NEW',
                'status_code' => 1,
            ], 200),
            'https://apiv2.shiprocket.in/v1/external/courier/assign/awb' => Http::response([
                'awb_assign_status' => 1,
                'response' => [
                    'data' => [
                        'courier_company_id' => 43,
                        'awb_code' => 'DLV99887766',
                        'courier_name' => 'Delhivery Surface',
                    ],
                ],
            ], 200),
            'https://apiv2.shiprocket.in/v1/external/courier/generate/pickup' => Http::response([
                'pickup_status' => 1,
                'response' => [
                    'pickup_scheduled_date' => '2026-12-04 11:00:00',
                    'pickup_token_number' => 'PKP-LIVE-101',
                    'status' => 3,
                ],
            ], 200),
            'https://apiv2.shiprocket.in/v1/external/courier/generate/label' => Http::response([
                'label_created' => 1,
                'label_url' => 'https://cdn.shiprocket.test/label.pdf',
            ], 200),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.delivery.push', $order->id), [
                'quick_ship' => 1,
            ])
            ->assertRedirect();

        $shipment = Shipment::where('order_id', $order->id)->firstOrFail();
        $this->assertEquals('99887766', $shipment->shiprocket_order_id);
        $this->assertEquals('55443322', $shipment->shiprocket_shipment_id);
        $this->assertEquals('DLV99887766', $shipment->awb_code);
        $this->assertEquals('Delhivery Surface', $shipment->courier_name);
        $this->assertEquals('https://cdn.shiprocket.test/label.pdf', $shipment->label_url);
    }

    public function test_logistics_webhook_validates_token_and_updates_shipment_status(): void
    {
        $order = $this->createSampleOrder();
        $shipment = Shipment::create([
            'order_id' => $order->id,
            'type' => 'forward',
            'provider' => 'shiprocket',
            'shiprocket_order_id' => '348456385',
            'shiprocket_shipment_id' => '348000111',
            'awb_code' => '19041424751540',
            'shipment_status' => 'PICKUP SCHEDULED',
        ]);

        StoreSetting::set('shiprocket_webhook_token', 'my_secret_webhook_token', 'delivery');

        // Reject invalid token
        $this->postJson(route('webhooks.logistics.status'), [
            'awb' => '19041424751540',
            'current_status' => 'IN TRANSIT',
        ], ['x-api-key' => 'wrong_token'])->assertStatus(401);

        // Accept valid token
        $this->postJson(route('webhooks.logistics.status'), [
            'awb' => '19041424751540',
            'courier_name' => 'Delhivery Surface',
            'current_status' => 'DELIVERED',
            'current_status_id' => 7,
            'sr_order_id' => 348456385,
            'etd' => '2026-12-05',
            'scans' => [
                ['date' => '2026-12-04 10:00:00', 'activity' => 'Picked Up', 'location' => 'Jaipur'],
                ['date' => '2026-12-05 14:00:00', 'activity' => 'Delivered', 'location' => 'Delhi'],
            ],
        ], ['x-api-key' => 'my_secret_webhook_token'])->assertStatus(200);

        $shipment->refresh();
        $order->refresh();

        $this->assertEquals('DELIVERED', $shipment->shipment_status);
        $this->assertEquals('delivered', $order->order_status);
        $this->assertNotNull($shipment->delivered_at);
        $this->assertTrue(DeliveryWebhookLog::where('awb_code', '19041424751540')->where('processed', true)->exists());
    }
}
