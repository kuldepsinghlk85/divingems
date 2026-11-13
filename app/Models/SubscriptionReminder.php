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
        'customer_name_hindi',
        'email',
        'phone',
        'location',
        'reminder_type',
        'plan_name',
        'frequency',
        'amount',
        'next_reminder_at',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'next_reminder_at' => 'datetime',
    ];
}
