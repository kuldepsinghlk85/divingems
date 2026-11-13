<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'type',
        'order_number',
        'customer_name',
        'customer_phone',
        'items_count',
        'amount',
        'payment_method',
        'is_read',
        'link',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
