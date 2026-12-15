<?php

if (! function_exists('is_rtl')) {
    /**
     * Determine whether the active locale is rendered right-to-left.
     */
    function is_rtl(): bool
    {
        return in_array(app()->getLocale(), config('app.rtl_locales', []), true);
    }
}

if (! function_exists('money')) {
    /**
     * Format a monetary amount using the configured shop currency.
     */
    function money(float|int|string|null $amount): string
    {
        $numeric = (float) ($amount ?? 0);
        $formatted = number_format($numeric, 2);
        $currencyConfig = config('shop.currency');
        $symbol = is_array($currencyConfig) ? ($currencyConfig['symbol'] ?? '₹') : (string) ($currencyConfig ?: '₹');

        return is_rtl()
            ? "{$formatted} {$symbol}"
            : "{$symbol} {$formatted}";
    }
}
