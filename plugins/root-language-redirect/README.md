# Root Language Redirect

This MU-plugin selects a language through Polylang's
`pll_preferred_language` filter. Polylang controls the destination URL and
HTTP response. The plugin never sends a redirect itself.

| Request | Saved language | IP2Location result | Filter result |
| --- | --- | --- | --- |
| / | fr | Lookup skipped | fr |
| / | None | ID | id |
| / | None | US | en |
| / | None | Missing or malformed | Original value |
| /?gclid=A or /en/ | Any | Lookup skipped | Original value |

The filter calls `nocache_headers()` for the exact URI `/` before checking
the cookie. Exclude that path from upstream page caches so requests reach
WordPress. A subdirectory homepage such as `/blog/` is outside the scope.

## Installation

1. Configure Polylang with language slugs `id` and `en`.
2. Install IP2Location Redirection. Check that its PHP autoloader exists at
   `WP_PLUGIN_DIR/ip2location-redirection/vendor/autoload.php` and install
   the local database at
   `WP_CONTENT_DIR/uploads/ip2location/IP2LOCATION-LITE-DB3.BIN`.
3. Copy `root-language-redirect.php` and the adjacent
   `root-language-redirect/` folder into `wp-content/mu-plugins/`.
4. Behind a reverse proxy, configure the web server to populate REMOTE_ADDR
   with the visitor address. Forwarded headers are ignored.

## Verification

Run `composer test` from the repository root. Unit tests inject country codes.
Integration tests exercise the filter, cookie precedence, cache calls and
missing dependencies without a live database.

On staging, compare visits to / from Indonesia and another country with
cookies cleared. Then select a language manually and revisit / to verify
the saved preference wins. Check cache headers and confirm that query
strings leave Polylang's default behavior unchanged.
