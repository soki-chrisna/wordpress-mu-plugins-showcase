<?php

namespace Showcase\RootLanguage;

use IP2Location\Database;

defined('ABSPATH') || exit;

final class CountryLookup
{
    public static function find(string $ip): ?string
    {
        $autoload = WP_PLUGIN_DIR . '/ip2location-redirection/vendor/autoload.php';
        $database = WP_CONTENT_DIR . '/uploads/ip2location/IP2LOCATION-LITE-DB3.BIN';
        if (!is_readable($autoload) || !is_readable($database)) {
            return null;
        }

        try {
            require_once $autoload;
            $db = new Database($database, Database::FILE_IO);
            $result = $db->lookup($ip, Database::ALL);
            $country = $result['countryCode'] ?? null;
            return is_string($country) ? $country : null;
        } catch (\Throwable $error) {
            // A failed lookup must preserve Polylang's existing choice.
            return null;
        }
    }
}
