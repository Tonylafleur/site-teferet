<?php
/**
 * Project helper functions
 */

if (!function_exists('formatPrice')) {
    function formatPrice($price, $currency = 'FCFA') {
        $formats = [
            'FCFA' => number_format($price, 0, ',', ' ') . ' FCFA',
            'EUR' => number_format($price, 2, ',', ' ') . ' €',
            'USD' => '$' . number_format($price, 2, '.', ','),
            'RUB' => number_format($price, 2, ',', ' ') . ' ₽'
        ];

        return $formats[$currency] ?? $formats['FCFA'];
    }
}

?>
