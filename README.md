# WordPress MU-Plugins Showcase

Each plugin can be installed independently. The shared PHPUnit suite runs
without a WordPress installation.

- [Elementor CSS Validation Cache Optimizer](#elementor-css-validation-cache-optimizer)
- [Root Language Redirect](plugins/root-language-redirect/README.md) routes
  bare root visits through Polylang using a local IP2Location database.
- [Elementor reCAPTCHA Loading](plugins/recaptcha-loading/README.md) defers
  the API request until the form step containing reCAPTCHA is visible.

## Run the showcase tests

Use PHP 8.2, Composer and Node.js 24 from the repository root.

```sh
composer install
composer test
node --test tests/js/recaptcha-loading.test.cjs
```

PHPUnit exercises request matching, transient reuse and language selection.
The JavaScript tests simulate form step changes. Each plugin's staging
instructions cover the checks that need live WordPress integrations.

## Elementor CSS Validation Cache Optimizer

### Reducing redundant Elementor CSS validation for Google Ads traffic using WordPress transients

Two clicks on the same landing page can have different `gclid` values. When a
validator keys its records by host and raw request URI, the second click can
miss the first click's validation even though both pages use the same CSS.

This WordPress MU-plugin lets an eligible request reuse a current validation
record. The browser keeps the original tracking URL. SiteGround owns the
per-URL records. The plugin stores one expiring reference per host and campaign.

### Example

1. Click A requests `/demo/?utm_source=google&utm_medium=cpc&gclid=A`.
   With no current record, SiteGround handles validation as usual.
2. During HTTP 200 shutdown, a successful transient write for generation G1
   lets the plugin remember A's transient key for up to seven days or the
   source TTL, whichever is shorter.
3. Click B uses a different ID. During `wp_headers`, the adapter checks B's
   own record, the campaign URL without a click ID, then the referenced record.
   A reference is usable only while the source still returns G1.
4. If the generation changes to G2 or the source expires, the original lookup
   result passes through until a current record becomes available.

### Try the example locally

With PHP 8.2 and Composer, run these commands from the repository root.

```sh
composer install
composer test -- --filter SiteGroundAdapterTest
```

The [integration tests](tests/Integration/SiteGroundAdapterTest.php) check
the shutdown write for A separately from the lookup for B. The second test
scenario starts with A's saved records and verifies that B keeps its tracking
URL and receives no duplicate cache entry. A stale source produces a miss.
These tests simulate the plugin dependencies and do not measure page speed.

### Installation and scope

Copy both `plugins/elementor-css-validation.php` and the adjacent
`elementor-css-validation/` directory into `wp-content/mu-plugins/`.
The plugin runs on PHP 7.4+ without Composer. Remove the entry file to disable it.

Edit [Config.php](plugins/elementor-css-validation/Config.php) for a landing page
where click IDs and parameter order have no effect on CSS. The example host is
`www.example.com`. Keep campaign keys and values URL-safe and distinct from
the click parameter. The configured campaign order defines the base key.
Incoming parameters may appear in any order. Extra or duplicate pairs,
cookies, authorization, logged-in users, non-GET requests and
`DONOTCACHEPAGE` bypass reuse.

The adapter targets SiteGround Optimizer 7.8.7 and requires its Elementor CSS
class to be loaded at priority 1 of `wp_headers`. It expects a later reader
on that hook, a key built from the prefix and MD5 of lowercased host plus
raw URI, and a positive-TTL transient write at shutdown. Verify these
assumptions on staging before expanding version support.

### Tests

Use PHP 8.2+ for PHPUnit 11. Run `composer install` followed by `composer test`.
The suite simulates SiteGround, transient storage and WordPress request state.
For real WordPress hook dispatch, set `WP_HOOKS_FILE` to the absolute path
of a local WordPress `wp-includes/plugin.php` before running the tests.

### Staging verification

On a development copy with Elementor and SiteGround Optimizer 7.8.7, use a
debugger to trace the validation lookup and shutdown write for the two URLs
above. Ensure both requests reach PHP without cookies. Confirm B sees the
current generation during headers, then invalidate the generation and repeat
with a fresh click ID. Check that the previous generation is rejected.
Compare validation calls with the entry file enabled and disabled before
reporting a performance improvement.
