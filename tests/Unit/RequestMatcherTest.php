<?php

use PHPUnit\Framework\TestCase;
use Showcase\ElementorCss\RequestMatcher;

final class RequestMatcherTest extends TestCase
{
    private const REQUEST = [
        'HTTP_HOST' => 'WWW.EXAMPLE.COM',
        'REQUEST_METHOD' => 'GET',
        'REQUEST_URI' => '/demo/?utm_medium=cpc&gclid=A_b-1&utm_source=google',
    ];

    public function testOnlyAnonymousCampaignRequestsMatch(): void
    {
        self::assertTrue(RequestMatcher::matches(self::REQUEST, []));
        self::assertFalse(RequestMatcher::matches(self::REQUEST, ['session' => '1']));
        foreach (['HTTP_HOST', 'REQUEST_METHOD', 'HTTP_COOKIE', 'HTTP_AUTHORIZATION',
            'REDIRECT_HTTP_AUTHORIZATION', 'PHP_AUTH_USER'] as $field) {
            self::assertFalse(RequestMatcher::matches([$field => 'other'] + self::REQUEST, []), $field);
        }
    }

    public function testStrictQueryAllowlist(): void
    {
        foreach (['', 'A&other=B', 'A&gclid=B', 'A&utm_medium=cpc', 'A%20B', str_repeat('x', 513)] as $id) {
            $request = self::REQUEST;
            $request['REQUEST_URI'] = '/demo/?utm_source=google&utm_medium=cpc&gclid=' . $id;
            self::assertFalse(RequestMatcher::matches($request, []), $id);
        }
    }
}
