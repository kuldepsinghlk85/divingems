<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderQuery;
use App\Models\Shipment;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class UserAuthAndOrderTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function createGuestOrder(string $email = 'patron@example.com', string $phone = '9876543210'): Order
    {
        $order = Order::create([
            'order_number' => '#DG-7701',
            'customer_name' => 'Rohan Verma',
            'customer_email' => $email,
            'customer_phone' => $phone,
            'shipping_address' => '45 Heritage Lane',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'postal_code' => '302001',
            'country' => 'India',
            'subtotal' => 3200.00,
            'total' => 3200.00,
            'currency' => 'INR',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'shipped',
            'courier_name' => 'Delhivery Air Express',
            'awb_code' => 'DLV77018899',
            'tracking_reference' => 'DLV77018899',
            'delivery_status' => 'IN TRANSIT',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_name' => 'Blue Sapphire Ring',
            'variant_name' => 'Standard',
            'price' => 3200.00,
            'quantity' => 1,
            'subtotal' => 3200.00,
        ]);

        Shipment::create([
            'order_id' => $order->id,
            'type' => 'forward',
            'provider' => 'shiprocket',
            'shiprocket_order_id' => '9001122',
            'shiprocket_shipment_id' => '9001123',
            'awb_code' => 'DLV77018899',
            'courier_name' => 'Delhivery Air Express',
            'shipment_status' => 'IN TRANSIT',
            'tracking_scans' => [
                ['date' => '2026-12-03 09:00:00', 'activity' => 'Arrived at Jaipur Hub', 'location' => 'Jaipur'],
            ],
        ]);

        return $order;
    }

    public function test_mobile_only_first_time_registration_and_multiple_saved_addresses(): void
    {
        $order = $this->createGuestOrder('guest@example.com', '9820112345');

        // First-time registration with ONLY Mobile Number + Password (no name/email required)
        $res = $this->post(route('register.post'), [
            'phone' => '9820112345',
            'password' => 'Secret123',
            'password_confirmation' => 'Secret123',
        ]);

        $res->assertRedirect(route('account.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('phone', '9820112345')->firstOrFail();
        $this->assertNull($user->email);
        $this->assertEquals('DIVINGEMS Patron', $user->name);

        // Guest order with matching phone is automatically linked!
        $order->refresh();
        $this->assertEquals($user->id, $order->user_id);

        // Complete full profile inside account
        $this->post(route('account.profile.update'), [
            'name' => 'Aarav Sharma',
            'phone' => '9820112345',
            'email' => 'aarav@example.com',
            'alt_phone' => '9811122233',
            'zodiac_sign' => 'Scorpio',
            'gender' => 'Male',
            'birth_place' => 'Jaipur',
        ])->assertSessionHas('success');

        $this->assertEquals('Aarav Sharma', $user->fresh()->name);
        $this->assertEquals('Scorpio', $user->fresh()->zodiac_sign);

        // Save multiple addresses inside account
        $this->post(route('account.addresses.store'), [
            'label' => 'Home',
            'recipient_name' => 'Aarav Sharma',
            'phone' => '9820112345',
            'address_line1' => '108 Johari Bazar',
            'city' => 'Jaipur',
            'state' => 'Rajasthan',
            'postal_code' => '302001',
            'is_default' => 1,
        ])->assertSessionHas('success');

        $this->post(route('account.addresses.store'), [
            'label' => 'Office',
            'recipient_name' => 'Aarav Sharma',
            'phone' => '9811122233',
            'address_line1' => 'Tower B, Cyber Hub',
            'city' => 'Gurugram',
            'state' => 'Haryana',
            'postal_code' => '122002',
            'is_default' => 0,
        ])->assertSessionHas('success');

        $this->assertEquals(2, $user->addresses()->count());

        // Logout & Login using Mobile Number
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->post(route('login.post'), [
            'login' => '9820112345',
            'password' => 'Secret123',
        ])->assertRedirect(route('account.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_forgot_password_works_for_mobile_only_and_email_accounts(): void
    {
        $user = User::create([
            'name' => 'Mobile Only Patron',
            'phone' => '9988776655',
            'email' => null,
            'password' => Hash::make('OldPass123'),
            'role' => 'customer',
        ]);

        $this->post(route('password.email'), [
            'identifier' => '9988776655',
        ])->assertSessionHas('status')->assertSessionHas('dev_reset_url');

        $resetUrl = session('dev_reset_url');
        $parsedUrl = parse_url($resetUrl);
        parse_str($parsedUrl['query'] ?? '', $qs);
        $token = basename($parsedUrl['path']);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $qs['email'],
            'password' => 'NewMobilePass99',
            'password_confirmation' => 'NewMobilePass99',
        ])->assertRedirect(route('login'))->assertSessionHas('success');

        $this->assertTrue(Hash::check('NewMobilePass99', $user->fresh()->password));
    }

    public function test_customer_order_queries_and_admin_client_tracking_workflow(): void
    {
        $admin = User::create([
            'name' => 'Store Admin',
            'email' => 'admin@divingems.test',
            'password' => Hash::make('AdminPass123'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $customer = User::create([
            'name' => 'Meera Nair',
            'phone' => '9123456789',
            'email' => 'meera@example.com',
            'password' => Hash::make('MeeraPass123'),
            'role' => 'customer',
        ]);

        $order = $this->createGuestOrder('meera@example.com', '9123456789');
        $order->update(['user_id' => $customer->id]);

        // Customer submits an order query on Order Detail page
        $this->actingAs($customer)
            ->post(route('account.orders.query', $order->id), [
                'category' => 'tracking_issue',
                'subject' => 'Please confirm delivery timing',
                'message' => 'My package shows in transit in Jaipur. When will it arrive?',
            ])
            ->assertSessionHas('success');

        $ticket = OrderQuery::where('order_id', $order->id)->firstOrFail();
        $this->assertEquals('open', $ticket->status);

        // Customer sees query in My Queries
        $this->actingAs($customer)
            ->get(route('account.queries'))
            ->assertStatus(200)
            ->assertSee($ticket->ticket_number)
            ->assertSee('Please confirm delivery timing');

        // Admin views Clients directory, registers a new client, views Client 360 profile
        $this->actingAs($admin)
            ->get(route('admin.clients.index'))
            ->assertStatus(200)
            ->assertSee('Meera Nair')
            ->assertSee('9123456789');

        $this->actingAs($admin)
            ->post(route('admin.clients.store'), [
                'phone' => '9000011111',
                'name' => 'Karan Mehta',
                'address_line1' => '22 Palace Road',
                'city' => 'Udaipur',
                'state' => 'Rajasthan',
                'postal_code' => '313001',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['phone' => '9000011111', 'name' => 'Karan Mehta']);

        $this->actingAs($admin)
            ->get(route('admin.clients.show', $customer->id))
            ->assertStatus(200)
            ->assertSee('#DG-7701')
            ->assertSee('IN TRANSIT')
            ->assertSee($ticket->ticket_number);

        // Admin views Order Queries desk, replies, and marks Resolved
        $this->actingAs($admin)
            ->get(route('admin.order_queries.index'))
            ->assertStatus(200)
            ->assertSee($ticket->ticket_number);

        $this->actingAs($admin)
            ->post(route('admin.order_queries.reply', $ticket->id), [
                'status' => 'resolved',
                'reply_message' => 'Your parcel is out for dispatch and will be delivered tomorrow by 5 PM.',
            ])
            ->assertSessionHas('success');

        $this->assertEquals('resolved', $ticket->fresh()->status);

        // Customer sees Admin's reply on both Account Order Detail and Public Track page
        $this->actingAs($customer)
            ->get(route('account.orders.show', $order->id))
            ->assertStatus(200)
            ->assertSee('Your parcel is out for dispatch and will be delivered tomorrow by 5 PM.');

        $this->get(route('order.track', ['order_number' => '#DG-7701']))
            ->assertStatus(200)
            ->assertSee('Your parcel is out for dispatch and will be delivered tomorrow by 5 PM.');
    }
}
