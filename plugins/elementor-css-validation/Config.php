<?php

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

final class Config
{
    public const HOSTS = ['www.example.com'];
    public const PATH = '/demo/';
    public const CAMPAIGN = ['utm_source' => 'google', 'utm_medium' => 'cpc'];
    public const CLICK_PARAMETER = 'gclid';
    public const MAX_TTL = 604800;

    public static function baseUri(): string
    {
        return self::PATH . '?' . http_build_query(self::CAMPAIGN, '', '&', PHP_QUERY_RFC3986);
    }
}
