<?php

namespace Showcase\RootLanguage;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

function nocache_headers(): void
{
    ++$GLOBALS['nocache_calls'];
}

#[RunTestsInSeparateProcesses]
final class PolylangTest extends TestCase
{
    public function testOnlyBareRootDisablesCachingAndRespectsCookie(): void
    {
        $GLOBALS['nocache_calls'] = 0;
        $_SERVER['REMOTE_ADDR'] = '192.0.2.1';
        foreach (['/en/', '/?gclid=A', '/blog/'] as $uri) {
            $_SERVER['REQUEST_URI'] = $uri;
            self::assertSame('fr', apply_filters('pll_preferred_language', 'fr', false));
        }
        self::assertSame(0, $GLOBALS['nocache_calls']);
        $_SERVER['REQUEST_URI'] = '/';
        self::assertSame('fr', apply_filters('pll_preferred_language', 'fr', true));
        self::assertSame(1, $GLOBALS['nocache_calls']);
    }

    public function testMissingDatabasePreservesPreferredLanguage(): void
    {
        define('WP_PLUGIN_DIR', __DIR__ . '/missing');
        define('WP_CONTENT_DIR', __DIR__ . '/missing');
        $GLOBALS['nocache_calls'] = 0;
        $_SERVER['REQUEST_URI'] = '/';
        $_SERVER['REMOTE_ADDR'] = '192.0.2.1';
        self::assertSame('fr', apply_filters('pll_preferred_language', 'fr', false));
        self::assertSame(1, $GLOBALS['nocache_calls']);
    }
}
