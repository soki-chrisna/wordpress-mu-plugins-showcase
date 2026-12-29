<?php

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

final class SiteGroundAdapter
{
    private const CSS = 'SiteGround_Optimizer\Compatibility\Elementor_Css';
    private const VERSION = 'SiteGround_Optimizer\VERSION';

    public static function attach(string $host, string $uri): void
    {
        $css = self::CSS;
        if (!defined(self::VERSION) || constant(self::VERSION) !== '7.8.7'
            || !class_exists($css, false)
            || !defined($css . '::VALIDATION_TRANSIENT_PREFIX')
            || !defined($css . '::GENERATION_OPTION')) {
            return;
        }

        $cache = new ValidationCache($css::VALIDATION_TRANSIENT_PREFIX, $host, $uri);
        $option = $css::GENERATION_OPTION;
        add_filter('transient_' . $cache->key(), static function ($value) use ($cache, $option) {
            if (!doing_filter('wp_headers')) {
                return $value;
            }
            return $cache->resolve($value, get_option($option, ''));
        });

        add_action('set_transient_' . $cache->key(), static function ($saved, $ttl) use ($cache, $option) {
            if (doing_action('shutdown') && http_response_code() === 200) {
                $cache->remember($saved, (int) $ttl, get_option($option, ''));
            }
        }, 10, 2);
    }
}
