<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\Shipment;
use App\Models\UserAddress;
use App\Models\OrderQuery;
use App\Models\OrderQueryMessage;
use App\Services\ShiprocketService;
use App\Services\OrderNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index(\App\Services\CashfreeService $cashfree)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('info', 'Your shopping bag is empty.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $couponCode = session()->get('applied_coupon');
        $coupon = $couponCode ? Coupon::where('code', $couponCode)->where('is_active', true)->first() : null;
        $discount = 0;
        if ($coupon && $coupon->isValidFor($subtotal)) {
            $discount = $coupon->calculateDiscount($subtotal);
        }

        $flatRate = (float) StoreSetting::get('shipping_flat_rate', 150);
        $freeThreshold = (float) StoreSetting::get('free_shipping_threshold', 2000);
        $shipping = ($subtotal >= $freeThreshold) ? 0 : $flatRate;
        $total = max(0, $subtotal - $discount + $shipping);

        $savedAddresses = auth()->check() ? auth()->user()->addresses : collect();

        $cfConfigured = $cashfree->isConfigured();

        // Payment options - COD, Bank Transfer / QR Barcode, and Cashfree Online Gateway
        $payments = [
            'cashfree' => [
                'name' => 'Cashfree Online Payment (Cards / UPI / NetBanking)',
                'enabled' => $cfConfigured,
                'desc' => $cfConfigured
                    ? 'Instant secure payment via Visa, Mastercard, RuPay, UPI, NetBanking & Wallets (' . strtoupper($cashfree->getEnvironment()) . ').'
                    : 'Configure Cashfree App ID & Secret Key in Admin Settings to enable online payments.',
            ],
            'cod' => ['name' => 'Cash on Delivery (Verified Orders)', 'enabled' => true, 'desc' => 'Pay cash upon delivery of your insured package.'],
            'bank_transfer' => ['name' => 'Direct Bank Transfer / UPI QR & Barcode', 'enabled' => true, 'desc' => 'Transfer via NEFT / IMPS or scan our official QR / Barcode below.'],
        ];

        $bankDetails = $this->getBankAndPaymentDetails();

        return view('checkout.index', compact('cart', 'subtotal', 'coupon', 'discount', 'shipping', 'total', 'payments', 'savedAddresses', 'bankDetails'));
    }

    protected function getBankAndPaymentDetails(): array
    {
        return [
            'account_name' => StoreSetting::get('bank_account_name', 'DIVINGEMS HAUTE JEWELS'),
            'bank_name' => StoreSetting::get('bank_name', 'HDFC Bank'),
            'account_number' => StoreSetting::get('bank_account_number', '50200012345678'),
            'ifsc' => StoreSetting::get('bank_ifsc', 'HDFC0001234'),
            'instructions' => StoreSetting::get('bank_wire_instructions', 'Indira Nagar Branch, Lucknow. Please share payment screenshot with your Order Number.'),
            'upi_id' => StoreSetting::get('upi_id', 'divingems@hdfcbank'),
            'qr_image' => StoreSetting::get('payment_qr_image', ''),
            'accepted_cards' => StoreSetting::get('accepted_cards', 'Visa, Mastercard, RuPay, Maestro, Amex, UPI'),
        ];
    }

    public function process(Request $request, ShiprocketService $shiprocket, \App\Services\CashfreeService $cashfree, OrderNotificationService $notifier)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:100',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:50',
            'state' => 'required|string|max:50',
            'postal_code' => 'required|string|max:10',
            'payment_method' => 'required|in:cod,bank_transfer,cashfree,razorpay',
            'notes' => 'nullable|string|max:500',
        ]);

        $order = DB::transaction(function () use ($request, $cart) {
            // Re-calculate and validate on server
            $subtotal = 0;
            $itemsToCreate = [];

            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                // Never treat missing prices as zero
                if (!$product->is_per_ratti && ($product->price_type === 'on_request' || empty($product->price))) {
                    throw new \Exception("Product {$product->name} is price on request and cannot be ordered online.");
                }

                $specsSnapshot = $product->specifications->pluck('spec_value', 'spec_key')->toArray();
                $variantLabel = $item['size'] ?? 'Standard';

                if ($product->is_per_ratti) {
                    $cfg = $product->ratti_config;
                    $rattiWeight = !empty($item['ratti_weight'])
                        ? (float) $item['ratti_weight']
                        : (float) $cfg['base_weight'];
                    $rattiWeight = max((float) $cfg['min_weight'], min((float) $cfg['max_weight'], round($rattiWeight, 2)));
                    $price = $product->calculateRattiPrice($rattiWeight);
                    $cleanWeight = rtrim(rtrim(number_format($rattiWeight, 2, '.', ''), '0'), '.');
                    $variantLabel = $cleanWeight . ' Ratti';
                    $specsSnapshot['Selected Weight'] = $cleanWeight . ' Ratti';
                    $specsSnapshot['Price Per Ratti'] = '₹' . number_format((float) $cfg['price_per_ratti'], 2);
                    $specsSnapshot['Base Weight'] = $cfg['base_weight'] . ' Ratti';
                    $specsSnapshot['Base Price'] = '₹' . number_format((float) $cfg['base_price'], 2);
                } else {
                    $price = (float) ($product->sale_price ?: $product->price);
                }
                $lineTotal = $price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'variant_name' => $variantLabel,
                    'price' => $price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $lineTotal,
                    'specifications_snapshot' => $specsSnapshot,
                ];
            }

            // Coupon
            $discount = 0;
            $couponCode = session()->get('applied_coupon');
            $coupon = $couponCode ? Coupon::where('code', $couponCode)->where('is_active', true)->first() : null;
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $coupon->increment('used_count');
            }

            $flatRate = (float) StoreSetting::get('shipping_flat_rate', 150);
            $freeThreshold = (float) StoreSetting::get('free_shipping_threshold', 2000);
            $shipping = ($subtotal >= $freeThreshold) ? 0 : $flatRate;
            $total = max(0, $subtotal - $discount + $shipping);

            // Generate unique luxury Order Reference #DG-XXXX
            $orderNumber = '#DG-' . (1000 + Order::count() + 1);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => 'India',
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'shipping_amount' => $shipping,
                'total' => $total,
                'currency' => 'INR',
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'order_status' => 'processing',
                'tracking_reference' => 'DIVI-' . rand(100000, 999999),
                'notes' => $request->notes,
            ]);

            foreach ($itemsToCreate as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'processing',
                'comment' => 'Order placed online via ' . strtoupper($request->payment_method),
                'created_by' => 'Customer',
            ]);

            if ($coupon) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'order_id' => $order->id,
                    'user_email' => $request->customer_email,
                    'discount_amount' => $discount,
                ]);
            }

            // Optionally save new address to authenticated user's saved addresses
            if (auth()->check() && ($request->boolean('save_address') || !auth()->user()->addresses()->exists())) {
                $user = auth()->user();
                $exists = $user->addresses()
                    ->where('postal_code', $request->postal_code)
                    ->where('address_line1', $request->shipping_address)
                    ->exists();
                if (!$exists) {
                    UserAddress::create([
                        'user_id' => $user->id,
                        'label' => $request->input('address_label', 'Home'),
                        'recipient_name' => $request->customer_name,
                        'phone' => $request->customer_phone,
                        'address_line1' => $request->shipping_address,
                        'city' => $request->city,
                        'state' => $request->state,
                        'postal_code' => $request->postal_code,
                        'country' => 'India',
                        'is_default' => !$user->addresses()->exists(),
                    ]);
                }
            }

            // Clear session cart
            session()->forget(['cart', 'applied_coupon']);

            return $order;
        });

        if ($request->payment_method === 'cashfree') {
            if (!$cashfree->isConfigured()) {
                return back()->withInput()->with('error', 'Cashfree Payment Gateway is not configured yet.');
            }

            $cfRes = $cashfree->createOrder(
                $order,
                route('payment.cashfree.return'),
                route('webhooks.cashfree')
            );

            if (!$cfRes['success']) {
                return back()->withInput()->with('error', $cfRes['message'] ?? 'Unable to start Cashfree payment.');
            }

            $cleanNo = ltrim($order->order_number, '#');
            session()->put("cashfree_session_{$cleanNo}", [
                'payment_session_id' => $cfRes['payment_session_id'],
                'cf_order_id' => $cfRes['cf_order_id'],
                'environment' => $cfRes['environment'],
            ]);

            return redirect()->route('payment.cashfree.pay', ['orderNumber' => $cleanNo]);
        }

        // Dispatch Order Notifications (Customer WhatsApp + Admin WhatsApp + Customer Email + Admin Email + In-App Alert)
        try {
            $notifier->dispatchNewOrderNotifications($order);
        } catch (\Throwable $e) {
            Log::warning('Order notifications failed on checkout: ' . $e->getMessage());
        }

        // Auto-push to Shiprocket if configured in Delivery Settings (non-blocking)
        if ($shiprocket->isEnabled() && (bool) StoreSetting::get('shiprocket_auto_push', 0)) {
            try {
                if ((bool) StoreSetting::get('shiprocket_auto_assign_awb', 0)) {
                    $shiprocket->quickShip($order);
                } else {
                    $shiprocket->createOrder($order);
                }
            } catch (\Throwable $e) {
                Log::warning('Shiprocket auto-push skipped on checkout: ' . $e->getMessage());
            }
        }

        return redirect()->route('order.confirmation', ['orderNumber' => ltrim($order->order_number, '#')]);
    }

    public function cashfreePay(string $orderNumber, \App\Services\CashfreeService $cashfree)
    {
        $order = Order::where('order_number', '#' . $orderNumber)->firstOrFail();
        $sessionData = session()->get("cashfree_session_{$orderNumber}");

        if (empty($sessionData['payment_session_id'])) {
            $cfRes = $cashfree->createOrder(
                $order,
                route('payment.cashfree.return'),
                route('webhooks.cashfree')
            );
            if (!$cfRes['success']) {
                return redirect()->route('order.confirmation', ['orderNumber' => $orderNumber])
                    ->with('error', $cfRes['message'] ?? 'Unable to initialize Cashfree payment.');
            }
            $sessionData = [
                'payment_session_id' => $cfRes['payment_session_id'],
                'cf_order_id' => $cfRes['cf_order_id'],
                'environment' => $cfRes['environment'],
            ];
            session()->put("cashfree_session_{$orderNumber}", $sessionData);
        }

        return view('checkout.cashfree', [
            'order' => $order,
            'paymentSessionId' => $sessionData['payment_session_id'],
            'environment' => $sessionData['environment'] ?? $cashfree->getEnvironment(),
        ]);
    }

    public function cashfreeReturn(Request $request, \App\Services\CashfreeService $cashfree, ShiprocketService $shiprocket, OrderNotificationService $notifier)
    {
        $orderNumber = ltrim((string) $request->query('order_number', ''), '#');
        $cfOrderId = (string) $request->query('cf_order_id', '');

        $order = Order::where('order_number', '#' . $orderNumber)->firstOrFail();

        if ($cfOrderId === '') {
            $sessionData = session()->get("cashfree_session_{$orderNumber}");
            $cfOrderId = (string) ($sessionData['cf_order_id'] ?? '');
        }

        if ($cfOrderId !== '') {
            $statusRes = $cashfree->getOrder($cfOrderId);
            if (!empty($statusRes['success']) && strtoupper((string) ($statusRes['order_status'] ?? '')) === 'PAID') {
                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status' => 'processing',
                    ]);
                    OrderStatusHistory::create([
                        'order_id' => $order->id,
                        'status' => 'processing',
                        'comment' => 'Cashfree payment verified (Order Ref: ' . $cfOrderId . ')',
                        'created_by' => 'Cashfree PG',
                    ]);

                    try {
                        $notifier->dispatchNewOrderNotifications($order);
                    } catch (\Throwable $e) {
                        Log::warning('Order notifications failed after Cashfree return: ' . $e->getMessage());
                    }

                    if ($shiprocket->isEnabled() && (bool) StoreSetting::get('shiprocket_auto_push', 0)) {
                        try {
                            if ((bool) StoreSetting::get('shiprocket_auto_assign_awb', 0)) {
                                $shiprocket->quickShip($order);
                            } else {
                                $shiprocket->createOrder($order);
                            }
                        } catch (\Throwable $e) {
                            Log::warning('Shiprocket auto-push skipped after Cashfree return: ' . $e->getMessage());
                        }
                    }
                }

                session()->forget("cashfree_session_{$orderNumber}");
                return redirect()->route('order.confirmation', ['orderNumber' => $orderNumber])
                    ->with('success', 'Payment successful via Cashfree! Your order is confirmed.');
            }
        }

        return redirect()->route('payment.cashfree.pay', ['orderNumber' => $orderNumber])
            ->with('error', 'Payment was not completed or is pending verification. You can retry below.');
    }

    public function cashfreeWebhook(Request $request, \App\Services\CashfreeService $cashfree, OrderNotificationService $notifier)
    {
        $rawBody = $request->getContent();
        $timestamp = (string) $request->header('x-webhook-timestamp', '');
        $signature = (string) $request->header('x-webhook-signature', '');

        if ($signature !== '' && !$cashfree->verifyWebhookSignature($rawBody, $timestamp, $signature)) {
            return response()->json(['status' => 'invalid_signature'], 401);
        }

        $payload = $request->all();
        $type = (string) ($payload['type'] ?? '');
        $cfOrderId = (string) ($payload['data']['order']['order_id'] ?? '');
        $paymentStatus = strtoupper((string) ($payload['data']['payment']['payment_status'] ?? ''));

        if (($type === 'PAYMENT_SUCCESS_WEBHOOK' || $paymentStatus === 'SUCCESS') && preg_match('/^DG_(\d+)_/', $cfOrderId, $m)) {
            $order = Order::find((int) $m[1]);
            if ($order && $order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => 'processing',
                ]);
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'processing',
                    'comment' => 'Cashfree webhook confirmed payment (' . $cfOrderId . ')',
                    'created_by' => 'Cashfree Webhook',
                ]);

                try {
                    $notifier->dispatchNewOrderNotifications($order);
                } catch (\Throwable $e) {
                    Log::warning('Order notifications failed on Cashfree webhook: ' . $e->getMessage());
                }
            }
        }

        return response()->json(['success' => true], 200);
    }

    public function confirmation(string $orderNumber, OrderNotificationService $notifier)
    {
        $order = Order::where('order_number', '#' . $orderNumber)->with(['items', 'latestShipment'])->firstOrFail();
        $bankDetails = $this->getBankAndPaymentDetails();
        $notifyLog = $notifier->getOrderLog($order->id);
        $customerWhatsAppUrl = $notifier->buildWhatsAppUrl($order->customer_phone, $notifier->buildCustomerMessage($order));
        $adminWhatsAppUrl = $notifier->buildWhatsAppUrl($notifier->getAdminPhone(), $notifier->buildAdminMessage($order));
        return view('checkout.confirmation', compact('order', 'bankDetails', 'notifyLog', 'customerWhatsAppUrl', 'adminWhatsAppUrl'));
    }

    /**
     * Order & Live Shiprocket Shipment Tracking
     */
    public function track(Request $request, ShiprocketService $shiprocket)
    {
        $order = null;
        $shipment = null;
        $searched = false;
        $recentUserOrders = collect();

        if (auth()->check()) {
            $user = auth()->user();
            $digits = preg_replace('/[^0-9]/', '', (string) $user->phone);
            $last10 = strlen($digits) >= 10 ? substr($digits, -10) : null;

            $recentUserOrders = Order::with('forwardShipment')
                ->where(function ($q) use ($user, $last10) {
                    $q->where('user_id', $user->id);
                    if ($user->email) {
                        $q->orWhere('customer_email', $user->email);
                    }
                    if ($last10) {
                        $q->orWhere('customer_phone', 'like', "%{$last10}");
                    }
                })
                ->orderBy('id', 'desc')
                ->take(6)
                ->get();
        }

        if ($request->filled('order_number')) {
            $searched = true;
            $input = trim($request->order_number);
            $numWithHash = str_starts_with($input, '#') ? $input : ('#' . $input);

            $query = Order::where(function ($q) use ($input, $numWithHash) {
                $q->where('order_number', $numWithHash)
                  ->orWhere('order_number', $input)
                  ->orWhere('awb_code', $input)
                  ->orWhere('tracking_reference', $input);
            });

            if ($request->filled('email_or_phone')) {
                $verify = trim($request->email_or_phone);
                $query->where(function ($q) use ($verify) {
                    $q->where('customer_email', $verify)
                      ->orWhere('customer_phone', 'like', "%{$verify}%");
                });
            }

            $order = $query->with(['items', 'statusHistories', 'forwardShipment', 'queries.messages'])->first();

            if ($order) {
                $shipment = $order->forwardShipment;
                if ($shipment && $request->boolean('refresh') && !$shiprocket->isSimulationMode()) {
                    $shiprocket->syncTracking($shipment);
                    $order->refresh();
                    $shipment = $shipment->fresh();
                }
            }
        }

        return view('checkout.track', compact('order', 'shipment', 'searched', 'recentUserOrders'));
    }

    /**
     * Raise an Order Query directly from the Order Tracking Page
     */
    public function submitTrackQuery(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'category' => 'required|string|max:50',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        $order = Order::findOrFail($data['order_id']);
        $ticketNo = '#OQ-' . (1000 + OrderQuery::count() + 1);

        $queryTicket = OrderQuery::create([
            'ticket_number' => $ticketNo,
            'order_id' => $order->id,
            'user_id' => auth()->id() ?? $order->user_id,
            'customer_name' => auth()->user()->name ?? $order->customer_name,
            'customer_email' => auth()->user()->email ?? $order->customer_email,
            'customer_phone' => auth()->user()->phone ?? $order->customer_phone,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        OrderQueryMessage::create([
            'order_query_id' => $queryTicket->id,
            'sender_type' => 'customer',
            'sender_name' => $queryTicket->customer_name,
            'message' => $data['message'],
        ]);

        return back()->with('success', "Your order query {$ticketNo} has been submitted. Track updates right below!");
    }
}
