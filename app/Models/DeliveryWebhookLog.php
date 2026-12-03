<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryWebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_type',
        'awb_code',
        'shiprocket_order_id',
        'status',
        'payload',
        'processed',
        'error_message',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed' => 'boolean',
    ];
}
