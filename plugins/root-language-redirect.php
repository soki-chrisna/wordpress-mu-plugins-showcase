<?php
/**
 * Plugin Name: Root Language Redirect
 * Description: Selects the preferred Polylang language for visits to the bare root.
 */

namespace Showcase\RootLanguage;

defined('ABSPATH') || exit;

require_once __DIR__ . '/root-language-redirect/Router.php';
require_once __DIR__ . '/root-language-redirect/CountryLookup.php';

add_filter('pll_preferred_language', static function ($language, $hasLanguageCookie) {
    if (($_SERVER['REQUEST_URI'] ?? '') !== '/') {
        return $language;
    }

    nocache_headers();
    if ($hasLanguageCookie) {
        return $language;
    }

    return Router::preferred($language, $_SERVER['REMOTE_ADDR'] ?? '', [CountryLookup::class, 'find']);
}, 10, 2);
