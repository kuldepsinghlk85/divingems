<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'city',
        'state',
        'postal_code',
        'country',
        'subtotal',
        'discount_amount',
        'shipping_amount',
        'total',
        'currency',
        'payment_method',
        'payment_status',
        'order_status',
        'tracking_reference',
        'courier_name',
        'awb_code',
        'shiprocket_order_id',
        'shiprocket_shipment_id',
        'estimated_delivery',
        'delivery_status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function shipments()
    {
        return $this->hasMany(Shipment::class)->orderBy('id', 'desc');
    }

    public function latestShipment()
    {
        return $this->hasOne(Shipment::class)->latestOfMany();
    }

    public function forwardShipment()
    {
        return $this->hasOne(Shipment::class)->where('type', 'forward')->latestOfMany();
    }

    public function queries()
    {
        return $this->hasMany(OrderQuery::class)->orderByDesc('id');
    }

    public function getFormattedTotalAttribute(): string
    {
        return '₹' . number_format($this->total, 2);
    }
}
