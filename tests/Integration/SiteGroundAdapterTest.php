<?php

namespace SiteGround_Optimizer\Compatibility;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

final class Elementor_Css
{
    public const GENERATION_OPTION = 'css_generation';
    public const VALIDATION_TRANSIENT_PREFIX = 'sg_';
}

#[RunTestsInSeparateProcesses]
final class SiteGroundAdapterTest extends TestCase
{
    private string $base;
    private string $key;

    protected function setUp(): void
    {
        $_COOKIE = [];
        $_SERVER['HTTP_HOST'] = 'www.example.com';
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $this->base = 'www.example.com/demo/?utm_source=google&utm_medium=cpc';
        $_SERVER['REQUEST_URI'] = '/demo/?utm_source=google&utm_medium=cpc&gclid=A';
        $this->key = 'sg_' . md5($this->base . '&gclid=A');
    }

    private function readDuringHeaders()
    {
        $seen = null;
        add_filter('wp_headers', function ($headers) use (&$seen) {
            $seen = get_transient($this->key);
            return $headers;
        }, 10);
        self::assertSame(['X-Test' => '1'], apply_filters('wp_headers', ['X-Test' => '1']));
        return $seen;
    }

    public function testBaseHitOnlyDuringHeaders(): void
    {
        define('SiteGround_Optimizer\VERSION', '7.8.7');
        $GLOBALS['records']['sg_' . md5($this->base)] = 'current';
        self::assertSame('current', $this->readDuringHeaders());
        self::assertFalse(get_transient($this->key));
    }

    public function testSecondClickReusesOnlyCurrentValidation(): void
    {
        define('SiteGround_Optimizer\VERSION', '7.8.7');
        // Persist only the records left by click A across the request boundary.
        $source = $this->key;
        $GLOBALS['records']['showcase_css_ref_' . md5($this->base)] = $source;
        $GLOBALS['records'][$source] = 'current';

        $uri = '/demo/?utm_source=google&utm_medium=cpc&gclid=B';
        $_SERVER['REQUEST_URI'] = $uri;
        $this->key = 'sg_' . md5('www.example.com' . $uri);
        self::assertSame('current', $this->readDuringHeaders());
        self::assertSame($uri, $_SERVER['REQUEST_URI']);
        self::assertArrayNotHasKey($this->key, $GLOBALS['records']);
        self::assertFalse(get_transient($this->key));
    }

    public function testPreviousGenerationIsRejectedDuringHeaders(): void
    {
        define('SiteGround_Optimizer\VERSION', '7.8.7');
        $source = 'sg_' . md5($this->base . '&gclid=previous');
        $GLOBALS['records']['showcase_css_ref_' . md5($this->base)] = $source;
        $GLOBALS['records'][$source] = 'previous';
        self::assertFalse($this->readDuringHeaders());
    }

    public function testUnknownVersionBypassesReuse(): void
    {
        define('SiteGround_Optimizer\VERSION', '8.0.0');
        $GLOBALS['records']['sg_' . md5($this->base)] = 'current';
        self::assertFalse($this->readDuringHeaders());
    }

    public function testOnlyHealthyShutdownCreatesPointer(): void
    {
        define('SiteGround_Optimizer\VERSION', '7.8.7');
        self::assertFalse($this->readDuringHeaders());
        $pointer = 'showcase_css_ref_' . md5($this->base);
        $save = function () {
            set_transient($this->key, 'current', 120);
        };
        http_response_code(200);
        $save();
        self::assertFalse(get_transient($pointer));
        add_action('shutdown', $save);
        http_response_code(500);
        do_action('shutdown');
        self::assertFalse(get_transient($pointer));
        http_response_code(200);
        do_action('shutdown');
        self::assertSame($this->key, get_transient($pointer));
        self::assertSame(120, $GLOBALS['expiry'][$pointer]);
    }
}
