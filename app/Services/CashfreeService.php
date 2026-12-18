<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CashfreeService
{
    public function isEnabled(): bool
    {
        return (bool) StoreSetting::get('cashfree_enabled', 0);
    }

    public function getEnvironment(): string
    {
        $env = strtolower((string) StoreSetting::get('cashfree_env', 'sandbox'));
        return $env === 'production' ? 'production' : 'sandbox';
    }

    public function getAppId(): string
    {
        return trim((string) StoreSetting::get('cashfree_app_id', ''));
    }

    public function getSecretKey(): string
    {
        return trim((string) StoreSetting::get('cashfree_secret_key', ''));
    }

    public function getWebhookSecret(): string
    {
        $wh = trim((string) StoreSetting::get('cashfree_webhook_secret', ''));
        return $wh !== '' ? $wh : $this->getSecretKey();
    }

    public function getApiVersion(): string
    {
        return trim((string) StoreSetting::get('cashfree_api_version', '2023-08-01')) ?: '2023-08-01';
    }

    public function isConfigured(): bool
    {
        return $this->isEnabled() && $this->getAppId() !== '' && $this->getSecretKey() !== '';
    }

    public function getBaseUrl(): string
    {
        return $this->getEnvironment() === 'production'
            ? 'https://api.cashfree.com/pg'
            : 'https://sandbox.cashfree.com/pg';
    }

    protected function headers(): array
    {
        return [
            'x-client-id' => $this->getAppId(),
            'x-client-secret' => $this->getSecretKey(),
            'x-api-version' => $this->getApiVersion(),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Test Cashfree API credentials by querying a non-existent order or orders endpoint.
     * 401/403 indicates invalid credentials; 200/404 indicates valid authentication.
     */
    public function testConnection(): array
    {
        if ($this->getAppId() === '' || $this->getSecretKey() === '') {
            return [
                'success' => false,
                'message' => 'Please enter both Cashfree App ID and Secret Key first.',
            ];
        }

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(15)
                ->get($this->getBaseUrl() . '/orders/DG_CONN_TEST_000');

            $status = $response->status();
            $body = $response->json() ?? [];

            if ($status === 200 || $status === 404) {
                return [
                    'success' => true,
                    'environment' => $this->getEnvironment(),
                    'message' => 'Cashfree ' . strtoupper($this->getEnvironment()) . ' credentials verified successfully!',
                ];
            }

            return [
                'success' => false,
                'message' => 'Cashfree rejected credentials (HTTP ' . $status . '): ' . ($body['message'] ?? $response->body()),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Create a Cashfree Payment Gateway Order and return payment_session_id.
     */
    public function createOrder(Order $order, string $returnUrl, string $notifyUrl): array
    {
        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => 'Cashfree Payment Gateway is not enabled or configured.',
            ];
        }

        $cleanOrderRef = 'DG_' . $order->id . '_' . time();
        $digits = preg_replace('/[^0-9]/', '', (string) $order->customer_phone);
        $phone = strlen($digits) >= 10 ? substr($digits, -10) : '9999999999';

        $payload = [
            'order_id' => $cleanOrderRef,
            'order_amount' => round((float) $order->total, 2),
            'order_currency' => 'INR',
            'customer_details' => [
                'customer_id' => 'cust_' . ($order->user_id ?: md5((string) $order->customer_email)),
                'customer_name' => mb_substr((string) $order->customer_name, 0, 100),
                'customer_email' => (string) $order->customer_email,
                'customer_phone' => $phone,
            ],
            'order_meta' => [
                'return_url' => $returnUrl . '?cf_order_id={order_id}&order_number=' . urlencode(ltrim($order->order_number, '#')),
                'notify_url' => $notifyUrl,
            ],
            'order_note' => 'DIVINGEMS Order ' . $order->order_number,
        ];

        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(20)
                ->post($this->getBaseUrl() . '/orders', $payload);

            $data = $response->json() ?? [];

            if ($response->successful() && !empty($data['payment_session_id'])) {
                return [
                    'success' => true,
                    'cf_order_id' => $data['order_id'] ?? $cleanOrderRef,
                    'payment_session_id' => $data['payment_session_id'],
                    'environment' => $this->getEnvironment(),
                    'raw' => $data,
                ];
            }

            Log::error('Cashfree createOrder failed', ['status' => $response->status(), 'response' => $data]);
            return [
                'success' => false,
                'message' => $data['message'] ?? 'Unable to initialize Cashfree payment session.',
            ];
        } catch (\Throwable $e) {
            Log::error('Cashfree createOrder exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Payment gateway connection error: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch order details from Cashfree to verify payment status.
     */
    public function getOrder(string $cfOrderId): array
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->timeout(15)
                ->get($this->getBaseUrl() . '/orders/' . urlencode($cfOrderId));

            $data = $response->json() ?? [];

            if ($response->successful()) {
                return [
                    'success' => true,
                    'order_status' => $data['order_status'] ?? 'ACTIVE',
                    'cf_order_id' => $data['cf_order_id'] ?? $cfOrderId,
                    'order_amount' => $data['order_amount'] ?? 0,
                    'raw' => $data,
                ];
            }

            return [
                'success' => false,
                'message' => $data['message'] ?? 'Failed to verify Cashfree order.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Verify Cashfree Webhook HMAC-SHA256 signature.
     */
    public function verifyWebhookSignature(string $rawBody, string $timestamp, string $signature): bool
    {
        $secret = $this->getWebhookSecret();
        if ($secret === '' || $timestamp === '' || $signature === '') {
            return false;
        }
        $computed = base64_encode(hash_hmac('sha256', $timestamp . $rawBody, $secret, true));
        return hash_equals($computed, $signature);
    }
}
