<?php

namespace Showcase\ElementorCss;

defined('ABSPATH') || exit;

final class Plugin
{
    public static function onHeaders(array $headers): array
    {
        if (RequestMatcher::matches($_SERVER, $_COOKIE)
            && !is_user_logged_in()
            && !(defined('DONOTCACHEPAGE') && DONOTCACHEPAGE)) {
            SiteGroundAdapter::attach(strtolower($_SERVER['HTTP_HOST']), $_SERVER['REQUEST_URI']);
        }
        return $headers;
    }
}
