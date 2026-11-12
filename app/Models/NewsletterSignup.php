<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSignup extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'source',
        'is_active',
        'ip_address',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
