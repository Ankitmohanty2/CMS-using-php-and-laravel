<?php

if (! function_exists('setting')) {
    /**
     * Get a setting value by key.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return \App\Models\Setting::getValue($key, $default);
    }
}

if (! function_exists('format_currency')) {
    /**
     * Format amount using configured currency.
     */
    function format_currency(float|int|null $amount): string
    {
        $currency = setting('currency', 'USD');
        $symbol = setting('currency_symbol', '$');

        return $symbol.number_format((float) $amount, 2).' '.$currency;
    }
}

if (! function_exists('user_avatar')) {
    /**
     * Resolve user avatar URL.
     */
    function user_avatar(?\App\Models\User $user = null): string
    {
        $user = $user ?? auth()->user();

        if ($user && $user->avatar) {
            return asset('storage/'.$user->avatar);
        }

        $name = $user?->name ?? 'User';

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=0D6EFD&color=fff';
    }
}
