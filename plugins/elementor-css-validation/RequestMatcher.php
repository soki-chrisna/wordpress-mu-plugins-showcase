<?php

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

final class RequestMatcher
{
    public static function matches(array $server, array $cookies): bool
    {
        $host = strtolower($server['HTTP_HOST'] ?? '');
        if (!in_array($host, Config::HOSTS, true)
            || ($server['REQUEST_METHOD'] ?? '') !== 'GET'
            || $cookies || ($server['HTTP_COOKIE'] ?? '') !== ''
            || ($server['HTTP_AUTHORIZATION'] ?? '') !== ''
            || isset($server['REDIRECT_HTTP_AUTHORIZATION'])
            || isset($server['PHP_AUTH_USER'])) {
            return false;
        }

        [$path, $query] = array_pad(explode('?', $server['REQUEST_URI'] ?? '', 2), 2, '');
        if ($path !== Config::PATH) {
            return false;
        }

        // Compare raw pairs to reject duplicate keys, array syntax and encoded aliases.
        $expected = explode('&', explode('?', Config::baseUri(), 2)[1]);
        $pairs = explode('&', $query);
        if (count($pairs) !== count($expected) + 1) {
            return false;
        }
        $click = preg_quote(Config::CLICK_PARAMETER, '~');
        foreach ($pairs as $index => $pair) {
            if (preg_match('~\A' . $click . '=[A-Za-z0-9_-]{1,512}\z~', $pair)) {
                unset($pairs[$index]);
                break;
            }
        }
        sort($pairs);
        sort($expected);
        return $pairs === $expected;
    }
}
