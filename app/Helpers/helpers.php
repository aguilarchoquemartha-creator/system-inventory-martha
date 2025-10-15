<?php

if (!function_exists('currency')) {
    /**
     * Format amount with Bolivianos currency
     */
    function currency($amount, $decimals = 2)
    {
        return 'Bs ' . number_format($amount, $decimals, '.', ',');
    }
}

if (!function_exists('currency_symbol')) {
    /**
     * Get currency symbol
     */
    function currency_symbol()
    {
        return 'Bs';
    }
}
