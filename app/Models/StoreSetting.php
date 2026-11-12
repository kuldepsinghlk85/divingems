<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_name',
        'setting_key',
        'setting_value',
    ];

    public static function get(string $key, $default = null)
    {
        $setting = self::where('setting_key', $key)->first();
        return $setting ? $setting->setting_value : $default;
    }

    public static function set(string $key, $value, string $group = 'general')
    {
        return self::updateOrCreate(
            ['setting_key' => $key],
            ['setting_value' => $value, 'group_name' => $group]
        );
    }
}
