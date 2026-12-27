<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'actor',
        'action',
        'target',
        'detail',
    ];

    public static function record(string $action, ?string $target = null, ?string $detail = null, ?string $actor = null): void
    {
        static::query()->create([
            'actor' => $actor ?: (auth()->user()?->name ?: 'System'),
            'action' => $action,
            'target' => $target,
            'detail' => $detail,
        ]);
    }
}
