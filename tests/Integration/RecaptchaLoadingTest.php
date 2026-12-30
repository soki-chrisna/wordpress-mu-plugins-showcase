<?php

namespace Showcase\RecaptchaLoading;

use PHPUnit\Framework\TestCase;

function is_admin() { return false; }
function is_page($id) { return $id === 123; }
function home_url() { return 'https://staging.example.com'; }
function wp_parse_url($url, $part) { return parse_url($url, $part); }
function wp_json_encode($data, $flags) { return json_encode($data, $flags); }
function wp_get_inline_script_tag($code, $attributes)
{
    return '<script id="' . $attributes['id'] . '">' . $code . '</script>';
}

final class RecaptchaLoadingTest extends TestCase
{
    public function testOnlyElementorApiIsReplacedAndSourceIsEncoded(): void
    {
        require_once dirname(__DIR__, 2) . '/plugins/recaptcha-loading.php';
        $url = 'https://example.com/api.js?callback=demo&test=</script>';
        $tag = '<script src="original.js"></script>';
        self::assertSame($tag, apply_filters('script_loader_tag', $tag, 'other', $url));
        $html = apply_filters('script_loader_tag', $tag, 'elementor-recaptcha-api', $url);
        self::assertStringContainsString('showcase-recaptcha-loader', $html);
        self::assertStringContainsString(json_encode($url, JSON_HEX_TAG), $html);
        self::assertSame(1, substr_count($html, '</script>'));
    }
}
