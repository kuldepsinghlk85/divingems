<?php

namespace App\Services;

use App\Mail\OrderConfirmationMail;
use App\Models\Notification;
use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    public const DEFAULT_CUSTOMER_TEMPLATE = "नमस्ते {{name}} 🌿\n\nDIVINGEMS.com से आपका ऑर्डर {{orderId}} सफलतापूर्वक कन्फर्म हो गया है!\n👉 स्थिति: {{status}}\n\nकुल राशि: ₹{{total}}\nभुगतान: {{payment}}\nसामग्री: {{items}}\nडिलीवरी पता: {{address}}\n\nऑर्डर ट्रैक करें: {{trackUrl}}\n\nशुभकामनाएँ,\nDIVINGEMS टीम\n+91 9194269505";

    public const DEFAULT_ADMIN_TEMPLATE = "🔔 नया ऑर्डर आया है! ({{orderId}})\n\nग्राहक: {{name}}\nमोबाइल: {{phone}}\nईमेल: {{email}}\nकुल राशि: ₹{{total}}\nभुगतान: {{payment}}\nसामग्री: {{items}}\nपता: {{address}}\n\nAdmin Panel में देखें: {{adminUrl}}";

    public function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        if (strlen($digits) === 10) {
            return '91' . $digits;
        }
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return '91' . substr($digits, 1);
        }
        return $digits;
    }

    public function getAdminPhone(): string
    {
        return (string) StoreSetting::get('admin_whatsapp_mobile', '+919194269505');
    }

    public function getAdminEmail(): string
    {
        $email = trim((string) StoreSetting::get('admin_notification_email', ''));
        if ($email !== '') {
            return $email;
        }
        $contact = trim((string) StoreSetting::get('contact_email', ''));
        return $contact !== '' ? $contact : 'divingems@gmail.com';
    }

    public function buildOrderSummaryVariables(Order $order): array
    {
        $order->loadMissing('items');
        $itemsList = $order->items->map(function ($item) {
            $variant = $item->variant_name ? " ({$item->variant_name})" : '';
            return "{$item->product_name}{$variant} × {$item->quantity}";
        })->implode(', ');

        $address = trim(implode(', ', array_filter([
            $order->shipping_address,
            $order->city,
            $order->state,
            $order->postal_code,
        ])));

        return [
            '{{name}}' => $order->customer_name,
            '{{phone}}' => $order->customer_phone,
            '{{email}}' => $order->customer_email,
            '{{orderId}}' => $order->order_number,
            '{{status}}' => ucfirst((string) $order->order_status) . ' / Confirmed',
            '{{total}}' => number_format((float) $order->total, 2),
            '{{payment}}' => strtoupper((string) $order->payment_method) . ' (' . ucfirst((string) $order->payment_status) . ')',
            '{{items}}' => $itemsList ?: 'Order Items',
            '{{address}}' => $address ?: '—',
            '{{trackUrl}}' => route('order.track', ['order_number' => $order->order_number]),
            '{{adminUrl}}' => route('admin.orders.show', $order->id),
            '{{eta}}' => '5-7 Days',
        ];
    }

    public function buildCustomerMessage(Order $order): string
    {
        $tpl = (string) StoreSetting::get('tpl_order_confirmation', self::DEFAULT_CUSTOMER_TEMPLATE);
        if (trim($tpl) === '') {
            $tpl = self::DEFAULT_CUSTOMER_TEMPLATE;
        }
        return strtr($tpl, $this->buildOrderSummaryVariables($order));
    }

    public function buildAdminMessage(Order $order): string
    {
        $tpl = (string) StoreSetting::get('tpl_admin_new_order', self::DEFAULT_ADMIN_TEMPLATE);
        if (trim($tpl) === '') {
            $tpl = self::DEFAULT_ADMIN_TEMPLATE;
        }
        return strtr($tpl, $this->buildOrderSummaryVariables($order));
    }

    public function buildWhatsAppUrl(?string $phone, string $message): string
    {
        $normalized = $this->normalizePhone($phone);
        if ($normalized === '') {
            return '';
        }
        return 'https://wa.me/' . $normalized . '?text=' . rawurlencode($message);
    }

    public function getProvider(): string
    {
        return (string) StoreSetting::get('whatsapp_provider', 'manual');
    }

    public function sendWhatsAppMessage(?string $phone, string $message, string $context = 'general'): array
    {
        $normalized = $this->normalizePhone($phone);
        if ($normalized === '') {
            return [
                'status' => 'skipped',
                'provider' => $this->getProvider(),
                'message' => 'Missing or invalid mobile number.',
            ];
        }

        $provider = $this->getProvider();
        $waUrl = $this->buildWhatsAppUrl($normalized, $message);

        if ($provider === 'meta_cloud') {
            $phoneId = trim((string) StoreSetting::get('whatsapp_meta_phone_id', ''));
            $token = trim((string) StoreSetting::get('whatsapp_meta_token', ''));
            $version = trim((string) StoreSetting::get('whatsapp_meta_version', 'v21.0')) ?: 'v21.0';

            if ($phoneId === '' || $token === '') {
                return [
                    'status' => 'pending_config',
                    'provider' => 'meta_cloud',
                    'message' => 'Meta WhatsApp Phone Number ID or Access Token missing in Admin Settings.',
                    'url' => $waUrl,
                ];
            }

            try {
                $response = Http::withToken($token)
                    ->timeout(12)
                    ->post("https://graph.facebook.com/{$version}/{$phoneId}/messages", [
                        'messaging_product' => 'whatsapp',
                        'recipient_type' => 'individual',
                        'to' => $normalized,
                        'type' => 'text',
                        'text' => [
                            'preview_url' => true,
                            'body' => $message,
                        ],
                    ]);

                if ($response->successful()) {
                    return [
                        'status' => 'sent',
                        'provider' => 'meta_cloud',
                        'message' => 'Sent via Meta WhatsApp Cloud API.',
                        'url' => $waUrl,
                    ];
                }

                Log::warning("WhatsApp Meta API failed ({$context}): " . $response->body());
                return [
                    'status' => 'failed',
                    'provider' => 'meta_cloud',
                    'message' => 'Meta API HTTP ' . $response->status() . ': ' . mb_substr($response->body(), 0, 180),
                    'url' => $waUrl,
                ];
            } catch (\Throwable $e) {
                Log::warning("WhatsApp Meta API exception ({$context}): " . $e->getMessage());
                return [
                    'status' => 'failed',
                    'provider' => 'meta_cloud',
                    'message' => $e->getMessage(),
                    'url' => $waUrl,
                ];
            }
        }

        if ($provider === 'webhook') {
            $webhookUrl = trim((string) StoreSetting::get('whatsapp_webhook_url', ''));
            $webhookToken = trim((string) StoreSetting::get('whatsapp_webhook_token', ''));

            if ($webhookUrl === '') {
                return [
                    'status' => 'pending_config',
                    'provider' => 'webhook',
                    'message' => 'WhatsApp Gateway / Webhook URL missing in Admin Settings.',
                    'url' => $waUrl,
                ];
            }

            try {
                $req = Http::timeout(12)->asJson();
                if ($webhookToken !== '') {
                    $req = $req->withToken($webhookToken);
                }
                $response = $req->post($webhookUrl, [
                    'to' => $normalized,
                    'phone' => '+' . $normalized,
                    'message' => $message,
                    'context' => $context,
                    'source' => 'DIVINGEMS.com',
                ]);

                if ($response->successful()) {
                    return [
                        'status' => 'sent',
                        'provider' => 'webhook',
                        'message' => 'Sent via Custom WhatsApp Gateway Webhook.',
                        'url' => $waUrl,
                    ];
                }

                Log::warning("WhatsApp Webhook failed ({$context}): " . $response->body());
                return [
                    'status' => 'failed',
                    'provider' => 'webhook',
                    'message' => 'Webhook HTTP ' . $response->status(),
                    'url' => $waUrl,
                ];
            } catch (\Throwable $e) {
                Log::warning("WhatsApp Webhook exception ({$context}): " . $e->getMessage());
                return [
                    'status' => 'failed',
                    'provider' => 'webhook',
                    'message' => $e->getMessage(),
                    'url' => $waUrl,
                ];
            }
        }

        // Manual / 1-click mode — message prepared and ready via wa.me link
        return [
            'status' => 'ready_manual',
            'provider' => 'manual',
            'message' => '1-Click WhatsApp link prepared (configure Meta Cloud API or Webhook for automatic background delivery).',
            'url' => $waUrl,
        ];
    }

    public function dispatchNewOrderNotifications(Order $order, bool $force = false): array
    {
        $order->loadMissing('items');
        $existingLog = $this->getOrderLog($order->id);

        if (!$force && !empty($existingLog['dispatched_at'])) {
            return $existingLog;
        }

        // 1. Create Admin Panel In-App Notification (only once unless missing)
        $hasDbNotification = Notification::where('order_number', $order->order_number)->exists();
        if (!$hasDbNotification) {
            try {
                Notification::create([
                    'title' => "New Order {$order->order_number} — ₹" . number_format((float) $order->total, 0),
                    'message' => "{$order->customer_name} placed an order for " . $order->items->sum('quantity') . " item(s) via " . strtoupper((string) $order->payment_method) . '.',
                    'type' => 'order',
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'items_count' => max(1, (int) $order->items->sum('quantity')),
                    'amount' => $order->total,
                    'payment_method' => strtoupper((string) $order->payment_method),
                    'is_read' => false,
                    'link' => route('admin.orders.show', $order->id),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Failed to create in-app Notification: ' . $e->getMessage());
            }
        }

        $log = [
            'dispatched_at' => now()->toDateTimeString(),
            'customer_whatsapp' => ['status' => 'skipped', 'message' => 'Disabled in settings.'],
            'admin_whatsapp' => ['status' => 'skipped', 'message' => 'Disabled in settings.'],
            'customer_email' => ['status' => 'skipped', 'message' => 'Disabled in settings.'],
            'admin_email' => ['status' => 'skipped', 'message' => 'Disabled in settings.'],
        ];

        $customerMsg = $this->buildCustomerMessage($order);
        $adminMsg = $this->buildAdminMessage($order);
        $adminPhone = $this->getAdminPhone();
        $adminEmail = $this->getAdminEmail();

        // 2. Customer WhatsApp
        if ((bool) StoreSetting::get('order_whatsapp_customer_enabled', 1)) {
            $log['customer_whatsapp'] = $this->sendWhatsAppMessage(
                $order->customer_phone,
                $customerMsg,
                "customer_order_{$order->id}"
            );
        } else {
            $log['customer_whatsapp']['url'] = $this->buildWhatsAppUrl($order->customer_phone, $customerMsg);
        }

        // 3. Admin WhatsApp
        if ((bool) StoreSetting::get('order_whatsapp_admin_enabled', 1)) {
            $log['admin_whatsapp'] = $this->sendWhatsAppMessage(
                $adminPhone,
                $adminMsg,
                "admin_order_{$order->id}"
            );
        } else {
            $log['admin_whatsapp']['url'] = $this->buildWhatsAppUrl($adminPhone, $adminMsg);
        }

        // 4. Customer Email
        if ((bool) StoreSetting::get('order_email_customer_enabled', 1) && !empty($order->customer_email)) {
            try {
                Mail::to($order->customer_email)->send(new OrderConfirmationMail($order, 'customer'));
                $log['customer_email'] = [
                    'status' => 'sent',
                    'to' => $order->customer_email,
                    'message' => 'Order confirmation email dispatched (mailer: ' . config('mail.default') . ').',
                ];
            } catch (\Throwable $e) {
                Log::warning("Customer order email failed ({$order->order_number}): " . $e->getMessage());
                $log['customer_email'] = [
                    'status' => 'failed',
                    'to' => $order->customer_email,
                    'message' => $e->getMessage(),
                ];
            }
        }

        // 5. Admin Email
        if ((bool) StoreSetting::get('order_email_admin_enabled', 1) && !empty($adminEmail)) {
            try {
                Mail::to($adminEmail)->send(new OrderConfirmationMail($order, 'admin'));
                $log['admin_email'] = [
                    'status' => 'sent',
                    'to' => $adminEmail,
                    'message' => 'Admin order alert email dispatched (mailer: ' . config('mail.default') . ').',
                ];
            } catch (\Throwable $e) {
                Log::warning("Admin order email failed ({$order->order_number}): " . $e->getMessage());
                $log['admin_email'] = [
                    'status' => 'failed',
                    'to' => $adminEmail,
                    'message' => $e->getMessage(),
                ];
            }
        }

        StoreSetting::set(
            "order_notify_log_{$order->id}",
            json_encode($log, JSON_UNESCAPED_UNICODE),
            'order_notifications'
        );

        return $log;
    }

    public function getOrderLog(int $orderId): ?array
    {
        $raw = StoreSetting::get("order_notify_log_{$orderId}");
        if (!$raw) {
            return null;
        }
        $decoded = json_decode((string) $raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    public function sendTestNotifications(?string $email, ?string $phone): array
    {
        $results = [];

        if ($phone) {
            $results['whatsapp'] = $this->sendWhatsAppMessage(
                $phone,
                "🔔 DIVINGEMS.com Test Alert\n\nWhatsApp order notification system सक्रिय है। यह एक टेस्ट मैसेज है।\nसमय: " . now()->format('d M Y, h:i A'),
                'admin_test'
            );
        }

        if ($email) {
            try {
                Mail::raw(
                    "DIVINGEMS.com Test Order Notification\n\nEmail notification system is active.\nTime: " . now()->format('d M Y, h:i A'),
                    function ($m) use ($email) {
                        $m->to($email)->subject('DIVINGEMS.com — Test Order Notification Email');
                    }
                );
                $results['email'] = [
                    'status' => 'sent',
                    'message' => 'Test email dispatched to ' . $email . ' (mailer: ' . config('mail.default') . ').',
                ];
            } catch (\Throwable $e) {
                $results['email'] = [
                    'status' => 'failed',
                    'message' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
