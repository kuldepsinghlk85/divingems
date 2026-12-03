<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'type',
        'provider',
        'shiprocket_order_id',
        'shiprocket_shipment_id',
        'channel_id',
        'pickup_location',
        'awb_code',
        'courier_company_id',
        'courier_name',
        'shipment_status',
        'shipment_status_id',
        'pickup_scheduled_date',
        'pickup_token_number',
        'etd',
        'delivered_at',
        'weight',
        'length',
        'breadth',
        'height',
        'shipping_charges',
        'cod_charges',
        'label_url',
        'manifest_url',
        'invoice_url',
        'track_url',
        'routing_code',
        'tracking_scans',
        'last_api_payload',
        'last_synced_at',
    ];

    protected $casts = [
        'pickup_scheduled_date' => 'datetime',
        'delivered_at' => 'datetime',
        'last_synced_at' => 'datetime',
        'weight' => 'decimal:3',
        'length' => 'decimal:2',
        'breadth' => 'decimal:2',
        'height' => 'decimal:2',
        'shipping_charges' => 'decimal:2',
        'cod_charges' => 'decimal:2',
        'tracking_scans' => 'array',
        'last_api_payload' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function isCancelled(): bool
    {
        return in_array(strtoupper((string) $this->shipment_status), ['CANCELED', 'CANCELLED', 'RTO', 'RTO DELIVERED']);
    }

    public function isDelivered(): bool
    {
        return strtoupper((string) $this->shipment_status) === 'DELIVERED';
    }

    public function getStatusBadgeStyleAttribute(): array
    {
        $status = strtoupper((string) $this->shipment_status);

        return match (true) {
            str_contains($status, 'DELIVERED') && !str_contains($status, 'UNDELIVERED') && !str_contains($status, 'RTO') => [
                'bg' => '#DCFCE7',
                'color' => '#166534',
            ],
            str_contains($status, 'TRANSIT') || str_contains($status, 'SHIPPED') || str_contains($status, 'OUT FOR') => [
                'bg' => '#DBEAFE',
                'color' => '#1E40AF',
            ],
            str_contains($status, 'PICKUP') || str_contains($status, 'AWB') || str_contains($status, 'MANIFEST') => [
                'bg' => '#FEF3C7',
                'color' => '#92400E',
            ],
            str_contains($status, 'CANCEL') || str_contains($status, 'RTO') || str_contains($status, 'UNDELIVERED') || str_contains($status, 'NDR') => [
                'bg' => '#FEE2E2',
                'color' => '#991B1B',
            ],
            default => [
                'bg' => '#F3F4F6',
                'color' => '#374151',
            ],
        };
    }
}
