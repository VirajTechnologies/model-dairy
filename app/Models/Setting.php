<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'company_name' => "KOTHA'S PHANI",
            'tagline' => "It's A Brand • Field Distribution",
            'gstin' => '29AABCK1234F1Z5',
            'address' => 'Plot 42, Dairy Industrial Estate, Bengaluru',
            'phone' => '+91 80 4123 9900',
            'receipt_prefix' => 'MD-2026-',
            'receipt_next' => '8843',
            'paper_width' => '58mm',
            'footer_note' => 'Thank you for your business!',
        ];
    }

    public static function allCached(): array
    {
        return Cache::remember('kp_settings', 60, function () {
            $stored = static::query()->pluck('value', 'key')->all();

            return array_merge(static::defaults(), $stored);
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('kp_settings');
    }

    public static function nextReceiptNumber(): string
    {
        $prefix = (string) static::getValue('receipt_prefix', 'MD-2026-');
        $next = (int) static::getValue('receipt_next', 8843);
        $receipt = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        static::putMany(['receipt_next' => (string) ($next + 1)]);

        return $receipt;
    }
}
