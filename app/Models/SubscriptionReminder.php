<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionReminder extends Model
{
    use HasFactory;

    protected $table = 'subscriptions_reminders';

    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'reminder_type',
        'frequency',
        'next_reminder_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'next_reminder_at' => 'datetime',
    ];
}
