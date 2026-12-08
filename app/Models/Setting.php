<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Simple key/value settings (business details, bank, numbering, warranty defaults).
 */
class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    public const DEFAULTS = [
        'business_name' => 'Pearlcool Solutions',
        'business_email' => 'Pearlcoolsolutions@gmail.com',
        'business_phones' => '0768003174 | 0771673748',
        'bank_name' => 'Commercial Bank',
        'bank_account_name' => 'MRM RISMAN',
        'bank_account_no' => '8000973294',
        'currency' => 'LKR',
        'invoice_prefix' => 'INV-',
        'invoice_next' => '13',
        'quotation_prefix' => 'QT-',
        'quotation_next' => '5',
        'warranty_prefix' => 'WC-',
        'warranty_next' => '3',
        'quotation_valid_days' => '0',
        'unit_warranty_years' => '1',
        'compressor_warranty_years' => '5',
    ];

    public static function values(): array
    {
        return Cache::rememberForever('settings', function () {
            return array_merge(self::DEFAULTS, self::query()->pluck('value', 'key')->all());
        });
    }

    public static function get(string $key, $default = null)
    {
        return self::values()[$key] ?? $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            self::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        Cache::forget('settings');
    }
}
