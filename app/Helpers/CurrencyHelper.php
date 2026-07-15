<?php

if (!function_exists('currency_symbol')) {
    function currency_symbol($code)
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'LBP' => 'ل.ل',
            'CNY' => '¥',
        ];

        return $symbols[strtoupper($code)] ?? $code;
    }
}
