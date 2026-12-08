<?php

use App\Models\Setting;

if (! function_exists('money_plain')) {
    /** 18000 -> "18,000", 2500.5 -> "2,500.50" */
    function money_plain($value): string
    {
        $value = (float) $value;
        $decimals = fmod(round($value, 2), 1.0) == 0.0 ? 0 : 2;

        return number_format($value, $decimals);
    }
}

if (! function_exists('money')) {
    /** "LKR 18,000" */
    function money($value): string
    {
        return Setting::get('currency', 'LKR').' '.money_plain($value);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}
