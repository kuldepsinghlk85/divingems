<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_user_id',
        'admin_name',
        'action',
        'entity_type',
        'entity_id',
        'details',
        'ip_address',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public static function log(string $action, ?string $entityType = null, ?int $entityId = null, $details = null)
    {
        $user = auth()->user();
        return self::create([
            'admin_user_id' => $user ? $user->id : null,
            'admin_name' => $user ? $user->name : 'System Admin',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => is_array($details) ? $details : ['info' => $details],
            'ip_address' => request()->ip(),
        ]);
    }
}
