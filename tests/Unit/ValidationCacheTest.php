<?php

use PHPUnit\Framework\TestCase;
use Showcase\ElementorCss\ValidationCache;

final class ValidationCacheTest extends TestCase
{
    private ValidationCache $cache;
    private string $pointer;

    protected function setUp(): void
    {
        $GLOBALS['records'] = $GLOBALS['expiry'] = [];
        $this->cache = new ValidationCache('css_', 'example.org', '/demo/?gclid=A');
        $this->pointer = 'showcase_css_ref_' . md5('example.org/demo/?utm_source=google&utm_medium=cpc');
    }

    public function testInvalidOrStaleReferencesPreserveOriginalValue(): void
    {
        $prior = 'css_' . md5('previous');
        $GLOBALS['records'][$prior] = 'old';
        foreach ([false, [], 'other', $this->cache->key(), $prior] as $key) {
            $GLOBALS['records'][$this->pointer] = $key;
            self::assertSame('miss', $this->cache->resolve('miss', 'current'));
        }
        $GLOBALS['records'][$prior] = 'current';
        self::assertSame('current', $this->cache->resolve(false, 'current'));
        self::assertFalse($this->cache->resolve(false, ''));
        unset($GLOBALS['records'][$prior]);
        self::assertFalse($this->cache->resolve(false, 'current'));
    }

    public function testOnlyPersistedCurrentRecordsWithPositiveExpiryAreRemembered(): void
    {
        $this->cache->remember('current', 120, 'current');
        self::assertArrayNotHasKey($this->pointer, $GLOBALS['records']);
        $GLOBALS['records'][$this->cache->key()] = 'current';
        $this->cache->remember('current', 0, 'current');
        $this->cache->remember('current', 120, 'new');
        self::assertArrayNotHasKey($this->pointer, $GLOBALS['records']);
        $this->cache->remember('current', 900000, 'current');
        self::assertSame(604800, $GLOBALS['expiry'][$this->pointer]);
    }
}
