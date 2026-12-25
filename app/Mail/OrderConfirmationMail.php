<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $recipientType;

    public function __construct(Order $order, string $recipientType = 'customer')
    {
        $this->order = $order->loadMissing('items');
        $this->recipientType = $recipientType;
    }

    public function envelope(): Envelope
    {
        $subject = $this->recipientType === 'admin'
            ? "🔔 New Order Received: {$this->order->order_number} (₹" . number_format((float) $this->order->total, 0) . ") — {$this->order->customer_name}"
            : "Order Confirmed: {$this->order->order_number} — Thank You from DIVINGEMS.com";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order_confirmation',
            with: [
                'order' => $this->order,
                'recipientType' => $this->recipientType,
                'trackUrl' => route('order.track', ['order_number' => $this->order->order_number]),
                'adminOrderUrl' => route('admin.orders.show', $this->order->id),
            ],
        );
    }
}
