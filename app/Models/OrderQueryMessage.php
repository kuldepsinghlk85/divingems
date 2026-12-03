<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderQueryMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_query_id',
        'sender_type',
        'sender_name',
        'message',
    ];

    public function queryTicket()
    {
        return $this->belongsTo(OrderQuery::class, 'order_query_id');
    }
}
