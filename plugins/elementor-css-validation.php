<?php
/**
 * Plugin Name: Elementor CSS Validation Cache Optimizer
 * Description: Reuses current SiteGround validation records for anonymous campaign visits.
 * Requires PHP: 7.4
 * Version: 0.2.0
 */

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

foreach (['Config', 'RequestMatcher', 'ValidationCache', 'SiteGroundAdapter', 'Plugin'] as $component) {
    require_once __DIR__ . '/elementor-css-validation/' . $component . '.php';
}

add_filter('wp_headers', [Plugin::class, 'onHeaders'], 1);
