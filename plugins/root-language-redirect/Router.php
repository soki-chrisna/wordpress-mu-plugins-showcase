<?php

namespace Showcase\RootLanguage;

defined('ABSPATH') || exit;

final class Router
{
    public static function preferred($fallback, string $ip, callable $lookup)
    {
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return $fallback;
        }

        $country = $lookup($ip);
        if (!is_string($country) || !preg_match('/^[A-Z]{2}$/D', $country)) {
            return $fallback;
        }

        return $country === 'ID' ? 'id' : 'en';
    }
}
