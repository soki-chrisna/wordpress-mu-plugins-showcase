<?php

define('ABSPATH', __DIR__ . '/');
if (getenv('WP_HOOKS_FILE')) {
    require getenv('WP_HOOKS_FILE');
} else {
    require __DIR__ . '/hooks.php';
}

function is_user_logged_in(): bool
{
    return $GLOBALS['logged_in'] ?? false;
}

function get_option($name, $default)
{
    return $name === 'css_generation' ? 'current' : $default;
}

function get_transient($key)
{
    return apply_filters('transient_' . $key, $GLOBALS['records'][$key] ?? false);
}

function set_transient($key, $value, $ttl)
{
    $GLOBALS['records'][$key] = $value;
    $GLOBALS['expiry'][$key] = $ttl;
    do_action('set_transient_' . $key, $value, $ttl, $key);
    return true;
}

require dirname(__DIR__) . '/plugins/elementor-css-validation.php';
require dirname(__DIR__) . '/plugins/root-language-redirect.php';
