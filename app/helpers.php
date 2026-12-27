<?php

if (! function_exists('inr')) {
    function inr(float|int|string|null $amount, int $decimals = 0): string
    {
        $amount = (float) $amount;
        $negative = $amount < 0;
        $amount = abs($amount);
        $formatted = number_format($amount, $decimals, '.', '');
        $parts = explode('.', $formatted);
        $int = $parts[0];
        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);

        if ($rest !== '') {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $int = $rest.','.$last3;
        }

        $out = $int.($decimals ? '.'.$parts[1] : '');

        return ($negative ? '-' : '').'₹'.$out;
    }
}

if (! function_exists('first_name')) {
    function first_name(?string $name): string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'there';
        }

        return explode(' ', $name)[0];
    }
}

if (! function_exists('digits_only')) {
    function digits_only(?string $value): string
    {
        return preg_replace('/\D+/', '', (string) $value) ?? '';
    }
}

if (! function_exists('public_asset')) {
    function public_asset(string $path): string
    {
        $full = public_path($path);
        $version = is_file($full) ? (string) filemtime($full) : (string) time();

        return asset($path).'?v='.$version;
    }
}
