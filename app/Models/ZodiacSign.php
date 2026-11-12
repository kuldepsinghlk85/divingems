<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZodiacSign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'slug',
        'element',
        'dates',
        'description',
        'icon',
        'is_active',
        'display_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_zodiac_signs');
    }
}
