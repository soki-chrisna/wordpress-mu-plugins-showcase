<?php

namespace Showcase\RootLanguage;

use PHPUnit\Framework\TestCase;

final class RootLanguageTest extends TestCase
{
    public function testCountryMappingAndFallback(): void
    {
        foreach ([['ID', 'id'], ['US', 'en'], ['id', 'fr'], ['-', 'fr'], [null, 'fr'], [42, 'fr']] as [$country, $expected]) {
            self::assertSame($expected, Router::preferred('fr', '2001:db8::1', static fn() => $country));
        }
    }

    public function testInvalidAddressSkipsLookup(): void
    {
        self::assertFalse(Router::preferred(false, 'invalid', static function () {
            self::fail('Invalid addresses must bypass the database.');
        }));
    }
}
