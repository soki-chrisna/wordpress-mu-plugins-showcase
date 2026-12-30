<?php
/**
 * Plugin Name: Elementor reCAPTCHA Loading
 * Description: Loads the Elementor reCAPTCHA API when its form step becomes visible.
 */

namespace Showcase\RecaptchaLoading;

defined('ABSPATH') || exit;

// Configure the test page and form before installing this plugin.
const HOSTS = ['staging.example.com'];
const PAGE_ID = 123;
const FORM_SELECTOR = '.demo-multi-step-form form.elementor-form';
const SCRIPT_HANDLE = 'elementor-recaptcha-api';

add_filter('script_loader_tag', static function ($tag, $handle, $src) {
    if ($handle !== SCRIPT_HANDLE || is_admin() || !is_page(PAGE_ID)
        || !in_array(wp_parse_url(home_url(), PHP_URL_HOST), HOSTS, true)
        || $src === '') {
        return $tag;
    }

    $path = __DIR__ . '/recaptcha-loading/loader.js';
    $loader = is_readable($path) ? file_get_contents($path) : false;
    $settings = wp_json_encode([
        'src' => $src,
        'selector' => FORM_SELECTOR,
        'scriptId' => SCRIPT_HANDLE . '-js',
    ], JSON_HEX_TAG);

    if ($loader === false || $settings === false) {
        return $tag;
    }

    return wp_get_inline_script_tag(
        rtrim($loader) . '(' . $settings . ');',
        ['id' => 'showcase-recaptcha-loader']
    );
}, PHP_INT_MAX, 3);
