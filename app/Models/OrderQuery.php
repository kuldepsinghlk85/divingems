<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderQuery extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'order_id',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'category',
        'subject',
        'message',
        'status',
        'admin_reply',
        'replied_at',
        'replied_by',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(OrderQueryMessage::class)->orderBy('created_at', 'asc');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'delivery_delay' => 'Delivery Delay',
            'tracking_issue' => 'Order Tracking Status',
            'address_change' => 'Address / Phone Change',
            'damaged_wrong_item' => 'Damaged / Wrong Item',
            'cancellation_refund' => 'Cancellation / Refund',
            'certificate_invoice' => 'Certificate / Invoice',
            default => 'General Order Query',
        };
    }

    public function getStatusBadgeStyleAttribute(): array
    {
        return match (strtolower((string) $this->status)) {
            'resolved' => ['bg' => '#DCFCE7', 'color' => '#166534'],
            'in_progress' => ['bg' => '#DBEAFE', 'color' => '#1E40AF'],
            'closed' => ['bg' => '#F3F4F6', 'color' => '#374151'],
            default => ['bg' => '#FEF3C7', 'color' => '#92400E'],
        };
    }
}
